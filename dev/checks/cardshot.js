// node cardshot.js <w> <h> <outprefix> [p,p,...]  : the group card stage at given scroll progress values
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const [w, h, out, ps] = process.argv.slice(2);
const steps = (ps || '0,0.2,0.35,0.48,0.7,0.85,1').split(',').map(Number);
(async () => {
  const browser = await chromium.launch();
  const mobile = +w < 700;
  const ctx = await browser.newContext({ viewport: { width: +w, height: +h }, isMobile: mobile, hasTouch: mobile, deviceScaleFactor: +(process.env.DSF || 1), reducedMotion: process.env.REDUCE ? 'reduce' : 'no-preference', javaScriptEnabled: !process.env.NOJS });
  const page = await ctx.newPage();
  const errs = [];
  page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
  page.on('pageerror', (e) => errs.push(String(e)));
  await page.goto(base + '/');
  await page.waitForTimeout(1200);
  const info = await page.evaluate(() => {
    const s = document.querySelector('[data-gcard]');
    return { live: s.classList.contains('is-live'), top: s.getBoundingClientRect().top + scrollY, height: s.offsetHeight, vh: innerHeight, prev: s.previousElementSibling && s.previousElementSibling.id, next: s.nextElementSibling && s.nextElementSibling.id };
  });
  console.log(JSON.stringify(info));
  if (!info.live) {
    await page.evaluate((y) => window.scrollTo(0, y), info.top);
    await page.waitForTimeout(1200);
    await page.screenshot({ path: `${out}-static.jpg`, type: 'jpeg', quality: 80 });
    await page.evaluate((y) => window.scrollTo(0, y), info.top + info.vh * 0.9);
    await page.waitForTimeout(900);
    await page.screenshot({ path: `${out}-static2.jpg`, type: 'jpeg', quality: 80 });
  } else {
    for (const p of steps) {
      await page.evaluate((y) => window.scrollTo(0, y), info.top + (info.height - info.vh) * p);
      await page.waitForTimeout(p === steps[0] ? 2200 : 900);
      await page.screenshot({ path: `${out}-${String(Math.round(p * 100)).padStart(3, '0')}.jpg`, type: 'jpeg', quality: 80 });
    }
  }
  const over = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
  console.log('overflow', over, 'errors', JSON.stringify(errs));
  await browser.close();
})();
