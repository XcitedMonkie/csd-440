
<?php
/*
    Daniel Fryer
    12/04/2026
    This page will be for the user to query a specific game
*/

// Include the database connection
include 'DanielDatabase.php';

// Store the search results and any errors
$result = null;
$error = "";
$searchTitle = "";

// Get all unique game titles from the database for the dropdown
$titleSQL = "SELECT DISTINCT title FROM DanielVideoGames ORDER BY title";
$titleResult = $conn->query($titleSQL);

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    // Get the title selected by the user
    $searchTitle = trim($_POST['searchTitle'] ?? '');

    // Make sure the user selected a title
    if ($searchTitle === '') 
    {
        $error = "Please select a game title to search.";
    } 
    else 
    {
        // SQL statement to search for the selected title
        $sql = "SELECT * FROM DanielVideoGames
                WHERE title = ?
                ORDER BY gameID";

        // Prepare the SQL statement
        $stmt = $conn->prepare($sql);

        // Bind the selected title to the SQL statement
        $stmt->bind_param("s", $searchTitle);

        // Execute the SQL statement
        $stmt->execute();

        // Get the results from the database
        $result = $stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Fryer games search</title>
    <link rel="stylesheet" href="fryer.css">
</head>
<body>

    <h1>Search the Fryer Games Table for a Video Game</h1>

    <div class="container">

        <h2>Search by Game Title</h2>

        <form action="DanielQuery.php" method="POST">

            <label for="searchTitle">Game Title:</label>

            <select id="searchTitle" name="searchTitle" required>

                <option value="">-- Select a Game --</option>

                <?php while ($game = $titleResult->fetch_assoc()): ?>

                    <option value="<?= htmlspecialchars($game['title'], ENT_QUOTES, 'UTF-8') ?>"
                        <?php if ($searchTitle === $game['title']) 
                              { ?>
                                  selected
                        <?php } ?>>

                        <?= htmlspecialchars($game['title'], ENT_QUOTES, 'UTF-8') ?>

                    </option>

                <?php endwhile; ?>

            </select>

            <button type="submit">Search</button>

        </form>

    </div>

    <?php if ($error !== ''): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endif; ?>

    <?php if ($result !== null): ?>

        <?php if ($result->num_rows > 0): ?>

            <h2>Search Results</h2>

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
                // Display each matching game in the table just incase there happens to be more than 1 game name matching
                while ($row = $result->fetch_assoc()):
                ?>

                    <tr>
                        <td><?= htmlspecialchars((string)$row['gameID'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['genre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)$row['releaseYear'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['developer'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)$row['rating'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>

                <?php endwhile; ?>

            </table>

        <?php else: ?>

            <p class="error">
                No video games were found matching your search.
            </p>

        <?php endif; ?>

    <?php endif; ?>

    <div class="container">
        <a href="DanielIndex.html" class="back-button">
            Back
        </a>

        <a href="DanielForm.php" class="back-button">
            Add a new Game to the database
        </a>
    </div>

</body>
</html>

<?php
// Close the prepared statement if it was created
if (isset($stmt)) 
{
    $stmt->close();
}

// Close the database connection
$conn->close();
?>