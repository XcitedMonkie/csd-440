
<?php
/*
    Daniel Fryer
    12/12/2026
    Module 10 - JSON Processing file
*/

// Store errors and JSON output
$errors = [];
$jsonData = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    // Get the information entered by the user on the Video Game Form
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $releaseYear = trim($_POST['releaseYear'] ?? '');
    $developer = trim($_POST['developer'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $system = trim($_POST['system'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    $multiplayer = trim($_POST['multiplayer'] ?? '');

    // Validate the information coming in
    if ($title === '') 
    {
        $errors[] = "Game title is required.";
    }

    if ($genre === '') 
    {
        $errors[] = "Genre is required.";
    }

    if ($releaseYear === '') 
    {
        $errors[] = "Release year must be between 1950 and 2100.";
    }

    if ($developer === '') 
    {
        $errors[] = "Developer is required.";
    }

    if ($publisher === '') 
    {
        $errors[] = "Publisher is required.";
    }

    if ($system === '')
    {
        $errors[] = "Please select a valid gaming system.";
    }

    if ($rating === '') 
    {
        $errors[] = "Rating must be between 0 and 10.";
    }

    if ($multiplayer === '') 
    {
        $errors[] = "Please select a multiplayer option.";
    }

    // Check the errors to see if we are good to continue
    if (empty($errors)) 
    {
        // Get an array that has the information to make it easier to make the JSON
        $gameData = [
            "title" => $title,
            "genre" => $genre,
            "releaseYear" => (int)$releaseYear,
            "developer" => $developer,
            "publisher" => $publisher,
            "system" => $system,
            "rating" => (float)$rating,
            "multiplayer" => ($multiplayer === 'Yes')
        ];

        // Take that array and change it to JSON
        $jsonData = json_encode($gameData, JSON_PRETTY_PRINT);

        // Make sure the JSON was create
        if ($jsonData === false) 
        {
            $errors[] = "There was a problem creating the JSON.";
        }
    }
} 
else 
{
    $errors[] = "Invalid request. Please submit the form.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daniel JSON Results</title>
    <link rel="stylesheet" href="fryer.css">
</head>

<body>

    <h1>Fryer Video Game JSON Results</h1>

    <div class="container">

        <!-- Check to see there are any errors -->
        <?php if (!empty($errors)): ?>

            <h2>Errors Found</h2>

            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li>
                        <?php echo htmlspecialchars($error); ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        <?php else: ?>

            <h2>JSON Output</h2>
            <p>Your information was converted into JSON.</p>

            <pre class="json-output"><?php
                echo htmlspecialchars($jsonData);
            ?></pre>

        <?php endif; ?>

        <a href="DanielJSON.html" class="back-button">
            Return to Form
        </a>

    </div>

</body>
</html>
