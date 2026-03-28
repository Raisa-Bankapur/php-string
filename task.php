<?php

// Original String
$string = " Hello World! Welcome to PHP string functions. ";

// 1. Get the length of the string
echo "1. String Length: " . strlen($string) . "<br><br>";

// 2. Find position of first occurrence of 'Hello'
echo "2. Position of 'Hello': " . strpos($string, "Hello") . "<br><br>";

// 3. Replace "World" with "Universe"
$replaced = str_replace("World", "Universe", $string);
echo "3. Replace Word: " . $replaced . "<br><br>";

// 4. Convert string to lowercase
echo "4. Lowercase: " . strtolower($string) . "<br><br>";

// 5. Convert string to uppercase
echo "5. Uppercase: " . strtoupper($string) . "<br><br>";

// 6. Capitalize first letter of each word
echo "6. Capitalize Each Word: " . ucwords($string) . "<br><br>";

// 7. Capitalize first letter of the string
echo "7. Capitalize First Letter: " . ucfirst(trim($string)) . "<br><br>";

// 8. Remove whitespace from beginning and end
echo "8. Trimmed String: '" . trim($string) . "'<br><br>";

?>

   