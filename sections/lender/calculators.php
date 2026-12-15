<?php
/*
 * Loan calculators (client, Dec 2026): mortgage payment, payment and amortization (fixed or adjustable rate, with a
 * dated month-by-month schedule and a print view), refinance break-even, rent vs own, early payoff.
 * Everything is worked out in the browser by lender.js; nothing typed here is sent anywhere. The numbers that
 * stand in the fields are examples to start from, not an offer or a quoted rate, and every result is an estimate.
 */
$calcs = [
    'mortgage' => ['Mortgage payment', 'house-line', 'Estimate the monthly principal and interest, with taxes, insurance and HOA if you add them.'],
    'amort'    => ['Payment and amortization', 'list', 'Enter a loan amount for the payment and the full schedule, month by month, with a fixed or an adjustable rate.'],
    'refi'     => ['Refinance break-even', 'scales', 'Compare your current payment with a new loan and see how long the closing costs take to pay back.'],
    'rent'     => ['Rent vs own', 'key', 'Compare what renting and owning cost over the years you plan to stay.'],
    'payoff'   => ['Early payoff', 'calendar-blank', 'See what an extra amount each month does to the payoff date and the interest.'],
];
/* One labelled field. $kind: money ($ in front), pct (% behind), years, months or plain. */
$field = static function (string $id, string $label, string $value, string $kind = 'money', string $hint = ''): string {
    $pre = $kind === 'money' ? '<span class="lf-fix" aria-hidden="true">$</span>' : '';
    $post = $kind === 'pct' ? '<span class="lf-fix" aria-hidden="true">%</span>' : ($kind === 'years' || $kind === 'months' ? '<span class="lf-fix" aria-hidden="true">' . $kind . '</span>' : '');
    return '<div class="lf"><label for="' . e($id) . '">' . e($label) . '</label>'
        . '<div class="lf-box lf-box--' . e($kind) . '">' . $pre
        . '<input id="' . e($id) . '" data-in="' . e($id) . '" type="text" inputmode="decimal" autocomplete="off" spellcheck="false" enterkeyhint="done" value="' . e($value) . '"'
        . ($kind === 'money' ? ' data-money' : '') . ($hint !== '' ? ' aria-describedby="' . e($id) . '-hint"' : '') . '>' . $post . '</div>'
        . ($hint !== '' ? '<p class="lf-hint" id="' . e($id) . '-hint" data-hint="' . e($id) . '">' . e($hint) . '</p>' : '')
        . '</div>';
};
$terms = static function (string $id, string $label, int $chosen = 30): string {
    $out = '<div class="lf"><label for="' . e($id) . '">' . e($label) . '</label><div class="select"><select id="' . e($id) . '" data-in="' . e($id) . '">';
    foreach ([30, 25, 20, 15, 10] as $y) {
        $out .= '<option value="' . $y . '"' . ($y === $chosen ? ' selected' : '') . '>' . $y . ' years</option>';
    }
    return $out . '</select>' . icon('caret-down') . '</div></div>';
};
/* A labelled drop-down: $options is value => text. */
$choice = static function (string $id, string $label, array $options, string $chosen): string {
    $out = '<div class="lf"><label for="' . e($id) . '">' . e($label) . '</label><div class="select"><select id="' . e($id) . '" data-in="' . e($id) . '">';
    foreach ($options as $v => $text) {
        $out .= '<option value="' . e((string) $v) . '"' . ((string) $v === $chosen ? ' selected' : '') . '>' . e($text) . '</option>';
    }
    return $out . '</select>' . icon('caret-down') . '</div></div>';
};
/* The schedule starts with next month's payment by default. */
$startAt = new DateTimeImmutable('first day of next month');
$months = [];
foreach (range(1, 12) as $mn) {
    $months[$mn] = date('F', mktime(0, 0, 0, $mn, 1, 2000));
}
$row = static fn(string $key, string $label, string $class = ''): string =>
    '<div class="lout-row' . ($class !== '' ? ' ' . $class : '') . '"><dt>' . e($label) . '</dt><dd data-out="' . e($key) . '">&ndash;</dd></div>';
