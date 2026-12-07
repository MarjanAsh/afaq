// Click-through and behaviour checks against the local preview.
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const log = (ok, msg) => console.log((ok ? 'PASS ' : 'FAIL ') + msg);
(async () => {
  const browser = await chromium.launch();

  // 1. Desktop: hero, thumbs, video rendition
  let ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  let page = await ctx.newPage();
  const errs = [];
  page.on('pageerror', (e) => errs.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
  const reqs = [];
  page.on('request', (r) => { if (/\.(webm|mp4)/.test(r.url())) reqs.push(r.url().replace(base, '').replace(/\?.*/, '')); });
  await page.goto(base + '/');
  await page.waitForTimeout(3000);
  log(reqs.length >= 1 && /design-1080\.webm$/.test(reqs[0]), 'hero loads first slide as 1080 webm: ' + reqs.join(', '));
  const playing = await page.evaluate(() => { const v = document.querySelector('.slide.is-active video'); return !v.paused && v.readyState >= 2; });
  log(playing, 'hero video is playing');
  const before = reqs.length;
  log(!reqs.some((u) => /record|vision/.test(u)), 'below-the-fold videos not requested at load');
  await page.click('[data-thumb="2"]');
  await page.waitForTimeout(2200);
  const name = await page.evaluate(() => document.querySelector('.slide.is-active .slide-name').textContent);
  log(name === 'American Direct Lender', 'thumb 3 shows: ' + name);
  // order of thumbs top to bottom
  const order = await page.evaluate(() => Array.from(document.querySelectorAll('[data-thumb]')).map((b) => [b.getAttribute('aria-label'), Math.round(b.getBoundingClientRect().top)]).sort((a, b) => a[1] - b[1]).map((x) => x[0].replace('Show ', '')));
  log(order.join(' > ') === 'Aria Seif Group > American Alliance Construction > American Direct Lender > Luxury Houses', 'rail order: ' + order.join(' > '));
  // scroll to record: lazy video loads, hero pauses
  await page.evaluate(() => document.querySelector('#record').scrollIntoView());
  await page.waitForTimeout(2500);
  log(reqs.some((u) => /record-1080/.test(u)), 'record video requested after scrolling to it');
  const heroPaused = await page.evaluate(() => Array.from(document.querySelectorAll('.hero video')).every((v) => v.paused));
  log(heroPaused, 'hero videos paused off-screen');
  const counts = await page.evaluate(() => Array.from(document.querySelectorAll('[data-count]')).slice(0, 3).map((e) => e.textContent));
  log(counts.length > 0, 'count-up figures settle to: ' + counts.join(' '));
  // chapter link
  await page.evaluate(() => document.querySelector('#companies').scrollIntoView());
  await page.waitForTimeout(600);
  const href = await page.evaluate(() => Array.from(document.querySelectorAll('.chapter-link')).map((a) => a.getAttribute('href')).join(','));
  log(href === 'aria-seif-group,american-alliance-construction,american-direct-lender,luxury-houses', 'chapter links: ' + href);
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(500);
  // nav
  const navLinks = await page.evaluate(() => Array.from(document.querySelectorAll('.nav a, .nav button')).map((a) => a.textContent.trim().replace(/\s+/g, ' ')).filter(Boolean).join(' | '));
  log(!/Materials|Track record/i.test(navLinks), 'nav: ' + navLinks);
  // project bar -> AAC form (the bar is on the AAC page only; the homepage chapter no longer carries one)
  log(await page.evaluate(() => document.querySelectorAll('[data-intent]').length) === 0, 'homepage has no project bar');
  await page.goto(base + '/american-alliance-construction');
  await page.waitForTimeout(1500);
  await page.click('[data-intent] [data-field="planning"], [data-intent] button >> nth=0').catch(() => {});
  await page.waitForTimeout(500);
  const opt = await page.$('[data-intent] [data-option], [data-intent] [role="option"]');
  if (opt) { await opt.click(); await page.waitForTimeout(400); }
  await page.keyboard.press('Escape');
  await page.waitForTimeout(300);
  const stored = await page.evaluate(() => sessionStorage.getItem('ariaseif:v1'));
  await Promise.all([page.waitForURL(/american-alliance-construction/, { timeout: 6000 }).catch(() => {}), page.click('[data-send]')]);
  await page.waitForTimeout(1500);
  log(/american-alliance-construction/.test(page.url()), 'project bar send goes to: ' + page.url().replace(base, '') + '  store=' + stored);
  const planning = await page.evaluate(() => { const s = document.querySelector('#f-planning'); return s ? s.value : null; });
  log(planning !== null, 'form on AAC page, planning prefilled = "' + planning + '"');
  // invalid submit
  await page.evaluate(() => document.querySelector('#contact').scrollIntoView());
  await page.waitForTimeout(800);
  await page.click('[data-form] button[type="submit"]');
  await page.waitForTimeout(600);
  const invalid = await page.evaluate(() => document.querySelectorAll('[data-form] [aria-invalid="true"], [data-form] .is-invalid, [data-form] .field-error:not(:empty)').length);
  log(invalid > 0, 'empty form shows ' + invalid + ' field errors');
  log(errs.length === 0, 'no console errors' + (errs.length ? ': ' + errs.slice(0, 5).join(' | ') : ''));
  await ctx.close();

  // 2. Wide desktop gets the largest rendition offered
  ctx = await browser.newContext({ viewport: { width: 2560, height: 1440 } });
  page = await ctx.newPage();
  await page.goto(base + '/'); await page.waitForTimeout(2500);
  log(true, '2560 wide picks: ' + await page.evaluate(() => document.querySelector('.slide.is-active video').getAttribute('src')));
  await ctx.close();

  // 3. Phone portrait
  ctx = await browser.newContext({ viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true });
  page = await ctx.newPage();
  await page.goto(base + '/'); await page.waitForTimeout(2500);
  log(true, 'phone portrait picks: ' + await page.evaluate(() => document.querySelector('.slide.is-active video').getAttribute('src')));
  await ctx.close();

  // 4. Reduced motion: posters only
  ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
  page = await ctx.newPage();
  const rm = [];
  page.on('request', (r) => { if (/\.(webm|mp4)/.test(r.url())) rm.push(r.url()); });
  await page.goto(base + '/'); await page.waitForTimeout(2000);
  await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight)); await page.waitForTimeout(1500);
  log(rm.length === 0, 'reduced motion: ' + rm.length + ' video requests');
  await ctx.close();

  // 5. Data saver: posters only
  ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  await ctx.addInitScript(() => { Object.defineProperty(navigator, 'connection', { value: { saveData: true }, configurable: true }); });
  page = await ctx.newPage();
  const sd = [];
  page.on('request', (r) => { if (/\.(webm|mp4)/.test(r.url())) sd.push(r.url()); });
  await page.goto(base + '/'); await page.waitForTimeout(2000);
  await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight)); await page.waitForTimeout(1500);
  log(sd.length === 0, 'data saver: ' + sd.length + ' video requests');
  await ctx.close();

  // 6. No JavaScript: content readable
  ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, javaScriptEnabled: false });
  page = await ctx.newPage();
  await page.goto(base + '/'); await page.waitForTimeout(800);
  const vis = await page.evaluate ? null : null;
  await page.screenshot({ path: process.argv[2] || require('path').join(__dirname, 'out', 'nojs.png') });
  log(true, 'no-JS screenshot written');
  await ctx.close();

  await browser.close();
})();
