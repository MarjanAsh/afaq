// node gallery.js [outdir] : the picture band on the four company pages, on a phone and a desktop
const { chromium } = require('playwright');
const path = require('path');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const out = process.argv[2] || path.join(__dirname, 'out');
const PAGES = ['aria-seif-group', 'american-alliance-construction', 'american-direct-lender', 'luxury-houses'];
let pass = 0, fail = 0;
const ok = (name, cond, extra) => { if (cond) pass++; else fail++; console.log((cond ? 'PASS ' : 'FAIL ') + name + (extra !== undefined ? '  ' + JSON.stringify(extra) : '')); };

(async () => {
  const browser = await chromium.launch();
  for (const [w, h] of [[375, 812], [1440, 900]]) {
    for (const slug of PAGES) {
      const mobile = w < 700;
      const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: mobile, hasTouch: mobile, deviceScaleFactor: +(process.env.DSF || 1) });
      const page = await ctx.newPage();
      const errs = [];
      page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
      page.on('pageerror', (e) => errs.push(String(e)));
      await page.goto(base + '/' + slug);
      await page.waitForTimeout(600);
      const band = page.locator('.co-gallery');
      await band.scrollIntoViewIfNeeded();
      await page.evaluate(() => { const g = document.querySelector('.co-gallery'); window.scrollTo(0, g.getBoundingClientRect().top + scrollY - 90); });
      await page.waitForTimeout(1800);
      const r = await page.evaluate(() => {
        const g = document.querySelector('.co-gallery');
        const imgs = [...g.querySelectorAll('img')];
        return { cls: g.className, shots: imgs.length, loaded: imgs.filter((i) => i.complete && i.naturalWidth > 0).length, alts: imgs.filter((i) => i.alt.trim().length > 20).length,
          boxes: imgs.map((i) => { const b = i.getBoundingClientRect(); return [Math.round(b.width), Math.round(b.height)]; }), note: !!g.querySelector('.co-gallery-note'), over: document.documentElement.scrollWidth - innerWidth };
      });
      ok(`${slug} @${w}: three pictures, all loaded and described, note present, no overflow or errors`,
        r.shots === 3 && r.loaded === 3 && r.alts === 3 && r.note && r.over <= 0 && errs.length === 0 && r.boxes.every(([bw, bh]) => bw > 100 && bh > 80), [r, errs]);
      await page.screenshot({ path: path.join(out, `gallery-${slug}-${w}.jpg`), type: 'jpeg', quality: 82, fullPage: false });
      if (mobile) {
        await page.evaluate(() => window.scrollBy(0, innerHeight * 0.8));
        await page.waitForTimeout(900);
        await page.screenshot({ path: path.join(out, `gallery-${slug}-${w}-b.jpg`), type: 'jpeg', quality: 82 });
      }
      await ctx.close();
    }
  }
  await browser.close();
  console.log(`\n${pass} passed, ${fail} failed`);
  process.exit(fail ? 1 : 0);
})();
