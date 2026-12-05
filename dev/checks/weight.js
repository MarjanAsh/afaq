// node weight.js [path] : transferred bytes at load and after scrolling the whole page, per viewport
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
const path = process.argv[2] || '/';
const VIEWS = (process.env.ONLY ? [[+process.env.ONLY, +process.env.ONLY < 700 ? 812 : 900, +process.env.ONLY < 700]] : [[375, 812, true], [768, 1024, false], [1024, 768, false], [1440, 900, false], [1920, 1080, false], [2560, 1440, false]]);
(async () => {
  const browser = await chromium.launch();
  for (const [w, h, mobile] of VIEWS) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: mobile, hasTouch: mobile, deviceScaleFactor: mobile ? 3 : 1 });
    const page = await ctx.newPage();
    const cdp = await ctx.newCDPSession(page);
    await cdp.send('Network.enable');
    const types = {}; const urls = {};
    cdp.on('Network.responseReceived', (e) => { types[e.requestId] = e.type; urls[e.requestId] = e.response.url; });
    let bytes = {}; let vids = new Set(); const per = {}; const hits = {};
    cdp.on('Network.loadingFinished', (e) => {
      const t = types[e.requestId] || 'Other';
      bytes[t] = (bytes[t] || 0) + e.encodedDataLength;
      if (/\.(webm|mp4)/.test(urls[e.requestId] || '')) { const n = urls[e.requestId].replace(/^.*\/assets\/videos\//, '').replace(/\?.*/, ''); vids.add(n); per[n] = (per[n] || 0) + e.encodedDataLength; hits[n] = (hits[n] || 0) + 1; }
    });
    cdp.on('Network.dataReceived', () => {});
    const sum = () => Object.values(bytes).reduce((a, b) => a + b, 0);
    const fmt = (o) => Object.entries(o).map(([k, v]) => `${k} ${(v / 1024).toFixed(0)}K`).join(', ');
    await page.goto(base + path, { waitUntil: 'load' });
    await page.waitForTimeout(6000);
    const atLoad = sum(); const loadBy = fmt(bytes); const loadVids = [...vids].join(' ');
    const height = await page.evaluate(() => document.scrollingElement.scrollHeight);
    for (let y = 0; y < height; y += Math.round(h * 0.6)) { await page.evaluate((yy) => window.scrollTo(0, yy), y); await page.waitForTimeout(700); }
    await page.waitForTimeout(4000);
    console.log(`${w}x${h}: first view ${(atLoad / 1048576).toFixed(2)} MB [${loadBy}] videos: ${loadVids}`);
    console.log(`           whole page scrolled ${(sum() / 1048576).toFixed(2)} MB; videos: ${[...vids].join(' ')}`);
    console.log(`           by type: ${fmt(bytes)}`);
    if (process.env.DETAIL) console.log('           ' + Object.keys(per).map((n) => `${n} x${hits[n]} ${(per[n] / 1024).toFixed(0)}K`).join(', '));
    await ctx.close();
  }
  await browser.close();
})();
