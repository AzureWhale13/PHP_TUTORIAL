<?php
$password = $_POST['password'];

if (
    strlen($password) >= 8 &&
    preg_match("/[A-Z]/", $password) &&
    preg_match("/[0-9]/", $password) &&
    preg_match("/[\W]/", $password)
) {
    echo "Valid Password!";
} else {
    echo "Invalid Password!";
}
?>