?>
<section class="lcalc" id="calculators" aria-labelledby="calc-title" data-lcalc>
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="calc-title">Loan calculators</h2>
    <p class="sec-lead">Quick estimates to plan with. The figures in the fields are examples; change them to your own.</p>
  </header>

  <div class="lcalc-tabs" role="tablist" aria-label="Choose a calculator" data-reveal>
    <?php $n = 0; foreach ($calcs as $key => [$name, $glyph]): ?>
    <button class="lcalc-tab" type="button" role="tab" id="tab-<?= e($key) ?>" aria-controls="calc-<?= e($key) ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>"<?= $n === 0 ? '' : ' tabindex="-1"' ?>><?= icon($glyph) ?><span><?= e($name) ?></span></button>
    <?php $n++; endforeach; ?>
  </div>
  <noscript><p class="lcalc-nojs">The calculators need JavaScript. With it switched off, the lending team can give you these figures: use the form further down this page.</p></noscript>

  <!-- Mortgage payment -->
  <div class="lcalc-panel" id="calc-mortgage" role="tabpanel" aria-labelledby="tab-mortgage" data-calc="mortgage" data-reveal>
    <div class="lcalc-in">
      <h3 class="lcalc-name"><?= e($calcs['mortgage'][0]) ?></h3>
      <p class="lcalc-about"><?= e($calcs['mortgage'][2]) ?></p>
      <div class="lf-grid">
        <?= $field('m-price', 'Home price', '500,000') ?>
        <?= $field('m-down', 'Down payment', '100,000', 'money', '20% of the price') ?>
        <?= $field('m-rate', 'Annual interest rate', '6', 'pct') ?>
        <?= $terms('m-term', 'Loan term') ?>
      </div>
      <details class="lcalc-more">
        <summary><?= icon('plus') ?><span>Add taxes, insurance and HOA</span></summary>
        <div class="lf-grid lf-grid--3">
          <?= $field('m-tax', 'Property tax per year', '0') ?>
          <?= $field('m-ins', 'Home insurance per year', '0') ?>
          <?= $field('m-hoa', 'HOA per month', '0') ?>
        </div>
      </details>
    </div>
    <div class="lcalc-out" role="group" aria-label="Mortgage payment estimate" aria-live="polite">
      <p class="lout-label">Estimated principal and interest</p>
      <p class="lout-big"><span data-out="m-pi">&ndash;</span><small>per month</small></p>
      <p class="lout-msg" data-msg hidden></p>
      <dl class="lout-list">
        <?= $row('m-total', 'With taxes, insurance and HOA', 'is-extra') ?>
        <?= $row('m-loan', 'Loan amount') ?>
        <?= $row('m-interest', 'Interest over the term') ?>
        <?= $row('m-paid', 'Total of the payments') ?>
      </dl>
      <div class="lout-bar" aria-hidden="true"><span data-bar="m-principal"></span></div>
      <p class="lout-key" aria-hidden="true"><span><i class="k1"></i>Principal</span><span><i class="k2"></i>Interest</span></p>
      <details class="lout-table">
        <summary><?= icon('plus') ?><span>Year by year</span></summary>
        <div class="lout-scroll" tabindex="0" role="region" aria-label="Year by year schedule">
          <table>
            <thead><tr><th scope="col">Year</th><th scope="col">Principal</th><th scope="col">Interest</th><th scope="col">Balance</th></tr></thead>
            <tbody data-rows="m-years"></tbody>
          </table>
        </div>
      </details>
      <p class="lout-note">Principal and interest only unless you add the other costs. Other charges may apply.</p>
    </div>
  </div>

  <!-- Payment and amortization -->
  <div class="lcalc-panel" id="calc-amort" role="tabpanel" aria-labelledby="tab-amort" data-calc="amort" data-reveal>
    <div class="lcalc-in">
      <h3 class="lcalc-name"><?= e($calcs['amort'][0]) ?></h3>
      <p class="lcalc-about"><?= e($calcs['amort'][2]) ?></p>
      <div class="lf-grid">
        <?= $field('a-loan', 'Loan amount', '400,000') ?>
        <?= $field('a-rate', 'Annual interest rate', '6', 'pct', 'The starting rate for an adjustable loan') ?>
        <?= $terms('a-term', 'Loan term') ?>
        <?= $choice('a-type', 'Rate type', ['0' => 'Fixed', '1' => 'Adjustable'], '0') ?>
      </div>
      <div class="lcalc-arm" data-arm hidden>
        <p class="lcalc-arm-note">How the rate can change. The schedule shows the highest it can go: the rate rises by the full step at every change, up to the lifetime limit.</p>
        <div class="lf-grid">
          <?= $field('a-first', 'First change after', '60', 'months', '60 months is a 5-year ARM') ?>
          <?= $field('a-every', 'Then changes every', '12', 'months') ?>
          <?= $field('a-cap', 'Most it can rise at each change', '2', 'pct') ?>
          <?= $field('a-life', 'Most it can rise over the loan', '5', 'pct', 'Above the starting rate') ?>
        </div>
      </div>
      <div class="lf-grid">
        <?= $choice('a-month', 'First payment month', $months, (string) (int) $startAt->format('n')) ?>
        <?= $field('a-year', 'First payment year', $startAt->format('Y'), 'plain') ?>
      </div>
    </div>
    <div class="lcalc-out" role="group" aria-label="Payment and amortization estimate" aria-live="polite">
      <p class="lout-label" data-out="a-label">Monthly principal and interest</p>
      <p class="lout-big"><span data-out="a-pay">&ndash;</span><small>per month</small></p>
      <p class="lout-msg" data-msg hidden></p>
      <dl class="lout-list">
        <?= $row('a-max', 'Highest payment', 'is-arm') ?>
        <?= $row('a-maxrate', 'Highest rate', 'is-arm') ?>
        <?= $row('a-loan-out', 'Loan amount') ?>
        <?= $row('a-interest', 'Interest over the term') ?>
        <?= $row('a-paid', 'Total of the payments') ?>
        <?= $row('a-end', 'Last payment') ?>
      </dl>
      <div class="lout-bar" aria-hidden="true"><span data-bar="a-principal"></span></div>
      <p class="lout-key" aria-hidden="true"><span><i class="k1"></i>Principal</span><span><i class="k2"></i>Interest</span></p>
      <details class="lout-table" data-sched="year">
        <summary><?= icon('plus') ?><span>Year by year</span></summary>
        <div class="lout-scroll" tabindex="0" role="region" aria-label="Year by year schedule">
          <table>
            <thead><tr><th scope="col">Year</th><th scope="col">Principal</th><th scope="col">Interest</th><th scope="col">Balance</th></tr></thead>
            <tbody data-rows="a-years"></tbody>
          </table>
        </div>
      </details>
      <details class="lout-table" data-sched="month">
        <summary><?= icon('plus') ?><span>Month by month</span></summary>
        <div class="lout-scroll" tabindex="0" role="region" aria-label="Month by month schedule">
          <table>
            <thead><tr><th scope="col">Payment</th><th scope="col">Rate</th><th scope="col">Amount</th><th scope="col">Principal</th><th scope="col">Interest</th><th scope="col">Balance</th></tr></thead>
            <tbody data-rows="a-months"></tbody>
          </table>
        </div>
      </details>
      <p class="lout-actions"><button class="btn btn-line" type="button" data-print><?= icon('files') ?><span>Print the schedule</span></button></p>
      <p class="lout-note">Principal and interest only; taxes, insurance and HOA are not included. For an adjustable loan the rate after each change depends on the index and margin in your loan terms; this shows the highest it can go under the limits above, not a forecast.</p>
      <p class="lout-printnote">American Direct Lender. An estimate for planning only, not a loan approval, a commitment to lend or a guaranteed rate.</p>
    </div>
  </div>

  <!-- Refinance break-even -->
  <div class="lcalc-panel" id="calc-refi" role="tabpanel" aria-labelledby="tab-refi" data-calc="refi" data-reveal>
    <div class="lcalc-in">
      <h3 class="lcalc-name"><?= e($calcs['refi'][0]) ?></h3>
      <p class="lcalc-about"><?= e($calcs['refi'][2]) ?></p>
      <div class="lf-grid">
        <?= $field('r-current', 'Current monthly payment', '2,661', 'money', 'Principal and interest only') ?>
        <?= $field('r-balance', 'Balance to refinance', '400,000') ?>
        <?= $field('r-rate', 'New interest rate', '6', 'pct') ?>
        <?= $terms('r-term', 'New loan term') ?>
        <?= $field('r-costs', 'Closing costs', '6,000') ?>
      </div>
    </div>
    <div class="lcalc-out" role="group" aria-label="Refinance break-even estimate" aria-live="polite">
      <p class="lout-label">Break-even point</p>
      <p class="lout-big"><span data-out="r-months">&ndash;</span><small data-out="r-years"></small></p>
      <p class="lout-msg" data-msg hidden></p>
      <dl class="lout-list">
        <?= $row('r-new', 'New monthly payment') ?>
        <?= $row('r-saving', 'Monthly saving') ?>
        <?= $row('r-costs-out', 'Closing costs to recover') ?>
      </dl>
      <p class="lout-note">Break-even is the closing costs divided by the monthly saving. A longer term can lower the payment and still cost more interest in total.</p>
    </div>
  </div>

  <!-- Rent vs own -->
  <div class="lcalc-panel" id="calc-rent" role="tabpanel" aria-labelledby="tab-rent" data-calc="rent" data-reveal>
    <div class="lcalc-in">
      <h3 class="lcalc-name"><?= e($calcs['rent'][0]) ?></h3>
      <p class="lcalc-about"><?= e($calcs['rent'][2]) ?></p>
      <div class="lf-grid">
        <?= $field('v-rent', 'Monthly rent', '3,000') ?>
        <?= $field('v-rentup', 'Rent increase per year', '3', 'pct') ?>
        <?= $field('v-price', 'Home price', '500,000') ?>
        <?= $field('v-down', 'Down payment', '100,000') ?>
        <?= $field('v-rate', 'Annual interest rate', '6', 'pct') ?>
        <?= $terms('v-term', 'Loan term') ?>
        <?= $field('v-stay', 'Years you plan to stay', '7', 'years') ?>
        <?= $field('v-grow', 'Home value change per year', '3', 'pct') ?>
      </div>
      <details class="lcalc-more">
        <summary><?= icon('plus') ?><span>Costs of owning (assumptions you can change)</span></summary>
        <div class="lf-grid lf-grid--3">
          <?= $field('v-tax', 'Property tax per year', '1.2', 'pct', 'Of the home price') ?>
          <?= $field('v-ins', 'Home insurance per year', '1,500') ?>
          <?= $field('v-upkeep', 'Upkeep per year', '1', 'pct', 'Of the home price') ?>
          <?= $field('v-buy', 'Buying costs', '3', 'pct', 'Of the home price') ?>
          <?= $field('v-sell', 'Selling costs', '6', 'pct', 'Of the sale price') ?>
        </div>
      </details>
    </div>
    <div class="lcalc-out" role="group" aria-label="Rent versus own estimate" aria-live="polite">
      <p class="lout-label" data-out="v-label">Over the years you stay</p>
      <p class="lout-big lout-big--text"><span data-out="v-verdict">&ndash;</span></p>
      <p class="lout-msg" data-msg hidden></p>
      <dl class="lout-list">
        <?= $row('v-renting', 'Total cost of renting') ?>
        <?= $row('v-owning', 'Net cost of owning') ?>
        <?= $row('v-even', 'Owning costs less from') ?>
      </dl>
      <p class="lout-note">Net cost of owning is everything paid (down payment, buying costs, payments, tax, insurance, upkeep) less what is left after selling and repaying the loan. Tax, insurance and upkeep stay at their first-year amounts. Tax effects and any return on the down payment are not included.</p>
    </div>
  </div>

  <!-- Early payoff -->
  <div class="lcalc-panel" id="calc-payoff" role="tabpanel" aria-labelledby="tab-payoff" data-calc="payoff" data-reveal>
    <div class="lcalc-in">
      <h3 class="lcalc-name"><?= e($calcs['payoff'][0]) ?></h3>
      <p class="lcalc-about"><?= e($calcs['payoff'][2]) ?></p>
      <div class="lf-grid">
        <?= $field('p-balance', 'Loan balance', '400,000') ?>
        <?= $field('p-rate', 'Annual interest rate', '6', 'pct') ?>
        <?= $field('p-years', 'Years remaining', '30', 'years') ?>
        <?= $field('p-extra', 'Extra payment per month', '200') ?>
      </div>
    </div>
    <div class="lcalc-out" role="group" aria-label="Early payoff estimate" aria-live="polite">
      <p class="lout-label">Paid off sooner by</p>
      <p class="lout-big lout-big--text"><span data-out="p-sooner">&ndash;</span></p>
      <p class="lout-msg" data-msg hidden></p>
      <dl class="lout-list">
        <?= $row('p-saved', 'Interest saved') ?>
        <?= $row('p-time', 'New payoff time') ?>
        <?= $row('p-pay', 'Monthly payment with the extra') ?>
      </dl>
      <p class="lout-note">Assumes a fixed rate and that the extra amount goes to principal every month. Check your loan for prepayment terms.</p>
    </div>
  </div>

  <p class="lcalc-legal" data-reveal><?= icon('warning-circle') ?><span>These calculators give estimates for planning only. A result is not a loan approval, a qualification, a commitment to lend or a guaranteed rate, and the example figures are not an offer. Ask the lending team for figures on your own loan.</span></p>
</section>
