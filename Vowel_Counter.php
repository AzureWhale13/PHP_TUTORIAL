<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $text = strtolower($_POST["paragraph"]);
    $vowels = 0;
    $consonants = 0;
    $spaces = 0;

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];

        if (in_array($char, ['a','e','i','o','u'])) {
            $vowels++;
        } elseif (ctype_alpha($char)) {
            $consonants++;
        } elseif ($char == " ") {
            $spaces++;
        }
    }

    echo "Vowels: $vowels <br>";
    echo "Consonants: $consonants <br>";
    echo "White spaces: $spaces";
}
?>