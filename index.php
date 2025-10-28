<?php

require_once "methods.php";

enum Scale: string
{
    case C = 'C';
    case F = 'F';
    case K = 'K';
}

function convertTemp(float $value, Scale $from, Scale $to): ?float
{

    switch ($from->value . $to->value) {
        case 'CF':
            return celsiusToFahrenheit($value);
        case 'FC':
            return fahrenheitToCelsius($value);
        case 'CK':
            return celsiusToKelvin($value);
        case 'KC':
            return kelvinToCelsius($value);
        case 'FK':
            return fahrenheitToKelvin($value);
        case 'KF':
            return kelvinToFahrenheit($value);
        default:
            return null;
    }
}

do {
    echo "Enter the temperature: ";
    $rawData = trim(readline());

    if (!is_numeric($rawData)) {
        echo "Please, enter a numeric value.\n";
    }
} while (!is_numeric($rawData));

$degrees = floatval($rawData);

do {
    echo "What unit do you want to convert from? (C, K, F). Enter the appropriate letter: ";
    $fromInput = strtoupper(trim(readline()));

    try {
        $from = Scale::from($fromInput);
        $valid = true;
    } catch (ValueError $e) {
        echo "That is not a valid unit in the scale. Try C for Celsius, F for Fahrenheit, or K for Kelvin.\n";
        $valid = false;
    }
} while (!$valid);


$results = [];

foreach (Scale::cases() as $to) {
    if ($to === $from) {
        $results[$to->value] = $degrees;
    } else {
        $results[$to->value] = convertTemp($degrees, $from, $to);
    }
}

checkAbsoluteZero($results['K']);

echo "\n converted temperatures:\n";
foreach ($results as $scale => $value) {
    echo " - $scale: " . round($value, 2) . "°\n";
}
