<section class="contact" id="contact" aria-labelledby="contact-title">
  <div class="contact-grid">
    <div class="contact-intro">
      <h2 class="h-display" id="contact-title" data-reveal>Start a project</h2>
      <p class="contact-lead" data-reveal>Tell us about the property, the loan or the build. Your inquiry goes to the company that handles that stage.</p>
      <figure class="contact-portrait" data-reveal>
        <img src="<?= e(asset('images/founder/aria-desk.webp')) ?>" alt="Aria Seif at his desk" width="900" height="1352" loading="lazy">
      </figure>
      <ul class="contact-meta" data-reveal>
        <li><?= icon('map-pin') ?><span>Southern California</span></li>
        <?php if ($CONFIG['public_phone'] !== ''): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $CONFIG['public_phone'])) ?>"><?= e($CONFIG['public_phone']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_email'] !== ''): ?><li><?= icon('envelope-simple') ?><a href="mailto:<?= e($CONFIG['public_email']) ?>"><?= e($CONFIG['public_email']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_phone'] === '' && $CONFIG['public_email'] === ''): ?><li class="pending"><?= icon('phone') ?><span>Phone and email to be confirmed</span></li><?php endif; ?>
      </ul>
    </div>

    <form class="form" method="post" action="contact.php" novalidate data-form>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <p class="form-note">Name, email and what you are planning are required. Everything else helps us prepare.</p>
      <div class="hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <div class="form-row two">
        <div class="f"><label for="f-name">Full name</label><input id="f-name" name="name" type="text" autocomplete="name" autocapitalize="words" enterkeyhint="next" required maxlength="120" aria-describedby="e-name"><p class="f-err" id="e-name" hidden>Enter your name so we know who to reply to.</p></div>
        <div class="f"><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" autocapitalize="none" autocorrect="off" spellcheck="false" enterkeyhint="next" required maxlength="160" aria-describedby="e-email"><p class="f-err" id="e-email" hidden>Enter an email address like name@example.com.</p></div>
      </div>
      <div class="form-row two">
        <div class="f"><label for="f-phone">Phone</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" enterkeyhint="next" maxlength="40"></div>
        <div class="f"><label for="f-planning">What are you planning?</label>
          <div class="select"><select id="f-planning" name="planning" required aria-describedby="e-planning">
            <option value="">Choose a service</option>
            <?php $plan = (string) ($_GET['plan'] ?? ''); /* set by the Start a project links on the other company pages */ ?>
            <?php foreach ($D['planning_options'] as $k => $o): ?><option value="<?= e($k) ?>"<?= $plan === $k ? ' selected' : '' ?>><?= e($o['label']) ?></option><?php endforeach; ?>
          </select><?= icon('caret-down') ?></div>
          <p class="f-err" id="e-planning" hidden>Choose what you are planning so the right company replies.</p>
          <p class="f-hint" data-route-hint aria-live="polite"></p>
        </div>
      </div>
      <div class="form-row three">
        <div class="f"><label for="f-city">Property city</label><input id="f-city" name="city" type="text" maxlength="80" list="city-list" autocomplete="address-level2" autocapitalize="words" enterkeyhint="next">
          <datalist id="city-list"><?php foreach ($D['cities'] as $city): ?><option value="<?= e($city) ?>"><?php endforeach; ?></datalist></div>
        <div class="f"><label for="f-start">Target start</label><input id="f-start" name="start" type="text" maxlength="40" placeholder="e.g. March 2027" enterkeyhint="next"></div>
        <div class="f"><label for="f-budget">Budget</label>
          <div class="select"><select id="f-budget" name="budget"><option value="">Choose</option>
            <?php foreach ($D['budget_options'] as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
          </select><?= icon('caret-down') ?></div></div>
      </div>
      <div class="f f-materials" data-form-materials hidden>
        <p class="f-label">Materials in your request</p>
        <ul class="chips" data-chips></ul>
      </div>
      <input type="hidden" name="materials" value="" data-materials-input>
      <div class="f"><label for="f-message">Project details</label><textarea id="f-message" name="message" rows="5" maxlength="3000" placeholder="Address or neighborhood, scope, timing, anything we should know."></textarea></div>
      <p class="form-consent">By submitting, you consent to be contacted by our team for follow-up and related communications.</p>
      <div class="form-foot">
        <button class="btn btn-primary" type="submit" data-submit><span class="btn-label">Send request</span><?= icon('circle-notch', 'i-spin') ?></button>
        <p class="form-status" role="status" aria-live="polite" data-status><?php if ($sent): ?>Thank you. Your request has been received.<?php elseif ($err !== ''): ?>Something went wrong sending your request. Please check the fields and try again.<?php endif; ?></p>
      </div>
    </form>
  </div>
</section>
