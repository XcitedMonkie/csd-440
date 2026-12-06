<?php
/*
    Daniel Fryer
    11/25/2026
    This file will create the table
*/

// connect to the database
include 'DanielDatabase.php';

// SQL to create the table
$sql = "CREATE TABLE IF NOT EXISTS DanielVideoGames (
    gameID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    genre VARCHAR(50) NOT NULL,
    releaseYear INT,
    developer VARCHAR(100),
    rating DECIMAL(3,1)
)";

// Let the user know if the table was create or if there was an error in the connection
if ($conn->query($sql) === TRUE) {
    $message = "Table DanielVideoGames created successfully.";
} else {
    $message = "Error creating table: " . $conn->error;
}

// close the connection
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

    <h1>Create Video Games Table</h1>

    <!-- display the message using the htmlspecialchars to help reduce the XSS -->
    <h2><p><?php echo htmlspecialchars($message); ?></p></h2>

    <!-- create buttons to return back to the main screen or move onto populating the table -->
    <a href="DanielIndex.html" class="back-button">
            Back
    </a>

    <a href="DanielPopulateTable.php" class="back-button">
        Populate Table
    </a>

</body>
</html>