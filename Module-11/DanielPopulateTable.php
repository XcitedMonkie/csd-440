<?php
/*
    Daniel Fryer
    11/26/2026
    This file will insert data into the database for some of my favorite games and their critic scores
*/

// connect to the datbase
include 'DanielDatabase.php';

// create an array of games that will be populated
$games = 
[
    ["The Legend of Zelda: Tears of the Kindom", "Adventure", 2023, "Nintendo", 8.6],
    ["Red Dead Redemption 2", "Action", 2018, "Rockstar Games", 9.0],
    ["Fallout 4", "RPG", 2015, "Bethesda", 7.1],
    ["Minecraft", "Sandbox", 2011, "Mojang", 8.5],
    ["The Witcher 3", "RPG", 2015, "CD Projekt Red", 8.9],
    ["Grand Theft Auto V", "Action", 2013, "Rockstar Games", 8.1],
    ["Skyrim", "RPG", 2011, "Bethesda", 8.7],
    ["Call of Duty: Black Ops 2", "Shooter", 2012, "Activision", 6.4],
    ["Borderlands 2", "Shooter", 2012, "Gearbox", 8.1],
    ["Diablo IV", "RPG", 2023, "Blizzard", 2.7]
];

// tracking the succesful inserts
$successCount = 0;

// Loop through each game
foreach ($games as $game) 
{

    // set a variable to each element of the game
    $title = $game[0];
    $genre = $game[1];
    $releaseYear = $game[2];
    $developer = $game[3];
    $rating = $game[4];

    // Insert the game into the database
    $sql = "INSERT INTO DanielVideoGames
            (title, genre, releaseYear, developer, rating)
            VALUES
            ('$title', '$genre', $releaseYear, '$developer', $rating)";

    // check to make sure that the sql executed correctly and track in the successCount
    if ($conn->query($sql) === TRUE) 
    {
        $successCount++;
    }
}

// Display results
$message = "$successCount games inserted successfully.";

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fryer Games Database</title>
    <link rel="stylesheet" href="fryer.css">
</head>
<body>

    <h1>Populate Video Games Table</h1>

    <!-- display the message using the htmlspecialchars to help reduce the XSS -->
    <h2><p><?php echo htmlspecialchars($message); ?></p></h2>

    <!-- Create the buttons to go back or continue onto displaying the table -->
    <a href="DanielIndex.html" class="back-button">
            Back
    </a>

    <a href="DanielQueryTable.php" class="back-button">
            Query Table
    </a>

</body>
</html>