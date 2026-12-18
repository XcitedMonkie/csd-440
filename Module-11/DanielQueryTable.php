<?php
/*
    Daniel Fryer
    11/28/2026
    This file will query and display the table
*/

// connect to the database
include 'DanielDatabase.php';

// Get the select statment making sure they come back by gameId
$sql = "SELECT * FROM DanielVideoGames ORDER BY gameID";

// Save the results of the query into the variable
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <head>
        <meta charset="UTF-8">
        <title>Fryer Games Database</title>
        <link rel="stylesheet" href="fryer.css">
    </head>
</head>

<body>

    <h1>Fryer Video Games Database</h1>
    <h6>(Rating from metacrtitic user score)</h6>

    <!-- Display the results in a table view to the end user to make the data look nice -->
    <?php
    
    // Check to make sure that the query ran and that there are rows to display
    if ($result && $result->num_rows > 0) 
    {

        echo "<table>";
        echo "<tr>";
        echo "<th>Game ID</th>";
        echo "<th>Title</th>";
        echo "<th>Genre</th>";
        echo "<th>Release Year</th>";
        echo "<th>Developer</th>";
        echo "<th>Rating</th>";
        echo "</tr>";

        // while there are still rows show that rows information in the table
        while ($row = $result->fetch_assoc()) 
        {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($row['gameID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td>" . htmlspecialchars($row['genre']) . "</td>";
            echo "<td>" . htmlspecialchars($row['releaseYear']) . "</td>";
            echo "<td>" . htmlspecialchars($row['developer']) . "</td>";
            echo "<td>" . htmlspecialchars($row['rating']) . "</td>";

            echo "</tr>";
        }

        // end the table
        echo "</table>";

    } 
    else 
    {
        // if no records were in the database or the query failed let the user know
        echo "<p>No records found or query failed.</p>";
    }

    // close the connection
    $conn->close();
    ?>

    <!-- Create the buttons to go back to the main page or continue to drop the table -->
    <a href="DanielIndex.html" class="back-button">
            Back
    </a>

    <form action="DanielPDF.php" method="get" target="_blank">
        <button type="submit" class="back-button">Generate PDF Report</button>
    </form>

    <a href="DanielDropTable.php" class="back-button">
            Drop Table
    </a>

</body>
</html>