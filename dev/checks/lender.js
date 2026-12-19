// American Direct Lender's page: opening card, page links, loan programs, turning card, calculators, application, form.
// The inquiry form is only sent on a local preview (never against a live site); FRAME=0 skips loading the portal.
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const local = /127\.0\.0\.1|localhost/.test(base);
const url = base + '/american-direct-lender';
const portal = 'https://americandirectlender.floify.com/';
let fails = 0, limited = false;
const log = (ok, msg) => { if (!ok) fails++; console.log((ok ? 'PASS ' : 'FAIL ') + msg); };
const watch = (page, errs) => {
  page.on('pageerror', (e) => errs.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
  page.on('response', (r) => { if (r.status() >= 400 && r.url().startsWith(base)) errs.push(r.status() + ' ' + r.url().replace(base, '')); });
};
(async () => {
  const browser = await chromium.launch();
  let ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  let page = await ctx.newPage();
  const errs = [];
  watch(page, errs);
  const res = await page.goto(url);
  await page.waitForTimeout(3800);

  // Opening
  const hero = await page.evaluate(() => {
    const q = (s) => document.querySelector(s);
    const box = (s) => { const r = q(s).getBoundingClientRect(); return { top: r.top, bottom: r.bottom, left: r.left, right: r.right, w: r.width }; };
    const apply = q('.lhero-actions a');
    return {
      title: document.title, h1: q('h1').textContent.replace(/\s+/g, ' ').trim(), theme: getComputedStyle(document.body).backgroundColor,
      card: box('.lhero .lcard'), plinth: box('.lhero-plinth'), nav: q('[data-nav]').getBoundingClientRect().bottom,
      cardText: q('.lhero .lcard').textContent.replace(/\s+/g, ' ').trim(),
      apply: { text: apply.textContent.replace(/\s+/g, ' ').trim(), href: apply.href, target: apply.target, rel: apply.rel, shown: getComputedStyle(q('.lhero-actions')).opacity, bottom: apply.getBoundingClientRect().bottom },
      cta: { text: q('.nav-cta').textContent.trim(), href: q('.nav-cta').getAttribute('href') },
      robots: (q('meta[name="robots"]') || {}).content || '',
    };
  });
  log(res.status() === 200 && /American Direct Lender/.test(hero.title) && /American Direct Lender/.test(hero.h1), 'page opens: "' + hero.title + '"');
  const [r, g, b] = hero.theme.match(/\d+/g).map(Number);
  log(r < 24 && g < 24 && b < 24, 'black theme (' + hero.theme + ')');
  log(hero.card.top >= hero.nav && hero.card.bottom <= hero.plinth.top + 6 && hero.card.left > 0 && hero.card.right < 1440, `card stands on the plinth, clear of the navigation (card ${Math.round(hero.card.top)}–${Math.round(hero.card.bottom)}, plinth from ${Math.round(hero.plinth.top)})`);
  log(/American\s*Direct Lender/.test(hero.cardText) && !/\d{4}/.test(hero.cardText) && !/visa|master|amex|moto/i.test(hero.cardText), 'card carries the company name and no number or network mark: ' + hero.cardText);
  log(/^Apply for Loan/.test(hero.apply.text) && hero.apply.href.startsWith(portal) && hero.apply.target === '_blank' && /noopener/.test(hero.apply.rel) && hero.apply.shown === '1' && hero.apply.bottom <= 900, 'Apply for Loan sits under the card and opens the portal in a new tab: ' + hero.apply.href);
  log(hero.cta.text.startsWith('Apply for Loan') && hero.cta.href === '#apply', 'header button is Apply for Loan');

  // Page links
  const strip = await page.evaluate(() => Array.from(document.querySelectorAll('[data-lnav] a')).map((a) => a.textContent.trim() + '>' + a.getAttribute('href')).join(' '));
  log(strip === 'About>#about Loan programs>#programs Calculators>#calculators Contact>#contact Apply for Loan>#apply', 'page links: ' + strip);
  await page.click('[data-lnav] a[href="#calculators"]');
  await page.waitForTimeout(1600);
  const at = await page.evaluate(() => ({ top: Math.round(document.querySelector('#calculators').getBoundingClientRect().top), cur: Array.from(document.querySelectorAll('[data-lnav] [aria-current]')).map((a) => a.getAttribute('href')).join(','), stuck: Math.round(document.querySelector('[data-lnav]').getBoundingClientRect().top), nav: Math.round(document.querySelector('[data-nav]').getBoundingClientRect().bottom) }));
  log(at.top > 0 && at.top < 260 && at.cur === '#calculators' && Math.abs(at.stuck - at.nav) < 3, `Calculators link goes to its part and is marked (top ${at.top}, marked ${at.cur})`);

  // Programs
  const programs = await page.evaluate(() => Array.from(document.querySelectorAll('#programs .lprogram h3')).map((h) => h.textContent.trim()));
  log(programs.length === 6 && programs[0] === 'Traditional loans' && programs[4] === 'Bridge loans', 'six loan programs: ' + programs.join(' | '));

  // Turning card
  const turn = await page.evaluate(() => { const s = document.querySelector('[data-lturn]'); const r0 = s.getBoundingClientRect(); return { top: r0.top + scrollY, h: r0.height, live: s.classList.contains('is-live') }; });
  const rigAt = async (f) => {
    await page.evaluate((y) => window.scrollTo(0, y), turn.top + (turn.h - 900) * f);
    await page.waitForTimeout(500);
    return page.evaluate(() => {
      const q = (s) => document.querySelector(s);
      const c = q('.lturn .lcard').getBoundingClientRect(), copy = q('.lturn-copy'), k = copy.getBoundingClientRect();
      return { top: c.top, bottom: c.bottom, cx: c.left + c.width / 2, w: c.width, h: c.height, copyO: +getComputedStyle(copy).opacity, copyTop: k.top, copyBottom: k.bottom, nav: q('[data-lnav]').getBoundingClientRect().bottom, t: q('.lturn-rig').style.transform };
    });
  };
  const t0 = await rigAt(0), t1 = await rigAt(0.45), t2 = await rigAt(1);
  log(turn.live && t0.top < 900 && t0.bottom > 0 && t0.copyO === 0, `turning card is already in view when its stage pins (card top ${Math.round(t0.top)})`);
  log(t0.t !== t1.t && t1.t !== t2.t && /rotateY/.test(t1.t), 'the card turns with the scroll');
  log(t2.copyO === 1 && t2.top >= t2.nav - 2 && t2.bottom <= t2.copyTop + 8 && t2.copyBottom <= 900 && Math.abs(t2.cx - 720) < 30 && t2.w > t2.h, `it settles level above the closing copy, clear of the navigation (card ${Math.round(t2.top)}–${Math.round(t2.bottom)}, copy ${Math.round(t2.copyTop)}–${Math.round(t2.copyBottom)})`);
  const turnApply = await page.evaluate(() => { const a = document.querySelector('.lturn-actions a'); return a.textContent.trim().startsWith('Apply for Loan') && a.target === '_blank' ? a.href : ''; });
  log(turnApply.startsWith(portal), 'Apply for Loan follows the turning card');
  log(await page.evaluate(() => scrollX === 0 && document.documentElement.scrollWidth <= innerWidth), 'no sideways scroll');

  // Hero: Loan Calculator goes down to the calculators
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(300);
  const heroBtns = await page.evaluate(() => Array.from(document.querySelectorAll('.lhero-actions a')).map((a) => a.textContent.replace(/\s+/g, ' ').trim() + '>' + a.getAttribute('href').replace(/^https?:.*/, 'portal')).join(' | '));
  log(heroBtns === 'Apply for Loan (opens the secure application in a new tab)>portal | Loan programs>#programs | Loan Calculator>#calculators', 'hero buttons: ' + heroBtns);
  await page.click('[data-hero-calc]');
  await page.waitForTimeout(1500);
  const calcTop = await page.evaluate(() => Math.round(document.querySelector('#calculators').getBoundingClientRect().top));
  log(calcTop > 0 && calcTop < 260, `Loan Calculator in the hero scrolls to the calculators (top ${calcTop})`);

  // Calculators
  await page.evaluate(() => document.querySelector('#calculators').scrollIntoView());
  await page.waitForTimeout(400);
  const out = (id) => page.evaluate((k) => document.querySelector('[data-out="' + k + '"]').textContent.trim(), id);
  const set = async (id, v) => { await page.fill('[data-in="' + id + '"]', String(v)); };
  const tabs = await page.evaluate(() => Array.from(document.querySelectorAll('.lcalc-tab')).map((t) => t.textContent.trim()));
  log(tabs.join('|') === 'Mortgage payment|Payment and amortization|Refinance break-even|Rent vs own|Early payoff', 'five calculators: ' + tabs.join(' | '));
  await set('m-price', '500,000'); await set('m-down', '100,000'); await set('m-rate', 6);
  log(await out('m-pi') === '$2,398' && await out('m-loan') === '$400,000' && await out('m-interest') === '$463,353', `mortgage: $400,000 at 6% over 30 years is ${await out('m-pi')} a month, ${await out('m-interest')} interest`);
  log(await page.evaluate(() => document.querySelectorAll('[data-rows="m-years"] tr').length) === 30, 'mortgage: yearly schedule has 30 rows');
  await set('m-rate', 0);
  log(await out('m-pi') === '$1,111', 'mortgage: a 0% rate spreads the loan evenly (' + await out('m-pi') + ')');
  await page.click('#calc-mortgage .lcalc-more summary');
  await set('m-rate', 6); await set('m-tax', 6000);
  log(await out('m-total') === '$2,898 per month', 'mortgage: yearly tax is added to the total (' + await out('m-total') + ')');
  await set('m-down', 600000);
  const badDown = await page.evaluate(() => ({ msg: document.querySelector('#calc-mortgage [data-msg]').textContent, inv: document.querySelector('[data-in="m-down"]').getAttribute('aria-invalid'), pi: document.querySelector('[data-out="m-pi"]').textContent }));
  log(/less than the home price/.test(badDown.msg) && badDown.inv === 'true' && !/\d/.test(badDown.pi), 'mortgage: a down payment above the price is refused with a message');
  await set('m-down', 100000); await set('m-price', 'abc');
  log(/home price/i.test(await page.evaluate(() => document.querySelector('#calc-mortgage [data-msg]').textContent)), 'mortgage: text in an amount field asks for a price');
  await set('m-price', 500000);

  // Payment and amortization: loan amount, fixed or adjustable, dated schedule, print
  await page.click('#tab-amort');
  await set('a-loan', '400,000'); await set('a-rate', 6);
  await page.selectOption('[data-in="a-month"]', '1'); await set('a-year', 2027);
  const sched = () => page.evaluate(() => { const rows = (k) => Array.from(document.querySelectorAll('[data-rows="' + k + '"] tr')); const cells = (tr) => tr ? Array.from(tr.cells).map((c) => c.textContent).join(' | ') : ''; const m = rows('a-months'); return { months: m.length, years: rows('a-years').length, first: cells(m[0]), m61: cells(m[60]), last: cells(m[m.length - 1]), arm: !document.querySelector('[data-arm]').hidden, armRows: Array.from(document.querySelectorAll('#calc-amort .lout-row.is-arm')).filter((r) => !r.hidden).length }; });
  let am = await sched();
  log(await out('a-pay') === '$2,398' && await out('a-interest') === '$463,353' && await out('a-end') === 'Dec 2056' && am.months === 360 && am.years === 30 && am.first === 'Jan 2027 | 6% | $2,398 | $398 | $2,000 | $399,602' && /\| \$0$/.test(am.last), `amortization, fixed: ${await out('a-pay')} a month, ${am.months} dated payments from ${am.first.split(' | ')[0]} to ${await out('a-end')}, balance ends at $0`);
  log(!am.arm && am.armRows === 0, 'amortization: the adjustable-rate limits and rows stay hidden for a fixed rate');
  await page.selectOption('[data-in="a-type"]', '1');
  am = await sched();
  log(am.arm && am.armRows === 2 && await out('a-max') === '$3,624 from Jan 2034' && await out('a-maxrate') === '11%' && await out('a-interest') === '$818,967' && am.m61.startsWith('Jan 2032 | 8% | $2,873'), `amortization, 5/1 ARM with 2/5 limits: starts ${await out('a-pay')}, payment 61 at ${am.m61.split(' | ')[1]}, highest ${await out('a-max')} at ${await out('a-maxrate')}`);
  await set('a-first', 400);
  log(/shorter than the term/.test(await page.evaluate(() => document.querySelector('#calc-amort [data-msg]').textContent)) && await page.evaluate(() => document.querySelector('[data-in="a-first"]').getAttribute('aria-invalid')) === 'true', 'amortization: a first change past the term is refused with a message');
  await set('a-first', 60);
  const printed = await page.evaluate(() => {
    let seen = null; const real = window.print;
    window.print = () => { seen = { cls: document.documentElement.classList.contains('is-printing'), panel: document.querySelector('#calc-amort').classList.contains('is-print'), open: document.querySelectorAll('#calc-amort details[open]').length }; };
    document.querySelector('#calc-amort [data-print]').click();
    window.dispatchEvent(new Event('afterprint')); window.print = real;
    return { seen, after: document.documentElement.classList.contains('is-printing') || document.querySelectorAll('#calc-amort details[open]').length > 0 };
  });
  log(printed.seen && printed.seen.cls && printed.seen.panel && printed.seen.open === 2 && !printed.after, 'amortization: Print opens both schedules for the printout and puts the page back afterwards');
  await page.selectOption('[data-in="a-type"]', '0');

  await page.click('#tab-refi');
  const shown = await page.evaluate(() => Array.from(document.querySelectorAll('[data-calc]')).filter((p) => !p.hidden).map((p) => p.id).join(','));
  log(shown === 'calc-refi', 'tabs show one calculator at a time (' + shown + ')');
  await set('r-current', 2661); await set('r-balance', 400000); await set('r-rate', 6); await set('r-costs', 6000);
  log(await out('r-months') === '23 months' && await out('r-new') === '$2,398' && await out('r-saving') === '$263', `refinance: $6,000 of costs against ${await out('r-saving')} saved a month breaks even in ${await out('r-months')}`);
  await set('r-current', 2000);
  log(await out('r-months') === 'No break-even' && await out('r-saving') === 'None', 'refinance: no break-even when the new payment is not lower');

  await page.focus('#tab-refi');
  await page.keyboard.press('ArrowRight');
  log(await page.evaluate(() => document.activeElement.id === 'tab-rent' && !document.querySelector('#calc-rent').hidden), 'arrow keys move between the tabs');
  log(await out('v-verdict') === 'Owning costs $91,383 less' && await out('v-renting') === '$275,849' && await out('v-owning') === '$184,466' && await out('v-even') === 'Year 3', `rent vs own over 7 years: ${await out('v-verdict')} (renting ${await out('v-renting')}, owning ${await out('v-owning')}, even ${await out('v-even')})`);
  await set('v-stay', 0);
  log(/1 to 40 years/.test(await page.evaluate(() => document.querySelector('#calc-rent [data-msg]').textContent)), 'rent vs own: the stay has to be 1 to 40 years');

  await page.click('#tab-payoff');
  log(await out('p-sooner') === '5 years 5 months' && await out('p-saved') === '$98,277' && await out('p-pay') === '$2,598', `early payoff: $200 extra a month finishes ${await out('p-sooner')} sooner and saves ${await out('p-saved')}`);
  await set('p-extra', 0);
  log(await out('p-sooner') === 'No change' && await out('p-saved') === '$0', 'early payoff: nothing extra changes nothing');
  log(/Estimates only|estimates/i.test(await page.evaluate(() => document.querySelector('.lcalc-legal').textContent)), 'calculators carry the estimates-only note');

  // FAQ and form
  const faq = await page.evaluate(() => ({ n: document.querySelectorAll('.lfaq-item').length, open: document.querySelectorAll('.lfaq-item[open]').length }));
  log(faq.n === 5 && faq.open === 1, 'five questions, the first one open');
  await page.click('[data-lnav] a[href="#contact"]');
  await page.waitForTimeout(1500);
  await page.click('[data-lender-form] [data-submit]');
  await page.waitForTimeout(300);
  const empty = await page.evaluate(() => ({ status: document.querySelector('[data-lender-form] [data-status]').textContent, focus: document.activeElement.id, fields: Array.from(document.querySelectorAll('[data-lender-form] input:not([type=hidden]):not([name=website]), [data-lender-form] textarea')).map((i) => i.name).join(','), from: document.querySelector('[data-lender-form] [name=from]').value }));
  log(/highlighted/.test(empty.status) && empty.focus === 'f-name' && empty.fields === 'name,email,phone,message' && empty.from === 'american-direct-lender', 'empty form is stopped at the name field (fields: ' + empty.fields + ')');
  if (local) {
    await page.fill('#f-name', 'Check Run'); await page.fill('#f-email', 'check@example.com'); await page.fill('#f-message', 'Automated check of the lending form.');
    await page.click('[data-lender-form] [data-submit]');
    await page.waitForTimeout(1800);
    const sent = await page.evaluate(() => ({ status: document.querySelector('[data-lender-form] [data-status]').textContent, ok: document.querySelector('[data-lender-form] [data-status]').classList.contains('is-ok'), name: document.querySelector('#f-name').value }));
    limited = /several requests/.test(sent.status); // six sends an hour from one address: later runs skip the sends
    if (limited) console.log('SKIP local form sends: the handler\'s hourly limit is used up');
    else log(sent.ok && sent.name === '', 'local: the form sends and clears ("' + sent.status + '")');
  }

  // Application
  await page.click('[data-lnav] .lnav-apply');
  await page.waitForTimeout(1500);
  const apply = await page.evaluate(() => { const s = document.querySelector('#apply'); const a = s.querySelector('a[data-apply-link]'); return { top: Math.round(s.getBoundingClientRect().top), href: a.href, target: a.target, btn: !!s.querySelector('[data-apply-load]'), frames: s.querySelectorAll('iframe').length, pill: document.querySelector('.lnav-apply').hasAttribute('aria-current') }; });
  log(apply.top < 300 && apply.href.startsWith(portal) && apply.target === '_blank' && apply.btn && apply.frames === 0 && !apply.pill, 'application part: link to the portal, and no frame is loaded until asked');
  if (process.env.FRAME !== '0') {
    await page.click('[data-apply-load]');
    await page.waitForTimeout(6000);
    const fr = page.frames().find((f) => f.url().startsWith(portal));
    const blocked = errs.filter((e) => /frame|Content Security Policy/i.test(e));
    let words = 0;
    if (fr) words = await fr.evaluate(() => document.body.innerText.trim().length).catch(() => 0);
    log(!!fr && blocked.length === 0 && words > 0, 'the portal opens inside the page' + (fr ? ' (' + fr.url() + ', ' + words + ' characters)' : '') + (blocked.length ? ': ' + blocked[0] : ''));
  }
  const own = errs.filter((e) => (!/floify|Failed to load resource/i.test(e) || e.startsWith('4') || e.startsWith('5')) && !(limited && e === '429 /contact.php'));
  log(own.length === 0, 'no console errors or failed requests' + (own.length ? ': ' + own.slice(0, 4).join(' | ') : ''));
  await ctx.close();

  // Phone
  ctx = await browser.newContext({ viewport: { width: 390, height: 780 }, isMobile: true, hasTouch: true });
  page = await ctx.newPage();
  const e2 = [];
  watch(page, e2);
  await page.goto(url);
  await page.waitForTimeout(3800);
  const ph = await page.evaluate(() => {
    const q = (s) => document.querySelector(s);
    const c = q('.lhero .lcard').getBoundingClientRect(), a = q('.lhero-actions a').getBoundingClientRect(), t = q('.lhero-title').getBoundingClientRect();
    return { card: [c.left, c.right, c.top, c.bottom].map(Math.round), applyBottom: Math.round(a.bottom), applyH: Math.round(a.height), titleBottom: Math.round(t.bottom), wide: document.documentElement.scrollWidth, tabs: Array.from(document.querySelectorAll('.lcalc-tab')).map((b) => { const r0 = b.getBoundingClientRect(); return r0.left >= 0 && r0.right <= 390 && r0.height >= 44; }).every(Boolean), live: q('[data-lturn]').classList.contains('is-live') };
  });
  log(ph.card[0] >= 0 && ph.card[1] <= 390 && ph.card[2] >= ph.titleBottom && ph.applyBottom <= 780 && ph.applyH >= 44, `phone: title, card and Apply for Loan fit the first screen (card ${ph.card.join(',')}, button ends ${ph.applyBottom})`);
  log(ph.wide <= 390 && ph.tabs, 'phone: no sideways scroll, every calculator tab is on screen and at least 44px tall');
  await page.evaluate(() => { const s = document.querySelector('[data-lturn]'); window.scrollTo(0, s.getBoundingClientRect().top + scrollY + s.offsetHeight - innerHeight); });
  await page.waitForTimeout(700);
  const pt = await page.evaluate(() => { const c = document.querySelector('.lturn .lcard').getBoundingClientRect(), k = document.querySelector('.lturn-copy').getBoundingClientRect(), n = document.querySelector('[data-nav]').getBoundingClientRect().bottom; return { ok: c.top >= n - 2 && c.left >= 0 && c.right <= 390 && c.bottom <= k.top + 8 && k.bottom <= innerHeight, o: getComputedStyle(document.querySelector('.lturn-copy')).opacity }; });
  log(ph.live && pt.ok && pt.o === '1', 'phone: the turning card ends above its copy, inside the screen');
  log(e2.length === 0, 'phone: no console errors or failed requests' + (e2.length ? ': ' + e2.slice(0, 4).join(' | ') : ''));
  await ctx.close();

  // Reduced motion: nothing is pinned or animated, everything is readable
  ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
  page = await ctx.newPage();
  await page.goto(url);
  await page.waitForTimeout(600);
  const rm = await page.evaluate(() => { const q = (s) => document.querySelector(s); const c = q('.lhero .lcard').getBoundingClientRect(); return { live: q('[data-lturn]').classList.contains('is-live'), actions: getComputedStyle(q('.lhero-actions')).opacity, card: c.width > 200 && c.top > 0 && c.bottom < innerHeight, copy: getComputedStyle(q('.lturn-copy')).opacity, anim: getComputedStyle(q('.lhero-rig')).animationName }; });
  log(!rm.live && rm.actions === '1' && rm.card && rm.copy === '1' && rm.anim === 'none', 'reduced motion: the card is in place at once and the second card is not pinned');
  await ctx.close();

  // No JavaScript
  ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, javaScriptEnabled: false });
  page = await ctx.newPage();
  await page.goto(url);
  await page.waitForTimeout(500);
  const nj = await page.evaluate(() => { const q = (s) => document.querySelector(s); const vis = (el) => !!el && getComputedStyle(el).display !== 'none' && getComputedStyle(el).visibility !== 'hidden'; return { reveal: Array.from(document.querySelectorAll('[data-reveal]')).every((el) => getComputedStyle(el).opacity === '1'), hero: getComputedStyle(q('.lhero-actions')).opacity, tabs: vis(q('.lcalc-tabs')), frame: vis(q('.lapply-frame')), link: q('#apply a[data-apply-link]').href, action: q('[data-lender-form]').getAttribute('action') }; });
  log(nj.reveal && nj.hero === '1' && !nj.tabs && !nj.frame && nj.link.startsWith(portal), 'no-JS: content is visible, the portal link stays, tabs and the in-page frame are hidden');
  if (local && !limited) {
    await page.fill('#f-name', 'Check Run'); await page.fill('#f-email', 'check@example.com'); await page.fill('#f-message', 'Automated check without JavaScript.');
    await page.waitForTimeout(4500); // the handler refuses a form that is filled in instantly
    await Promise.all([page.waitForNavigation({ timeout: 8000 }).catch(() => {}), page.click('[data-lender-form] [data-submit]')]);
    const back = page.url().replace(base, '');
    const note = await page.evaluate(() => { const s = document.querySelector('[data-lender-form] [data-status]'); return s ? s.textContent.trim() : ''; });
    log(/^\/american-direct-lender\?sent=1#contact$/.test(back) && note.length > 0, 'local no-JS: the form comes back to this page with a note (' + back + ' "' + note + '")');
  }
  await ctx.close();
  await browser.close();
  console.log(fails ? fails + ' failed' : 'all passed');
  process.exit(fails ? 1 : 0);
})();
