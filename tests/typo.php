<?php

declare(strict_types=1);

use Beam\Core\Typo;

if (PHP_SAPI !== "cli") {
    exit;
}

require_once dirname(__DIR__) . '/Core/Typo.php';

$space = "\u{00A0}";
$join = "\u{2060}";
$cases = [
    'Приём в клинике' => "Приём в{$space}клинике",
    'Для тех, кто с нами' => "Для{$space}тех, кто с{$space}нами",
    'Цена — 1 200 ₽' => "Цена{$space}— 1{$space}200{$space}₽",
    '10–20 кг' => "10–{$join}20{$space}кг",
    '<p title="в доме > 1">до 5 мг</p>' => "<p title=\"в доме > 1\">до{$space}5{$space}мг</p>",
    'на&nbsp;сайте' => 'на&nbsp;сайте',
    '<!-- в доме -->' => '<!-- в доме -->',
];
foreach (['script', 'style', 'textarea', 'select', 'code', 'pre', 'svg', 'template'] as $tag) {
    $html = "<$tag>в доме</$tag>";
    $cases[$html] = $html;
}

foreach ($cases as $input => $expected) {
    $result = Typo::nbsp($input);
    if ($result !== $expected || Typo::nbsp($result) !== $result) {
        throw new RuntimeException("Unexpected typography for $input");
    }
}
echo count($cases) . " checks passed\n";
