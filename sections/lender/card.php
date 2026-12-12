<?php
/*
 * The American Direct Lender card, drawn in CSS (no image). It stands in the hero and turns again further down
 * the page. It is a brand card, not a payment card: it must not gain a chip, a number or a network mark.
 * The front carries the name and the monogram; the back lists the loan programs.
 */
function lender_card(array $company, array $lender, string $groupName): string
{
    $name = explode(' ', $company['name'], 2);
    $mono = implode('', array_map(fn($w) => $w[0], explode(' ', $company['name'])));
    $out = '<div class="lcard">'
        . '<span class="lcard-edge"></span><span class="lcard-edge"></span><span class="lcard-edge"></span>'
        . '<div class="lcard-face lcard-front"><span class="lcard-sheen"></span>'
        . '<p class="lcard-word">' . e($name[0]) . '<br>' . e($name[1] ?? '') . '</p>'
        . '<p class="lcard-mark"><span>' . e($mono) . '</span></p>'
        . '<p class="lcard-tag"><b>' . e($company['verb']) . '</b><small>' . e($groupName) . '</small></p>'
        . '<p class="lcard-place">Southern California</p>'
        . '</div>'
        . '<div class="lcard-face lcard-back"><span class="lcard-sheen"></span><ul class="lcard-list">';
    foreach (array_slice($lender['programs'], 0, 5) as $i => $p) {
        $out .= '<li><small>' . sprintf('%02d', $i + 1) . '</small><b>' . e($p[0]) . '</b></li>';
    }
    return $out . '</ul><p class="lcard-foot"><span>' . e($company['name']) . '</span><span>' . e($company['licence']) . '</span></p></div></div>';
}
