
<?php

require_once __DIR__ . '/../model/Control.php';

use model\Control;

$control = new Control(
    1,
    10,
    '2026-12-18',
    'Material in good condition',
    false
);

echo "User ID: " . $control->getIdUser() . PHP_EOL;
echo "Material ID: " . $control->getIdMaterial() . PHP_EOL;
echo "Date: " . $control->getDate() . PHP_EOL;
echo "Report: " . $control->getReport() . PHP_EOL;

echo "Exceptional: "
    . ($control->getIsExceptional() ? 'Yes' : 'No')
    . PHP_EOL;

echo PHP_EOL . "Modification test:" . PHP_EOL;

$control->setReport('Wear detected');
$control->setIsExceptional(true);

echo "New report: " . $control->getReport() . PHP_EOL;

echo "Exceptional: "
    . ($control->getIsExceptional() ? 'Yes' : 'No')
    . PHP_EOL;

echo PHP_EOL . "JSON test:" . PHP_EOL;

echo json_encode($control, JSON_PRETTY_PRINT) . PHP_EOL;
