# Kata63.So_Hot
🧊 Kata 63 — So Hot!
📝 Description

This PHP CLI program converts a given temperature from one scale to all others among Celsius, Fahrenheit, and Kelvin.

It asks the user for:

A numeric temperature value

The scale of that value (C, F, or K)

Then it prints the equivalent temperature in all three scales.

The program also includes:

✅ Input validation (only numeric values accepted)

✅ Enum-based unit handling for type safety

✅ A loop that re-prompts for invalid scale input

✅ A Kelvin sanity check — warns if the calculated temperature drops below absolute zero (0 K), which is physically impossible

🧠 Concepts Practiced

PHP Enums (Scale)

Input validation with do...while and try/catch

Functions and modularization using methods.php

Data validation (numeric and logical)

CLI interaction with readline()

Separation of main logic (index.php) and helpers (methods.php)

🧱 File Structure
K63_SoHot/
├── index.php        # Main CLI program
└── methods.php      # Helper functions (conversion + validation)

⚙️ How to Run

Open a terminal in the K63_SoHot folder:

cd /Applications/XAMPP/xamppfiles/htdocs/CursoPHP/Katas/K63_SoHot


Run the program:

php index.php


Follow the prompts:

Enter the temperature: 25
What unit do you want to convert from? (C, F, K): C

🧪 Example Outputs
✅ Valid Input
Enter the temperature: 25
What unit do you want to convert from? (C, F, K): F

🌡️  Converted temperatures:
 - C: -3.89°
 - F: 25°
 - K: 269.26°

⚠️ Invalid / Unrealistic Input
Enter the temperature: -500
What unit do you want to convert from? (C, F, K): C

⚠️  Warning: The calculated temperature is below absolute zero (0 K).
   This is not physically possible — check your input.

🌡️  Converted temperatures:
 - C: -500°
 - F: -868°
 - K: -226.85°

🧩 Functions Overview
File	Function	Description
methods.php	celsiusToFahrenheit()	Converts °C → °F
〃	fahrenheitToCelsius()	Converts °F → °C
〃	celsiusToKelvin()	Converts °C → K
〃	kelvinToCelsius()	Converts K → °C
〃	fahrenheitToKelvin()	Converts °F → K
〃	kelvinToFahrenheit()	Converts K → °F
〃	checkAbsoluteZero()	Warns if Kelvin < 0 (impossible)
index.php	convertTemp()	Directs conversions between scales via switch logic
💡 Possible Extensions

Add conversions to/from Rankine or Réaumur

Add command-line arguments (e.g. php index.php 25 C)

Implement a unit test mode (php index.php test)

Create a web version using a simple HTML form

👤 Author

Developed as part of the Fullstack PHP Bootcamp - Katas series.
Exercise: Kata 63 — “So Hot!”
