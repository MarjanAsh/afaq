<?php
/*
 * Image band: up to three pictures per company (assets/images/companies/<key>/g1..g3).
 * They are generated, illustrative images, and the note under them says so. The band is left out
 * until at least one picture exists.
 */
$shots = [];
foreach ($company['gallery'] ?? [] as $i => $alt) {
    $html = pic($imgDir . 'g' . ($i + 1), $alt, $i === 0 ? '(max-width: 1000px) 92vw, 56vw' : '(max-width: 1000px) 92vw, 36vw', 'co-shot-img');
    if ($html !== '') {
        $shots[] = $html;
    }
}
if (!$shots) {
    return;
}
?>
<section class="co-gallery co-gallery--<?= count($shots) ?>" aria-label="<?= e($company['name']) ?> in pictures">
  <?php foreach ($shots as $i => $html): ?>
  <figure class="co-shot co-shot--<?= $i + 1 ?>" data-reveal style="--col: <?= $i ?>"><?= $html ?></figure>
  <?php endforeach; ?>
  <p class="co-gallery-note" data-reveal>Pictures on this page are illustrative and computer-generated. They do not show actual projects.</p>
</section>
