<?php
if ($_POST) {

    $celsius = $_POST['celsius'];
    $conversion = $_POST['conversion'];

    switch ($conversion) {

        case "fahrenheit":
            $result = ($celsius * 9/5) + 32;
            echo "Fahrenheit: $result";
            break;

        case "kelvin":
            $result = $celsius + 273.15;
            echo "Kelvin: $result";
            break;

        default:
            echo "Invalid selection";
    }
}
?>