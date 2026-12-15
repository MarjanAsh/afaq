/* American Direct Lender's page: the card that leans to the pointer, the strip of page links, the turning card,
   the loan calculators, the application frame and the inquiry form. Loaded only on that page, after site.js. */
(function () {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const lerp = (a, b, t) => a + (b - a) * t;
  const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
  const span = (v, a, b) => clamp((v - a) / (b - a), 0, 1);
  const mqReduce = matchMedia('(prefers-reduced-motion: reduce)');
  const mqFine = matchMedia('(hover: hover) and (pointer: fine)');
  const mqPhone = matchMedia('(max-width: 640px)');
  const reduce = () => mqReduce.matches;
  const saveData = !!(navigator.connection && navigator.connection.saveData);
  const navH = () => ($('[data-nav]') ? $('[data-nav]').offsetHeight : 74);

  /* ------------------------------------------------------------ hero card */
  /* On a mouse the card leans a little toward the pointer, once its opening has finished. */
  function initLean() {
    const hero = $('[data-lhero]'), rig = $('[data-lean]');
    if (!hero || !rig || !mqFine.matches || reduce()) return;
    let ready = false;
    setTimeout(() => { ready = true; }, 2900);
    hero.addEventListener('pointermove', (e) => {
      if (!ready) return;
      const r = hero.getBoundingClientRect();
      rig.style.setProperty('--lx', ((e.clientX - r.left) / r.width - 0.5) * 16 + 'deg');
      rig.style.setProperty('--ly', -((e.clientY - r.top) / r.height - 0.5) * 8 + 'deg');
    });
    hero.addEventListener('pointerleave', () => { rig.style.removeProperty('--lx'); rig.style.removeProperty('--ly'); });
  }

  /* ----------------------------------------------------------- page links */
  /* The strip under the hero marks the part of the page being read; links inside the page glide to their part. */
  function initLinks() {
    const strip = $('[data-lnav]');
    $$('#main a[href^="#"]').forEach((a) => {
      const id = a.getAttribute('href').slice(1);
      if (!id || id === 'contact') return; // site.js takes #contact to the form and puts the cursor in it
      a.addEventListener('click', (e) => {
        const target = document.getElementById(id);
        if (!target || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: reduce() ? 'auto' : 'smooth', block: 'start' });
        if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
        if (history.replaceState) history.replaceState(null, '', '#' + id);
      });
    });
    if (!strip) return;
    const list = $('ul', strip);
    const links = $$('a[href^="#"]:not(.lnav-apply)', strip).map((a) => ({ a, sec: document.getElementById(a.getAttribute('href').slice(1)) })).filter((l) => l.sec);
    // Parts with no link of their own still end the part before them, so no link stays marked through them.
    ['card', 'approach', 'apply', 'find-us'].forEach((id) => { const sec = document.getElementById(id); if (sec) links.push({ a: null, sec }); });
    let current = null, queued = false;
    const mark = () => {
      queued = false;
      const line = window.innerHeight * 0.42;
      let best = null, bestTop = -Infinity;
      links.forEach((l) => { const top = l.sec.getBoundingClientRect().top; if (top <= line && top > bestTop) { best = l; bestTop = top; } });
      if (best === current) return;
      if (current && current.a) current.a.removeAttribute('aria-current');
      current = best;
      if (!best || !best.a) return;
      best.a.setAttribute('aria-current', 'true');
      // Keep the marked link in view where the strip scrolls sideways (phones).
      const left = best.a.offsetLeft - list.offsetLeft, right = left + best.a.offsetWidth;
      if (left < list.scrollLeft + 16) list.scrollLeft = Math.max(0, left - 16);
      else if (right > list.scrollLeft + list.clientWidth - 16) list.scrollLeft = right - list.clientWidth + 16;
    };
    addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(mark); } }, { passive: true });
    mark();
  }

  /* --------------------------------------------------------- turning card */
  /* The section is plain until this adds .is-live; from then on the card, the words behind it and the closing
     copy follow the scroll position through the pinned stage. */
  function initTurn() {
    const sec = $('[data-lturn]');
    if (!sec) return;
    const stage = $('.lturn-stage', sec), rig = $('.lturn-rig', sec), copy = $('.lturn-copy', sec);
    const wordsBox = $('.lturn-words', sec), words = $$('span', wordsBox), sheens = $$('.lcard-sheen', sec);
    const mqTall = matchMedia('(min-height: 561px)');
    const can3d = !!(window.CSS && CSS.supports && CSS.supports('transform-style', 'preserve-3d'));
    let live = false, seen = false, raf = 0, H = 0, ch = 0, track = 1, copyTop = 0, p = 0, wordsO = '';

    const measure = () => { H = stage.offsetHeight; ch = rig.offsetHeight; copyTop = copy.offsetTop; track = Math.max(1, sec.offsetHeight - H); };
    const run = () => { if (live && seen && !raf) raf = requestAnimationFrame(frame); };
    const setLive = () => {
      const on = can3d && mqTall.matches && !reduce() && !saveData;
      if (on !== live) {
        live = on;
        sec.classList.toggle('is-live', on);
        if (!on) {
          [rig, copy].concat(sheens, words).forEach((el) => { el.style.transform = ''; el.style.opacity = ''; el.style.pointerEvents = ''; });
          wordsBox.style.removeProperty('--o'); wordsO = '';
        }
      }
      if (live) { measure(); run(); }
    };

    function frame(now) {
      raf = 0;
      if (!live || !seen) return;
      const secTop = sec.getBoundingClientRect().top;
      p = clamp(-secTop / track, 0, 1);
      // The card starts to rise while the stage is still scrolling into place, so the pinned stage is never empty.
      const rise = ease(span(clamp(1 - secTop / H, 0, 1) * 0.6 + span(p, 0, 0.1) * 0.4, 0.2, 1));
      const spin = ease(span(p, 0.04, 0.7));
      const level = ease(span(p, 0.1, 0.46));   // from standing on its short side to lying level
      const near = ease(span(p, 0.1, 0.6));
      const settle = ease(span(p, 0.72, 0.93));
      const mid = Math.sin(Math.PI * span(p, 0.06, 0.76));
      // The card comes up on its side, makes one full turn about the upright axis (the back passes on the way),
      // grows toward the reader and ends level above the closing copy, never under the navigation.
      const rotY = lerp(-38, 350, spin) + Math.sin(now / 1500) * 2.2;
      const rotZ = lerp(90, 0, level);
      const rotX = 5 - mid * 11;
      const centre = H * (mqPhone.matches ? 0.4 : 0.44);
      const top = navH() + (mqPhone.matches ? 0 : 56) + ch * 0.5 + 16;
      const endY = clamp(copyTop - H * 0.05 - ch * 0.5, Math.min(top, centre), centre);
      const y = (1 - rise) * H * 0.84 - settle * (centre - endY) + (H * 0.44 - centre) * -1;
      const scale = lerp(0.62, 1.14, near) - settle * 0.14;
      rig.style.transform = `translate3d(0,${y.toFixed(1)}px,0) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) rotateZ(${rotZ.toFixed(2)}deg) scale(${scale.toFixed(4)})`;
      const turn = rotY / 180 + 0.25;
      const sheenX = lerp(-130, 190, turn - Math.floor(turn));
      sheens.forEach((s) => { s.style.transform = `translateX(${sheenX.toFixed(1)}%)`; });

      // Three words pass behind the card, alternate lines in opposite directions.
      const o = (span(p, 0.08, 0.26) * (1 - span(p, 0.64, 0.82))).toFixed(2);
      if (o !== wordsO) { wordsO = o; wordsBox.style.setProperty('--o', o); }
      words.forEach((w, i) => { w.style.transform = `translate3d(calc(-50% + ${((i % 2 ? 1 : -1) * (p - 0.45) * 64).toFixed(2)}vw),0,0)`; });

      const told = span(p, 0.84, 0.96);
      copy.style.opacity = told.toFixed(3);
      copy.style.transform = `translate3d(0,${((1 - told) * 28).toFixed(1)}px,0)`;
      copy.style.pointerEvents = told > 0.6 ? '' : 'none';
      raf = requestAnimationFrame(frame);
    }

    setLive();
    mqReduce.addEventListener('change', setLive);
    mqTall.addEventListener('change', setLive);
    let rz = 0;
    addEventListener('resize', () => { clearTimeout(rz); rz = setTimeout(setLive, 150); });
    new IntersectionObserver(([en]) => { seen = en.isIntersecting; run(); }).observe(sec);
    // The buttons only show at the end of the turn: a keyboard user who tabs onto one is taken there.
    copy.addEventListener('focusin', () => {
      if (live && p < 0.96) window.scrollTo(0, sec.getBoundingClientRect().top + window.scrollY + track);
    });
  }

  /* ---------------------------------------------------------- calculators */
  const usd = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
  const whole = new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 });
  const money = (v) => usd.format(Math.round(v));
  const plural = (n, word) => n + ' ' + word + (n === 1 ? '' : 's');
  const duration = (months) => {
    const y = Math.floor(months / 12), m = months % 12;
    return [y ? plural(y, 'year') : '', m ? plural(m, 'month') : ''].filter(Boolean).join(' ') || '0 months';
  };
  /* Monthly payment of a fixed-rate loan (the standard amortization formula; a zero rate is the principal spread evenly). */
  const payment = (principal, annualPct, months) => {
    if (!(principal > 0) || !(months > 0)) return 0;
    const r = annualPct / 1200;
    return r === 0 ? principal / months : principal * r / (1 - Math.pow(1 + r, -months));
  };
  const rateOk = (r) => r >= 0 && r <= 30;

  /* Each calculator takes g(id) (the number in a field, NaN when it is not one) and returns what to show:
     out (text by data-out), bad (fields to mark), msg, and whatever else its panel draws. */
  const CALC = {
    mortgage(g) {
      const price = g('m-price'), down = g('m-down') || 0, rate = g('m-rate'), years = g('m-term');
      const tax = g('m-tax') || 0, ins = g('m-ins') || 0, hoa = g('m-hoa') || 0;
      const bad = [];
      if (!(price > 0)) bad.push('m-price');
      if (down < 0 || (price > 0 && down >= price)) bad.push('m-down');
      if (!rateOk(rate)) bad.push('m-rate');
      [['m-tax', tax], ['m-ins', ins], ['m-hoa', hoa]].forEach(([id, v]) => { if (v < 0) bad.push(id); });
      const share = price > 0 && down >= 0 ? whole.format(Math.round(down / price * 1000) / 10) + '% of the price' : '';
      if (bad.length) {
        return { bad, hints: { 'm-down': share }, msg: bad[0] === 'm-price' ? 'Enter a home price.' : bad[0] === 'm-down' ? 'The down payment has to be less than the home price.' : bad[0] === 'm-rate' ? 'Enter an interest rate between 0 and 30%.' : 'Costs cannot be negative.' };
      }
      const loan = price - down, n = years * 12, pi = payment(loan, rate, n), r = rate / 1200;
      const extras = tax / 12 + ins / 12 + hoa;
      const rows = [];
      let balance = loan, yp = 0, yi = 0;
      for (let m = 1; m <= n; m++) {
        const interest = balance * r, principal = Math.min(pi - interest, balance);
        balance -= principal; yp += principal; yi += interest;
        if (m % 12 === 0 || m === n) { rows.push([Math.ceil(m / 12), money(yp), money(yi), money(Math.max(0, balance))]); yp = 0; yi = 0; }
      }
      return {
        bad, hints: { 'm-down': share }, rows, bar: pi * n > 0 ? loan / (pi * n) : 1, hide: { 'm-total': extras <= 0 },
        out: { 'm-pi': money(pi), 'm-total': money(pi + extras) + ' per month', 'm-loan': money(loan), 'm-interest': money(pi * n - loan), 'm-paid': money(pi * n) },
      };
    },

    /* A loan amount paid monthly from a chosen first month. With an adjustable rate the schedule takes the highest path the
       limits allow: the rate rises by the full step at each change, never past the starting rate plus the lifetime limit, and
       the payment is worked out again on the balance and the months left. */
    amort(g) {
      const loan = g('a-loan'), rate0 = g('a-rate'), years = g('a-term'), arm = g('a-type') === 1;
      const first = g('a-first'), every = g('a-every'), cap = g('a-cap'), life = g('a-life');
      const month0 = Math.round(g('a-month')) - 1, year0 = g('a-year');
      const n = years * 12, bad = [];
      if (!(loan > 0 && loan <= 1e9)) bad.push('a-loan');
      if (!rateOk(rate0)) bad.push('a-rate');
      if (arm) {
        if (!(Number.isInteger(first) && first >= 1 && first < n)) bad.push('a-first');
        if (!(Number.isInteger(every) && every >= 1 && every <= n)) bad.push('a-every');
        if (!(cap >= 0 && cap <= 30)) bad.push('a-cap');
        if (!(life >= 0 && life <= 30)) bad.push('a-life');
      }
      if (!(Number.isInteger(year0) && year0 >= 1900 && year0 <= 2200)) bad.push('a-year');
      if (bad.length) {
        const f = bad[0];
        return { bad, arm, msg: f === 'a-loan' ? 'Enter a loan amount.' : f === 'a-rate' ? 'Enter an interest rate between 0 and 30%.' : f === 'a-first' ? 'Enter the months before the first change, in whole months and shorter than the term.' : f === 'a-every' ? 'Enter how often the rate changes, in whole months.' : f === 'a-year' ? 'Enter the year of the first payment, for example ' + new Date().getFullYear() + '.' : 'Enter a rate limit between 0 and 30%.' };
      }
      const label = (m) => new Date(year0, month0 + m - 1, 1).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
      const pct = (v) => whole.format(Math.round(v * 1000) / 1000) + '%';
      const ceiling = rate0 + (arm ? life : 0);
      let rate = rate0, balance = loan, pay = payment(loan, rate, n), start = pay, top = pay, topAt = 1, topRate = rate, interestSum = 0, paidSum = 0;
      const months = [], yearRows = [];
      let yp = 0, yi = 0, yLabel = year0;
      for (let m = 1; m <= n; m++) {
        if (arm && m > first && (m - first - 1) % every === 0) {
          const next = Math.min(rate + cap, ceiling);
          if (next !== rate) { rate = next; pay = payment(balance, rate, n - m + 1); }
        }
        const before = balance, interest = balance * rate / 1200;
        const principal = m === n ? balance : Math.min(pay - interest, balance);
        const amount = principal + interest;
        balance -= principal; interestSum += interest; paidSum += amount;
        if (amount > top + 0.005 && m < n) { top = amount; topAt = m; }
        topRate = Math.max(topRate, rate);
        months.push([label(m), pct(rate), money(amount), money(principal), money(interest), money(Math.max(0, balance))]);
        const y = new Date(year0, month0 + m - 1, 1).getFullYear();
        if (y !== yLabel) { yearRows.push([String(yLabel), money(yp), money(yi), money(before)]); yp = 0; yi = 0; yLabel = y; }
        yp += principal; yi += interest;
      }
      yearRows.push([String(yLabel), money(yp), money(yi), money(0)]);
      const rises = arm && top > start + 0.5;
      return {
        bad, arm, rows: { 'a-years': yearRows, 'a-months': months }, bar: paidSum > 0 ? loan / paidSum : 1,
        hide: { 'a-max': !arm, 'a-maxrate': !arm },
        out: {
          'a-label': arm ? 'Starting principal and interest' : 'Monthly principal and interest',
          'a-pay': money(start),
          'a-max': rises ? money(top) + ' from ' + label(topAt) : 'No rise',
          'a-maxrate': pct(topRate),
          'a-loan-out': money(loan), 'a-interest': money(interestSum), 'a-paid': money(paidSum), 'a-end': label(n),
        },
      };
    },

    refi(g) {
      const current = g('r-current'), balance = g('r-balance'), rate = g('r-rate'), years = g('r-term'), costs = g('r-costs') || 0;
      const bad = [];
      if (!(current > 0)) bad.push('r-current');
      if (!(balance > 0)) bad.push('r-balance');
      if (!rateOk(rate)) bad.push('r-rate');
      if (costs < 0) bad.push('r-costs');
      if (bad.length) return { bad, msg: bad[0] === 'r-current' ? 'Enter your current monthly payment.' : bad[0] === 'r-balance' ? 'Enter the balance to refinance.' : bad[0] === 'r-rate' ? 'Enter an interest rate between 0 and 30%.' : 'Closing costs cannot be negative.' };
      const next = payment(balance, rate, years * 12), saving = current - next;
      const out = { 'r-new': money(next), 'r-saving': saving > 0 ? money(saving) : 'None', 'r-costs-out': money(costs), 'r-years': '' };
      // Break-even = closing costs / monthly saving; there is none when the new payment is not lower.
      if (saving <= 0) { out['r-months'] = 'No break-even'; return { bad, out, msg: 'The new payment is not lower than the current one, so the closing costs are not recovered through the payment.' }; }
      const months = costs > 0 ? Math.ceil(costs / saving) : 0;
      out['r-months'] = plural(months, 'month');
      out['r-years'] = months >= 12 ? '(' + duration(months) + ')' : '';
      return { bad, out };
    },

    rent(g) {
      const rent = g('v-rent'), up = g('v-rentup') || 0, price = g('v-price'), down = g('v-down') || 0, rate = g('v-rate'), term = g('v-term');
      const stay = Math.round(g('v-stay')), grow = g('v-grow') || 0, taxP = g('v-tax') || 0, ins = g('v-ins') || 0, upkeepP = g('v-upkeep') || 0, buyP = g('v-buy') || 0, sellP = g('v-sell') || 0;
      const bad = [];
      if (!(rent > 0)) bad.push('v-rent');
      if (!(price > 0)) bad.push('v-price');
      if (down < 0 || (price > 0 && down >= price)) bad.push('v-down');
      if (!rateOk(rate)) bad.push('v-rate');
      if (!(stay >= 1 && stay <= 40)) bad.push('v-stay');
      [['v-rentup', up, -20, 30], ['v-grow', grow, -20, 30], ['v-tax', taxP, 0, 10], ['v-ins', ins, 0, 1e7], ['v-upkeep', upkeepP, 0, 10], ['v-buy', buyP, 0, 20], ['v-sell', sellP, 0, 20]]
        .forEach(([id, v, lo, hi]) => { if (v < lo || v > hi) bad.push(id); });
      if (bad.length) {
        const first = bad[0];
        return { bad, msg: first === 'v-rent' ? 'Enter the monthly rent.' : first === 'v-price' ? 'Enter a home price.' : first === 'v-down' ? 'The down payment has to be less than the home price.' : first === 'v-rate' ? 'Enter an interest rate between 0 and 30%.' : first === 'v-stay' ? 'Enter how long you plan to stay, from 1 to 40 years.' : 'One of the assumptions is outside its range.' };
      }
      const loan = price - down, n = term * 12, pi = payment(loan, rate, n), r = rate / 1200;
      let renting = 0, paid = down + price * buyP / 100, balance = loan, monthRent = rent, month = 0, even = 0, owning = 0;
      for (let y = 1; y <= stay; y++) {
        for (let m = 0; m < 12; m++) {
          if (month < n && balance > 0) { const interest = balance * r, principal = Math.min(pi - interest, balance); balance -= principal; paid += principal + interest; }
          month++;
        }
        renting += monthRent * 12; monthRent *= 1 + up / 100;
        paid += price * taxP / 100 + ins + price * upkeepP / 100;
        // If the home were sold at the end of this year: what is left after selling costs and repaying the loan.
        const left = price * Math.pow(1 + grow / 100, y) * (1 - sellP / 100) - Math.max(0, balance);
        owning = paid - left;
        if (!even && owning <= renting) even = y;
      }
      const gap = renting - owning;
      return {
        bad,
        out: {
          'v-label': 'Over ' + plural(stay, 'year'),
          'v-verdict': Math.abs(gap) < 0.5 ? 'About the same' : gap > 0 ? 'Owning costs ' + money(gap) + ' less' : 'Renting costs ' + money(-gap) + ' less',
          'v-renting': money(renting), 'v-owning': money(owning), 'v-even': even ? 'Year ' + even : 'Not within ' + plural(stay, 'year'),
        },
      };
    },

    payoff(g) {
      const balance = g('p-balance'), rate = g('p-rate'), years = g('p-years'), extra = g('p-extra') || 0;
      const bad = [];
      if (!(balance > 0)) bad.push('p-balance');
      if (!rateOk(rate)) bad.push('p-rate');
      if (!(years >= 1 && years <= 40)) bad.push('p-years');
      if (extra < 0) bad.push('p-extra');
      if (bad.length) return { bad, msg: bad[0] === 'p-balance' ? 'Enter the loan balance.' : bad[0] === 'p-rate' ? 'Enter an interest rate between 0 and 30%.' : bad[0] === 'p-years' ? 'Enter the years remaining, from 1 to 40.' : 'The extra payment cannot be negative.' };
      const n = Math.round(years * 12), base = payment(balance, rate, n), r = rate / 1200, pay = base + extra;
      let b = balance, months = 0, interest = 0;
      while (b > 0.005 && months < n) { const i = b * r; b -= Math.min(pay - i, b); interest += i; months++; }
      const sooner = n - months;
      return {
        bad,
        out: { 'p-sooner': sooner > 0 ? duration(sooner) : 'No change', 'p-saved': money(Math.max(0, base * n - balance - interest)), 'p-time': duration(months), 'p-pay': money(pay) },
      };
    },
  };

  function initCalc() {
    const root = $('[data-lcalc]');
    if (!root) return;
    const tabs = $$('[role="tab"]', root), panels = $$('[data-calc]', root);

    panels.forEach((panel) => {
      const fn = CALC[panel.dataset.calc];
      const fields = $$('[data-in]', panel);
      const number = (el) => { const v = parseFloat(String(el.value).replace(/[^0-9.\-]/g, '')); return isFinite(v) ? v : NaN; };
      const g = (id) => { const el = $('[data-in="' + id + '"]', panel); return el ? number(el) : NaN; };
      const msg = $('[data-msg]', panel);
      const work = () => {
        const res = fn(g);
        fields.forEach((el) => { const box = el.closest('.lf-box'); const wrong = res.bad.includes(el.dataset.in); if (box) box.classList.toggle('is-bad', wrong); el.setAttribute('aria-invalid', String(wrong)); });
        $$('[data-out]', panel).forEach((el) => { el.textContent = res.out && res.out[el.dataset.out] !== undefined ? res.out[el.dataset.out] : '–'; });
        Object.entries(res.hints || {}).forEach(([id, text]) => { const h = $('[data-hint="' + id + '"]', panel); if (h && text) h.textContent = text; });
        Object.entries(res.hide || {}).forEach(([key, off]) => { const row = $('[data-out="' + key + '"]', panel); if (row) row.closest('.lout-row').hidden = off; });
        if (res.bad.length) $$('.lout-row.is-extra, .lout-row.is-arm', panel).forEach((row) => { row.hidden = true; });
        if (res.arm !== undefined) $$('[data-arm]', panel).forEach((el) => { el.hidden = !res.arm; });
        msg.textContent = res.msg || ''; msg.hidden = !res.msg;
        const bar = $('[data-bar]', panel);
        if (bar) bar.style.width = (clamp(res.bar === undefined ? 0 : res.bar, 0, 1) * 100).toFixed(1) + '%';
        // rows: one list for the panel's only table, or lists keyed by data-rows when a panel has several.
        $$('[data-rows]', panel).forEach((body) => {
          const list = Array.isArray(res.rows) ? res.rows : (res.rows || {})[body.dataset.rows] || [];
          const frag = document.createDocumentFragment();
          list.forEach((cells) => { const tr = document.createElement('tr'); cells.forEach((c) => { const td = document.createElement('td'); td.textContent = c; tr.appendChild(td); }); frag.appendChild(tr); });
          body.replaceChildren(frag);
        });
      };
      fields.forEach((el) => {
        el.addEventListener('input', work);
        el.addEventListener('change', work);
        // Amounts are regrouped with commas when the field is left.
        if (el.hasAttribute('data-money')) el.addEventListener('blur', () => { const v = number(el); if (v >= 0) el.value = whole.format(v); });
        el.addEventListener('keydown', (e) => { if (e.key === 'Enter') el.blur(); });
      });
      work();
      // Print: only this panel, with its schedules open; the page goes back as it was afterwards.
      const print = $('[data-print]', panel);
      if (print) {
        print.addEventListener('click', () => {
          const shut = $$('details', panel).filter((d) => !d.open);
          shut.forEach((d) => { d.open = true; });
          document.documentElement.classList.add('is-printing');
          panel.classList.add('is-print');
          const done = () => { shut.forEach((d) => { d.open = false; }); document.documentElement.classList.remove('is-printing'); panel.classList.remove('is-print'); window.removeEventListener('afterprint', done); };
          window.addEventListener('afterprint', done);
          window.print();
        });
      }
    });

    // Tabs: one calculator at a time; arrow keys move between them.
    const choose = (tab, focus) => {
      tabs.forEach((t) => { const on = t === tab; t.setAttribute('aria-selected', String(on)); t.tabIndex = on ? 0 : -1; });
      panels.forEach((p) => { p.hidden = p.id !== tab.getAttribute('aria-controls'); });
      if (focus) tab.focus();
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => choose(tab, false));
      tab.addEventListener('keydown', (e) => {
        const to = e.key === 'ArrowRight' ? tabs[(i + 1) % tabs.length] : e.key === 'ArrowLeft' ? tabs[(i - 1 + tabs.length) % tabs.length] : e.key === 'Home' ? tabs[0] : e.key === 'End' ? tabs[tabs.length - 1] : null;
        if (to) { e.preventDefault(); choose(to, true); }
      });
    });
    if (tabs.length) choose(tabs.find((t) => t.getAttribute('aria-selected') === 'true') || tabs[0], false);
  }

  /* ---------------------------------------------------------- application */
  /* The portal is the lender's provider's own page; nothing is requested from it until the visitor asks. */
  function initApply() {
    $$('[data-apply]').forEach((box) => {
      const btn = $('[data-apply-load]', box);
      if (!btn) return;
      btn.addEventListener('click', () => {
        const f = document.createElement('iframe');
        f.src = box.dataset.apply;
        f.title = box.dataset.applyTitle || 'Loan application';
        f.referrerPolicy = 'strict-origin-when-cross-origin';
        box.classList.add('is-loaded');
        const sec = box.closest('.lapply');
        if (sec) sec.classList.add('is-open');
        box.replaceChildren(f);
        box.scrollIntoView({ behavior: reduce() ? 'auto' : 'smooth', block: 'nearest' });
        f.focus({ preventScroll: true });
      });
    });
  }

  /* ----------------------------------------------------------------- form */
  function initForm() {
    const form = $('[data-lender-form]');
    if (!form) return;
    const f = { name: $('#f-name'), email: $('#f-email'), phone: $('#f-phone') };
    const status = $('[data-status]', form), submit = $('[data-submit]', form);
    const rules = {
      name: (v) => v.trim().length >= 2,
      email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()),
      phone: (v) => v.trim() === '' || /^[0-9+().\-\s]{7,40}$/.test(v.trim()),
    };
    const setStatus = (text, kind) => {
      status.textContent = text;
      status.classList.toggle('is-ok', kind === 'ok');
      status.classList.toggle('is-err', kind === 'err');
    };
    const check = (k) => {
      const ok = rules[k](f[k].value);
      f[k].setAttribute('aria-invalid', String(!ok));
      const err = $('#e-' + k); if (err) err.hidden = ok;
      return ok;
    };
    if (status.textContent.trim()) status.classList.add(/received|sent/.test(status.textContent) ? 'is-ok' : 'is-err');
    Object.keys(rules).forEach((k) => {
      f[k].addEventListener('blur', () => { if (f[k].value) check(k); });
      f[k].addEventListener('input', () => { if (f[k].getAttribute('aria-invalid') === 'true') check(k); });
    });
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const bad = Object.keys(rules).filter((k) => !check(k));
      if (bad.length) { f[bad[0]].focus(); setStatus('Check the highlighted fields and try again.', 'err'); return; }
      if (!window.fetch) { form.submit(); return; }
      submit.classList.add('is-busy'); submit.setAttribute('aria-busy', 'true');
      setStatus('Sending your request…', '');
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (data.token) form.elements.token.value = data.token;
        if (res.ok && data.ok) {
          setStatus(data.message || 'Thank you. Your request has been received.', 'ok');
          ['name', 'email', 'phone', 'message'].forEach((n) => { form.elements[n].value = ''; });
        } else {
          if (data.errors) Object.keys(data.errors).forEach((k) => { if (f[k]) { f[k].setAttribute('aria-invalid', 'true'); const err = $('#e-' + k); if (err) { err.textContent = data.errors[k]; err.hidden = false; } } });
          setStatus(data.message || 'Something went wrong sending your request. Please try again in a moment.', 'err');
        }
      } catch (err) {
        setStatus('The connection dropped before your request was sent. Check your connection and try again.', 'err');
      } finally {
        submit.classList.remove('is-busy'); submit.removeAttribute('aria-busy');
      }
    });
  }

  initLean();
  initLinks();
  initTurn();
  initCalc();
  initApply();
  initForm();
})();
