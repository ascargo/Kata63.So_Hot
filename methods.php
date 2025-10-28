<?php

function celsiusToFahrenheit($c)
{
    return ($c * 9 / 5) + 32;
}
function fahrenheitToCelsius($f)
{
    return ($f - 32) * 5 / 9;
}

function celsiusToKelvin($c)
{
    return $c + 273.15;
}

function kelvinToCelsius($k)
{
    return $k - 273.15;
}

function fahrenheitToKelvin($f)
{
    return ($f - 32) * 5 / 9 + 273.15; //this is the same as fahrenheitToCelsius +273.15
}

function kelvinToFahrenheit($k)
{
    return ($k - 273.15) * 9 / 5 + 32; //like above but reverse.
}

function checkAbsoluteZero(float $kelvin): void
{
    if ($kelvin < 0) {
        echo "\n WTF, mate! The calculated temp is below absolute zero (0 kelvin degrees). This is not physically possible!\n";
    }
}
