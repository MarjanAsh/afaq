<?php
/*
 * Questions and the inquiry form (client brief, Dec 2026). The form asks for a name, an email address, an
 * optional phone number and a message, and nothing financial; it goes to contact.php as a "Finance a property"
 * inquiry, the same place the group's Start a project form sends them.
 */
?>
<section class="lfaq" id="faq" aria-labelledby="faq-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="faq-title">Questions</h2>
  </header>
  <div class="lfaq-list">
    <?php foreach ($lender['faq'] as $i => [$q, $a]): ?>
    <details class="lfaq-item" data-reveal style="--col: <?= (int) $i ?>"<?= $i === 0 ? ' open' : '' ?>>
      <summary><span class="lfaq-num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span><span class="lfaq-q"><?= e($q) ?></span><span class="lfaq-mark" aria-hidden="true"><?= icon('plus') ?></span></summary>
      <p><?= e($a) ?></p>
    </details>
    <?php endforeach; ?>
  </div>
</section>

<section class="contact lcontact" id="contact" aria-labelledby="contact-title">
  <div class="contact-grid">
    <div class="contact-intro">
      <h2 class="h-display" id="contact-title" data-reveal>Talk to the lending team</h2>
      <p class="contact-lead" data-reveal>Ask about a program or about your situation. Your message goes to <?= e($company['name']) ?>.</p>
      <ul class="contact-meta" data-reveal>
        <li><?= icon('map-pin') ?><span>Southern California</span></li>
        <?php if ($CONFIG['public_phone'] !== ''): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $CONFIG['public_phone'])) ?>"><?= e($CONFIG['public_phone']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_email'] !== ''): ?><li><?= icon('envelope-simple') ?><a href="mailto:<?= e($CONFIG['public_email']) ?>"><?= e($CONFIG['public_email']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_phone'] === '' && $CONFIG['public_email'] === ''): ?><li class="pending"><?= icon('phone') ?><span>Phone and email to be confirmed</span></li><?php endif; ?>
      </ul>
      <p class="lcontact-apply" data-reveal>Ready to apply? <a href="#apply">Start your loan application</a>.</p>
    </div>

    <form class="form" method="post" action="contact.php" novalidate data-lender-form>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <input type="hidden" name="planning" value="<?= e($company['key']) ?>">
      <input type="hidden" name="from" value="<?= e($slug) ?>">
      <p class="form-note">Name and email are required. Please leave out account numbers, Social Security numbers and other sensitive financial details.</p>
      <div class="hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <div class="form-row two">
        <div class="f"><label for="f-name">Full name</label><input id="f-name" name="name" type="text" autocomplete="name" autocapitalize="words" enterkeyhint="next" required maxlength="120" aria-describedby="e-name"><p class="f-err" id="e-name" hidden>Enter your name so we know who to reply to.</p></div>
        <div class="f"><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" autocapitalize="none" autocorrect="off" spellcheck="false" enterkeyhint="next" required maxlength="160" aria-describedby="e-email"><p class="f-err" id="e-email" hidden>Enter an email address like name@example.com.</p></div>
      </div>
      <div class="f"><label for="f-phone">Phone <span class="f-opt">(optional)</span></label><input id="f-phone" name="phone" type="tel" autocomplete="tel" enterkeyhint="next" maxlength="40" aria-describedby="e-phone"><p class="f-err" id="e-phone" hidden>Enter a phone number using digits, spaces or + ( ) -.</p></div>
      <div class="f"><label for="f-message">Message</label><textarea id="f-message" name="message" rows="5" maxlength="3000" placeholder="The kind of loan you are looking for, timing, anything we should know."></textarea></div>
      <p class="form-consent">By submitting, you consent to be contacted by our team for follow-up and related communications.</p>
      <div class="form-foot">
        <button class="btn btn-primary" type="submit" data-submit><span class="btn-label">Send request</span><?= icon('circle-notch', 'i-spin') ?></button>
        <p class="form-status" role="status" aria-live="polite" data-status><?php if ($sent): ?>Thank you. Your request has been received.<?php elseif ($err !== ''): ?>Something went wrong sending your request. Please check the fields and try again.<?php endif; ?></p>
      </div>
    </form>
  </div>
</section>
