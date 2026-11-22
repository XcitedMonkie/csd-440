
<?php
/*
    Daniel Fryer
    11/22/2026
    Functions page
*/

// Validate first and last names
function validateName($name, $fieldName) {
    if (trim($name) === '') {
        return "$fieldName is required.";
    }

    return "";
}

// Validate email address
function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "A valid email address is required.";
    }

    return "";
}

// Validate age
function validateAge($age) {
    if (filter_var($age, FILTER_VALIDATE_INT,
        ["options" => [
            "min_range" => 18,
            "max_range" => 100
        ]]) === false) {

        return "Age must be between 18 and 100.";
    }

    return "";
}

// Validate date of birth
function validateBirthDate($birthDate) {
    $date = DateTimeImmutable::createFromFormat(
        '!Y-m-d', $birthDate
    );

    if (!$date ||
        $date->format('Y-m-d') !== $birthDate ||
        $date > new DateTimeImmutable('today')) {

        return "A valid birth date is required.";
    }

    return "";
}

// Validate favorite color
function validateColor($color) {
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
        return "A valid favorite color is required.";
    }

    return "";
}

// Validate terms checkbox
function validateTerms($terms) {
    if ($terms !== 'yes') {
        return "You must agree to the terms.";
    }

    return "";
}

// To help prevent server side scripting by converting the special HTML charcaters before displaying them
function safeOutput($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
