<?php
// Fails the build when any contrast pair from the design system matrix drops below WCAG AA (4.5:1).
require __DIR__ . '/../templates/partials/tokens.php';

$t = ds_tokens();
$pairs = [];
foreach (DS_TEXT as $fg) foreach (DS_BG as $bg) $pairs["$fg on $bg"] = [$fg, $bg];
foreach (DS_PAIRS as $id => [$fg, $bg]) $pairs["$id ($fg on $bg)"] = [$fg, $bg];

$missing = [];
$failed = [];
foreach ($pairs as $label => [$fg, $bg]) {
  if (!isset($t[$fg], $t[$bg])) { $missing[] = $label; continue; }
  $r = ds_ratio($t[$fg]['hex'], $t[$bg]['hex']);
  if ($r < 4.5) $failed[] = sprintf('%s: %.2f:1', $label, $r);
}

foreach ($missing as $m) fwrite(STDERR, "contrast: token not found for $m\n");
foreach ($failed as $f) fwrite(STDERR, "contrast: below AA 4.5:1, $f\n");

if ($missing || $failed) exit(1);
echo 'contrast: ' . count($pairs) . " pairs pass WCAG AA\n";
