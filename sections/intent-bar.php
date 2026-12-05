  <div class="intent" role="group" aria-label="Start a project" data-intent>
    <button class="field field-wide is-raised" type="button" data-field="planning" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-planning">
      <?= icon('compass', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>Your project</span><span class="field-sub" data-sub>Choose a service</span></span>
    </button>
    <button class="field" type="button" data-field="city" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-city">
      <?= icon('map-pin', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>City</span><span class="field-sub" data-sub>Add a city</span></span>
    </button>
    <button class="field" type="button" data-field="start" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-start">
      <?= icon('calendar-blank', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>Start</span><span class="field-sub" data-sub>Add a month</span></span>
    </button>
    <button class="field" type="button" data-field="budget" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-budget">
      <?= icon('wallet', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>Budget</span><span class="field-sub" data-sub>Add a range</span></span>
    </button>
    <button class="send" type="button" data-send aria-label="Start a project"><?= icon('paper-plane-tilt') ?><span class="send-text">Start a project</span></button>

    <div class="pop pop-planning" id="pop-planning" role="dialog" aria-label="Choose a service" hidden data-pop="planning">
      <ul class="opt-list">
        <?php foreach ($D['planning_options'] as $k => $o): ?>
        <li><button type="button" class="opt" data-value="<?= e($k) ?>" aria-pressed="false"><span class="opt-label"><?= e($o['label']) ?></span><span class="opt-sub"><?= e($o['company']) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="pop pop-city" id="pop-city" role="dialog" aria-label="Property city" hidden data-pop="city">
      <label class="pop-input"><?= icon('map-pin') ?><span class="sr-only">City</span><input type="text" placeholder="Type a city" autocomplete="address-level2" autocapitalize="words" enterkeyhint="done" data-city-input></label>
      <ul class="opt-list opt-cities" data-city-list>
        <?php foreach (array_slice($D['cities'], 0, 12) as $city): ?>
        <li><button type="button" class="opt opt-city" data-value="<?= e($city) ?>" aria-pressed="false"><span class="opt-label"><?= e($city) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="pop pop-start" id="pop-start" role="dialog" aria-label="Target start month" hidden data-pop="start">
      <div class="cal-head">
        <button type="button" class="cal-nav" data-cal-prev aria-label="Earlier months"><?= icon('caret-left') ?></button>
        <p class="cal-year" data-cal-year aria-live="polite"></p>
        <button type="button" class="cal-nav" data-cal-next aria-label="Later months"><?= icon('caret-right') ?></button>
      </div>
      <div class="cal-grid" data-cal-grid></div>
      <button type="button" class="cal-flex" data-cal-flex>I'm flexible</button>
    </div>
    <div class="pop pop-budget" id="pop-budget" role="dialog" aria-label="Estimated budget" hidden data-pop="budget">
      <ul class="opt-list">
        <?php foreach ($D['budget_options'] as $k => $label): ?>
        <li><button type="button" class="opt" data-value="<?= e($k) ?>" aria-pressed="false"><span class="opt-label"><?= e($label) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
