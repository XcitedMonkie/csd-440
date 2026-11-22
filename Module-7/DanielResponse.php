
<?php
/*
    Daniel Fryer
    11/22/2026
    Assignment 7
*/

// Add the external function PHP
require_once 'DanielFunctions.php';

// Store any errors in this array
$errors = [];

// checking to make sure the form was submitted using a POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errors[] = "Invalid form submission.";
}

// Get the form data from the DanielHtml
$firstName = trim($_POST['firstName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$email = trim($_POST['email'] ?? '');
$age = $_POST['age'] ?? '';
$birthDate = $_POST['birthDate'] ?? '';
$favoriteColor = $_POST['favoriteColor'] ?? '';
$terms = $_POST['terms'] ?? '';

// Send each of the validations and store the validation results in the array
$validations = [
    validateName($firstName, "First name"),
    validateName($lastName, "Last name"),
    validateEmail($email),
    validateAge($age),
    validateBirthDate($birthDate),
    validateColor($favoriteColor),
    validateTerms($terms)
];

// Add any validation errors to the error array
foreach ($validations as $validation) {
    if ($validation !== '') {
        $errors[] = $validation;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Registration Results</title>
    <link rel="stylesheet" href="fryer.css">
</head>
<body>

<div class="container">

<?php if (empty($errors)): ?>

    <h1>Registration Successful!</h1>
    <p>Thank you for registering.</p>

<!-- Put the form into a table so it looks better and easier to css -->
    <table>
        <tr>
            <th>Field</th>
            <th>Entered Information</th>
        </tr>
        <tr>
            <td>First Name</td>
            <td><?= safeOutput($firstName) ?></td>
        </tr>
        <tr>
            <td>Last Name</td>
            <td><?= safeOutput($lastName) ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?= safeOutput($email) ?></td>
        </tr>
        <tr>
            <td>Age</td>
            <td><?= safeOutput($age) ?></td>
        </tr>
        <tr>
            <td>Birth Date</td>
            <td><?= safeOutput($birthDate) ?></td>
        </tr>
        <tr>
            <td>Favorite Color</td>
            <td>
                <?= safeOutput($favoriteColor) ?>
                <span class="color-preview"
                      style="background-color: <?= safeOutput($favoriteColor) ?>;">
                </span>
            </td>
        </tr>
        <tr>
            <td>Terms Accepted</td>
            <td>Yes</td>
        </tr>
    </table>

<?php else: ?>

    <h1>Registration Error</h1>
    <p>Please correct the following problems:</p>

    <ul class="error-list">
        <?php foreach ($errors as $error): ?>
            <li><?= safeOutput($error) ?></li>
        <?php endforeach; ?>
    </ul>

<?php endif; ?>

    <a href="DanielHtml.html" class="back-button">
        Return to Form
    </a>

</div>

</body>
</html>
