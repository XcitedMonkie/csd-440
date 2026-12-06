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
?>

    <table>
        <tr>
            <th>Game ID</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Release Year</th>
            <th>Developer</th>
            <th>Rating</th>
        </tr>

        <?php
        // while there are still rows show that rows information in the table
        while ($row = $result->fetch_assoc())
        {
        ?>

            <tr>
                <td><?= htmlspecialchars((string)$row['gameID']) ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['genre']) ?></td>
                <td><?= htmlspecialchars((string)$row['releaseYear']) ?></td>
                <td><?= htmlspecialchars($row['developer']) ?></td>
                <td><?= htmlspecialchars((string)$row['rating']) ?></td>
            </tr>

        <?php
        }
        ?>

    </table>

    <?php
    }
    else
    {
        // if no records were in the database or the query failed let the user know
    ?>

        <p>No records found or query failed.</p>

    <?php
    }

    // close the connection
    $conn->close();
    ?>


    <!-- Create the buttons to go back to the main page or continue to drop the table -->
    <a href="DanielIndex.html" class="back-button">
            Back
    </a>

    <a href="DanielForm.php" class="back-button">
            Add a new game
    </a>

    <a href="DanielQuery.php" class="back-button">
            Search for a specific game
    </a>

    <a href="DanielDropTable.php" class="back-button">
            Drop Table
    </a>

</body>
</html>