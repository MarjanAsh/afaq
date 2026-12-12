// Project bar on the AAC page (none on the homepage), the first chapter's design points, company pages, preselected service.
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const log = (ok, msg) => console.log((ok ? 'PASS ' : 'FAIL ') + msg);
const innerHeightOf = (page) => page.viewportSize().height;
(async () => {
  const browser = await chromium.launch();
  let ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  let page = await ctx.newPage();
  const errs = [];
  page.on('pageerror', (e) => errs.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
  await page.goto(base + '/');
  await page.waitForTimeout(2500);
  const s = await page.evaluate(() => ({
    heroBar: !!document.querySelector('.hero [data-intent]'),
    cue: !!document.querySelector('.hero .hero-cue'),
    chapterBar: !!document.querySelector('#american-alliance-construction [data-intent]'),
    bars: document.querySelectorAll('[data-intent]').length,
  }));
  log(!s.heroBar && s.cue, 'hero has no project bar and shows the scroll cue');
  log(!s.chapterBar && s.bars === 0, 'homepage has no project bar, in the hero or in the AAC chapter');
  const side = await page.evaluate(() => ({
    points: Array.from(document.querySelectorAll('#aria-seif-group .lifecycle li')).map((li) => li.textContent.trim()),
    lists: document.querySelectorAll('.chapter .lifecycle').length,
    start: document.querySelectorAll('.chapter-start').length,
  }));
  log(side.lists === 1 && side.points.length === 5 && side.points[0] === 'Luxury interior design' && !side.points.some((p) => /purchase|investment/i.test(p)), 'first chapter lists design points: ' + side.points.join(' | '));
  await page.click('.hero-cue');
  await page.waitForTimeout(1500);
  log(await page.evaluate(() => Math.abs(document.querySelector('#companies').getBoundingClientRect().top) < 120), 'scroll cue goes to Our businesses');
  // The project bar now lives on the AAC page only.
  await page.goto(base + '/american-alliance-construction');
  await page.waitForTimeout(1800);
  const inView = (sel) => page.evaluate((q) => { const r = document.querySelector(q).getBoundingClientRect(); const nav = document.querySelector('[data-nav]').getBoundingClientRect().bottom; return { top: Math.round(r.top), bottom: Math.round(r.bottom), ok: r.top >= nav - 2 && r.bottom <= innerHeight && r.width > 0 }; }, sel);
  // Real pointer clicks at the element's centre (Playwright's own click may scroll a pinned section first).
  const raw = async (sel) => { const b = await (await page.$(sel)).boundingBox(); await page.mouse.click(b.x + b.width / 2, b.y + b.height / 2); };
  for (const [field, pick] of [['planning', '.opt[data-value="build"]'], ['city', '.opt-city'], ['start', '.cal-month'], ['budget', '.opt[data-value="1-3"]']]) {
    if (field === 'planning') await raw('[data-field="planning"]');
    await page.waitForTimeout(550);
    const box = await inView(`[data-pop="${field}"]`);
    log(box.ok, `${field} pop-over opens inside the screen (top ${box.top}, bottom ${box.bottom})`);
    await raw(`[data-pop="${field}"] ${pick}`);
  }
  log(await page.evaluate(() => scrollY < 4), 'page did not move while choosing');
  await page.waitForTimeout(400);
  const labels = await page.evaluate(() => Array.from(document.querySelectorAll('[data-intent] [data-label]')).map((e) => e.textContent).join(' | '));
  log(/Build or remodel/.test(labels), 'bar shows the choices: ' + labels);
  await Promise.all([page.waitForURL(/american-alliance-construction/, { timeout: 8000 }).catch(() => {}), page.click('[data-send]')]);
  await page.waitForTimeout(1800);
  const form = await page.evaluate(() => ['#f-planning', '#f-city', '#f-start', '#f-budget'].map((q) => document.querySelector(q) && document.querySelector(q).value).join(' | '));
  const formTop = await page.evaluate(() => Math.round(document.querySelector('#contact').getBoundingClientRect().top));
  log(/american-alliance-construction/.test(page.url()) && formTop < innerHeightOf(page) && /^build \| .+ \| .+ \| 1-3$/.test(form), 'send brings up the AAC form with the choices: form top ' + formTop + ' -> ' + form);
  log(errs.length === 0, 'no console errors on home / AAC' + (errs.length ? ': ' + errs.slice(0, 4).join(' | ') : ''));
  await ctx.close();

  // Company pages: content, Find-us only where accounts are filled in (AAC and the lender), Start a project preselects the service
  // (the lender's page sends to its loan application instead)
  for (const [slug, plan] of [['aria-seif-group', 'design'], ['american-direct-lender', ''], ['luxury-houses', 'invest'], ['american-alliance-construction', '']]) {
    ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    page = await ctx.newPage();
    const e2 = [];
    page.on('pageerror', (e) => e2.push(e.message));
    page.on('console', (m) => { if (m.type() === 'error') e2.push(m.text()); });
    const bad = [];
    page.on('response', (r) => { if (r.status() >= 400) bad.push(r.status() + ' ' + r.url().replace(base, '')); });
    await page.goto(base + '/' + slug);
    await page.waitForTimeout(1500);
    const info = await page.evaluate(() => ({
      cards: document.querySelectorAll('.co-card').length, withImg: document.querySelectorAll('.co-card img').length, shots: document.querySelectorAll('.co-shot img').length,
      find: !!document.querySelector('#find-us'), links: document.querySelectorAll('#find-us a[href^="https://"][target="_blank"]').length, sibs: document.querySelectorAll('.co-sib').length, feature: !!document.querySelector('.co-feature'), form: !!document.querySelector('#contact'),
      lazy: Array.from(document.querySelectorAll('.co-card img, .co-shot img')).every((i) => i.loading === 'lazy'),
    }));
    const filled = ['american-alliance-construction', 'american-direct-lender'].includes(slug);
    const findOk = filled ? info.find && info.links === 4 : !info.find;
    log(info.cards === 6 && info.sibs === 3 && info.feature && findOk, `${slug}: 6 cards (${info.withImg} with picture), ${info.shots} gallery pictures, feature block, 3 sibling links, ${filled ? 'Find-us with ' + info.links + ' account links' : 'no Find-us while empty'}, form=${info.form}`);
    log(info.lazy, `${slug}: pictures are lazy-loaded`);
    if (slug === 'american-direct-lender') {
      // The lender's page has its own layout: its buttons go to the loan application, not to the project form (see lender.js).
      const go = await page.evaluate(() => ({ apply: (document.querySelector('.lhero-actions a') || {}).href || '', start: !!document.querySelector('.page-actions'), cta: document.querySelector('.nav-cta').getAttribute('href') }));
      log(/^https:\/\/americandirectlender\.floify\.com\//.test(go.apply) && !go.start && go.cta === '#apply', `${slug}: Apply for Loan replaces Start a project (${go.apply})`);
    }
    if (plan) {
      await Promise.all([page.waitForURL(/american-alliance-construction/, { timeout: 8000 }).catch(() => {}), page.click('.page-actions .btn-primary')]);
      await page.waitForTimeout(1500);
      const v = await page.evaluate(() => document.querySelector('#f-planning').value);
      log(v === plan && /plan=/.test(page.url()), `${slug}: Start a project opens the form with "${v}" chosen (${page.url().replace(base, '')})`);
    }
    log(e2.length === 0 && bad.length === 0, `${slug}: no console errors or failed requests` + (e2.length || bad.length ? ': ' + e2.concat(bad).slice(0, 4).join(' | ') : ''));
    await ctx.close();
  }

  // Phone: no bar on the homepage; the bar on the AAC page opens a bottom sheet
  ctx = await browser.newContext({ viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true });
  page = await ctx.newPage();
  await page.goto(base + '/');
  await page.waitForTimeout(2000);
  log(await page.evaluate(() => document.querySelectorAll('[data-intent], .chapter-start').length) === 0, 'phone: homepage has no project bar');
  await page.goto(base + '/american-alliance-construction');
  await page.waitForTimeout(1800);
  await page.tap('[data-field="planning"]');
  await page.waitForTimeout(700);
  const sheet = await page.evaluate(() => { const p = document.querySelector('[data-pop="planning"]'); const r = p.getBoundingClientRect(); return { sheet: p.classList.contains('is-sheet'), bottom: Math.round(r.bottom), h: innerHeight }; });
  log(sheet.sheet && sheet.bottom <= sheet.h + 1, 'phone: planning opens as a bottom sheet');
  await page.screenshot({ path: require('path').join(__dirname, 'out', 'phone-sheet.png') });
  await ctx.close();

  // No JavaScript: company page content is visible
  ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, javaScriptEnabled: false });
  page = await ctx.newPage();
  await page.goto(base + '/luxury-houses?plan=invest');
  const vis = await page.evaluate(() => Array.from(document.querySelectorAll('[data-reveal]')).every((el) => getComputedStyle(el).opacity === '1'));
  log(vis, 'no-JS: every revealed block is visible');
  await page.goto(base + '/american-alliance-construction?plan=invest');
  log(await page.evaluate(() => document.querySelector('#f-planning').value) === 'invest', 'no-JS: ?plan= selects the service on the server');
  await ctx.close();
  await browser.close();
})();
