// node explore.js : the hero's Explore button opens a menu (company page / social accounts) on a phone and a desktop
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const SLUGS = ['aria-seif-group', 'american-alliance-construction', 'american-direct-lender', 'luxury-houses'];
const NETS = ['Instagram', 'Facebook', 'TikTok', 'Google Business'];
let pass = 0, fail = 0;
const ok = (name, cond, extra) => { if (cond) pass++; else fail++; console.log((cond ? 'PASS ' : 'FAIL ') + name + (extra !== undefined ? '  ' + JSON.stringify(extra) : '')); };

(async () => {
  const browser = await chromium.launch();

  for (const [w, h] of [[390, 780], [1366, 768]]) {
    const mobile = w < 700;
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: mobile, hasTouch: mobile });
    const page = await ctx.newPage();
    const probe = await ctx.newPage();
    const errs = [];
    page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
    page.on('pageerror', (e) => errs.push(String(e)));
    const press = (sel) => (mobile ? page.tap(sel) : page.click(sel));
    const active = () => page.evaluate(() => +document.querySelector('.slide.is-active').dataset.slide);
    // Mean colour of a small patch of a real screenshot.
    const colour = async (x, y) => {
      const shot = await page.screenshot({ type: 'png', clip: { x: Math.round(x), y: Math.round(y), width: 6, height: 6 } });
      return probe.evaluate(async (b64) => {
        const img = new Image(); img.src = 'data:image/png;base64,' + b64; await img.decode();
        const c = document.createElement('canvas'); c.width = img.width; c.height = img.height;
        const g = c.getContext('2d'); g.drawImage(img, 0, 0);
        const d = g.getImageData(0, 0, c.width, c.height).data; const sum = [0, 0, 0];
        for (let k = 0; k < d.length; k += 4) { sum[0] += d[k]; sum[1] += d[k + 1]; sum[2] += d[k + 2]; }
        return sum.map((v) => Math.round(v / (d.length / 4)));
      }, shot.toString('base64'));
    };
    const state = (i) => page.evaluate((k) => {
      const box = (e) => { const r = e.getBoundingClientRect(); return { l: Math.round(r.left), t: Math.round(r.top), r: Math.round(r.right), b: Math.round(r.bottom) }; };
      const m = document.getElementById('explore-' + k), b = document.querySelector('.slide.is-active .slide-cta');
      const list = m.querySelector('.explore-social');
      return {
        open: !m.hidden, expanded: b.getAttribute('aria-expanded'), role: b.getAttribute('role'), others: [...document.querySelectorAll('[data-explore]')].filter((x) => x !== m && !x.hidden).length,
        box: m.hidden ? null : box(m), cta: box(b), cue: box(document.querySelector('.hero-cue')), pause: box(document.querySelector('.hero-pause')), vw: innerWidth, vh: innerHeight,
        items: [...m.querySelectorAll('.explore-item')].map((e) => e.textContent.trim().replace(/\s+/g, ' ')), href: m.querySelector('a.explore-item').getAttribute('href'),
        social: !list.hidden, more: m.querySelector('[data-explore-social]').getAttribute('aria-expanded'),
        nets: [...list.querySelectorAll('li')].map((li) => { const a = li.querySelector('a'), s = li.querySelector('.is-soon'); return { name: li.querySelector('.explore-net').childNodes[0].textContent.trim(), link: a ? [a.getAttribute('href'), a.target, a.rel] : null, soon: s ? s.querySelector('small').textContent.trim() : null, shown: li.getBoundingClientRect().height > 0 }; }),
        path: location.pathname, focus: document.activeElement === b,
      };
    }, i);
    const apart = (a, b) => a.r <= b.l || a.l >= b.r || a.b <= b.t || a.t >= b.b;

    await page.goto(base + '/');
    await page.waitForTimeout(2600);
    const first = await state(0);
    ok(`${w}: menus start closed and Explore is announced as a button that opens one`, !first.open && first.others === 0 && first.role === 'button' && first.expanded === 'false', [first.open, first.role, first.expanded]);

    for (let i = 0; i < 4; i++) {
      if (i) { await press(`[data-thumb="${i}"]`); await page.waitForTimeout(2200); }
      await press('.slide.is-active .slide-cta');
      await page.waitForTimeout(600);
      const s = await state(i);
      ok(`${w}: slide ${i + 1} Explore opens its menu and stays on the page`, s.open && s.others === 0 && s.expanded === 'true' && s.path === new URL(base + '/').pathname, [s.open, s.others, s.expanded, s.path]);
      ok(`${w}: slide ${i + 1} menu offers the company page and social media`, /^Explore the company/.test(s.items[0]) && s.items[1] === 'Explore social media' && s.href.replace(/^.*\//, '') === SLUGS[i] && !s.social, [s.items, s.href]);
      await press(`#explore-${i} [data-explore-social]`);
      await page.waitForTimeout(800);
      const t = await state(i);
      const netsOk = t.nets.length === 4 && t.nets.every((n, k) => n.name === NETS[k] && n.shown && (n.link ? /^https:\/\//.test(n.link[0]) && n.link[1] === '_blank' && /noopener/.test(n.link[2]) : n.soon === 'Coming soon'));
      ok(`${w}: slide ${i + 1} social media lists the four accounts in order, each a safe link or marked Coming soon`, t.social && t.more === 'true' && netsOk, t.nets.map((n) => [n.name, n.link ? 'link' : n.soon]));
      const inside = t.box.l >= 0 && t.box.t >= 0 && t.box.r <= t.vw && t.box.b <= t.vh;
      ok(`${w}: slide ${i + 1} menu stays put when the accounts open, inside the screen, clear of the button, the cue and the pause control`,
        t.box.l === s.box.l && t.box.t === s.box.t && inside && apart(t.box, t.cta) && apart(t.box, t.cue) && apart(t.box, t.pause), [s.box, t.box, t.cta]);
      // The panel's own colour (rgba(20,22,25,.96)) shows: no fog or fade lies over it.
      const px = await colour(t.box.l + 3, t.box.b - 9);
      ok(`${w}: slide ${i + 1} menu sits above the fog`, px.every((v, k) => Math.abs(v - [20, 22, 25][k]) <= 14), px);
      await page.keyboard.press('Escape');
      await page.waitForTimeout(300);
      const c = await state(i);
      ok(`${w}: slide ${i + 1} Escape closes the menu and returns to the button`, !c.open && c.expanded === 'false' && c.focus && !c.social, [c.open, c.expanded, c.focus]);
    }

    // The slideshow waits while the menu is open, and carries on after it closes.
    await press('[data-thumb="0"]'); await page.waitForTimeout(2200);
    await press('.slide.is-active .slide-cta');
    await page.waitForTimeout(6600);
    const held = await active();
    ok(`${w}: the slideshow waits while the menu is open`, held === 0 && (await state(0)).open, held);
    await page.mouse.click(w - 30, h - 120);
    await page.waitForTimeout(400);
    ok(`${w}: a press outside closes the menu`, !(await state(0)).open);
    await page.waitForTimeout(6800);
    ok(`${w}: the slideshow carries on after the menu closes`, (await active()) !== 0, await active());

    // Choosing another company closes the menu; the first choice goes to the company page.
    await press('[data-thumb="2"]'); await page.waitForTimeout(2200);
    await press('.slide.is-active .slide-cta'); await page.waitForTimeout(500);
    await press('[data-thumb="3"]'); await page.waitForTimeout(2200);
    const moved = await page.evaluate(() => ({ slide: +document.querySelector('.slide.is-active').dataset.slide, open: [...document.querySelectorAll('[data-explore]')].filter((m) => !m.hidden).length }));
    ok(`${w}: choosing another company closes the menu`, moved.slide === 3 && moved.open === 0, moved);
    await press('.slide.is-active .slide-cta'); await page.waitForTimeout(500);
    await Promise.all([page.waitForURL(/luxury-houses/, { timeout: 8000 }).catch(() => {}), press('#explore-3 a.explore-item')]);
    ok(`${w}: Explore the company opens the company page`, /\/luxury-houses$/.test(page.url()), page.url().replace(base, ''));
    ok(`${w}: no console errors`, errs.length === 0, errs);
    await ctx.close();
  }

  { // Keyboard: Enter opens the menu and moves into it
    const ctx = await browser.newContext({ viewport: { width: 1366, height: 768 } });
    const page = await ctx.newPage();
    await page.goto(base + '/');
    await page.waitForTimeout(2600);
    await page.focus('.slide.is-active .slide-cta');
    await page.keyboard.press('Enter');
    await page.waitForTimeout(500);
    const k = await page.evaluate(() => ({ open: !document.getElementById('explore-0').hidden, inMenu: document.getElementById('explore-0').contains(document.activeElement), path: location.pathname }));
    ok('keyboard: Enter opens the menu and focus moves to its first choice', k.open && k.inMenu, k);
    await ctx.close();
  }

  { // No JavaScript: Explore is a plain link to the company page
    const ctx = await browser.newContext({ viewport: { width: 1366, height: 768 }, javaScriptEnabled: false });
    const page = await ctx.newPage();
    await page.goto(base + '/');
    const n = await page.evaluate(() => ({ href: document.querySelector('.slide.is-active .slide-cta').getAttribute('href'), shown: [...document.querySelectorAll('[data-explore]')].filter((m) => m.getBoundingClientRect().height > 0).length }));
    await Promise.all([page.waitForURL(/aria-seif-group/, { timeout: 8000 }).catch(() => {}), page.click('.slide.is-active .slide-cta')]);
    ok('no JavaScript: Explore goes straight to the company page and no menu shows', n.shown === 0 && /\/aria-seif-group$/.test(page.url()), [n, page.url().replace(base, '')]);
    await ctx.close();
  }

  await browser.close();
  console.log(`\n${pass} passed, ${fail} failed`);
  process.exit(fail ? 1 : 0);
})();
