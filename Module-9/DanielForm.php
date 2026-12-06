
<?php
/*
    Daniel Fryer
    12/04/2026
    Module 9 - Add Video Game Form
*/

// Include the database connection
include 'DanielDatabase.php';

// Store any errors and success messages
$errors = [];
$success = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{

    // Get the information entered by the user and save it to a variable 
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $releaseYear = trim($_POST['releaseYear'] ?? '');
    $developer = trim($_POST['developer'] ?? '');
    $rating = trim($_POST['rating'] ?? '');

    // Check to make sure all fields have information
    if ($title === '') 
    {
        $errors[] = "Game title is required.";
    }

    if ($genre === '') 
    {
        $errors[] = "Genre is required.";
    }

    if ($developer === '') 
    {
        $errors[] = "Developer is required.";
    }

    // Check the release year is a number TODO: put in a check to see if its a 4 digit year
    if (!is_numeric($releaseYear)) 
    {
        $errors[] = "Please enter a valid release year.";
    }

    // Check the rating check to make sure the rating is a number and its between 0 and 10
    if (!is_numeric($rating) || $rating < 0 || $rating > 10) 
    {
        $errors[] = "Rating must be between 0 and 10.";
    }

    // If there are no errors add the game to the database
    if (empty($errors)) 
    {
        $sql = "INSERT INTO DanielVideoGames
                (title, genre, releaseYear, developer, rating)
                VALUES (?, ?, ?, ?, ?)";

        // Prepare the statement
        $stmt = $conn->prepare($sql);

        // Add the values to the statement
        $stmt->bind_param("ssisd",
            $title,
            $genre,
            $releaseYear,
            $developer,
            $rating
        );

        // Execute the statement and let the user know if there was an issue
        if ($stmt->execute()) 
        {
            $success = "Video game added successfully!";
        } 
        else 
        {
            $errors[] = "Error adding video game.";
        }

        // Close the statement
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Add a Game to the Fryer Game Database</title>
    <link rel="stylesheet" href="fryer.css">
</head>
<body>

    <h1>Add a New Video Game</h1>

    <div class="container">

        <!-- Show the message to the user if the form was sucessful or any errors that popped up -->
        <?php if ($success !== ''): ?>

            <p class="success">
                <?= htmlspecialchars($success) ?>
            </p>

        <?php endif; ?>

        <?php if (!empty($errors)): ?>

            <div class="error-list">
                <h3>Please correct the following:</h3>

                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php endif; ?>

        <!-- Create the form to get the data from the user -->
        <form action="DanielForm.php" method="POST">

            <label for="title">Game Title:</label>
            <input type="text" id="title"
                   name="title" required>

            <label for="genre">Genre:</label>
            <input type="text" id="genre"
                   name="genre" required>

            <label for="releaseYear">Release Year:</label>
            <input type="number" id="releaseYear"
                   name="releaseYear" required>

            <label for="developer">Developer:</label>
            <input type="text" id="developer"
                   name="developer" required>

            <!-- For the ratings I added the min/max along with the step  -->
            <label for="rating">Metacritic User Rating (0.0-10.0):</label>
            <input type="number" id="rating"
                   name="rating" min="0" max="10"
                   step="0.1" required>

            <button type="submit">Add Video Game</button>

        </form>

        <a href="DanielIndex.html" class="back-button">
            Back
        </a>

        <a href="DanielQueryTable.php" class="back-button">
            View all Records
        </a>

    </div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
