<?php
/*
    Daniel Fryer
    11/28/2026
    This file will drop the table
*/

// Connect to the database
include 'DanielDatabase.php';

// SQL to drop the table if it is found
$sql = "DROP TABLE IF EXISTS DanielVideoGames";

// if the SQL query executed let the user know or display the error message
if ($conn->query($sql) === TRUE) 
{
    $message = "Table DanielVideoGames dropped successfully.";
} 
else 
{
    $message = "Error dropping table: " . $conn->error;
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

    <h1>Drop Video Games Table</h1>

    <!-- display the message using the htmlspecialchars to help reduce the XSS -->
    <h2><p><?php echo htmlspecialchars($message); ?></p></h2>

    <!-- This is the last page only have a button to go back to the main page -->
    <a href="DanielIndex.html" class="back-button">
            Back
    </a>

</body>
</html>