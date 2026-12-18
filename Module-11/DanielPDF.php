
<?php
/*
    Daniel Fryer
    12/17/2026
    Module 10 - PDF Report
*/

// Include the database connection
include 'DanielDatabase.php';

// Add the library for the PDF
require('fpdf/fpdf.php');

// Query to get all the video games from the database
$sql = "SELECT * FROM DanielVideoGames ORDER BY gameID";
$result = $conn->query($sql);

// Make sure there are no errors
if (!$result) 
{
    die("Error retrieving games: " . $conn->error);
}

// Creating the PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Create a title for the page
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(0, 12, 'Fryer Video Games Database', 0, 1, 'C');

// Add a header to say what the page is about
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 7,'Below are all the games that have been stored in the database.');

// Add in a space
$pdf->Ln(10);

// Start of the table and making the headers
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 220, 255);

$pdf->Cell(20, 10, 'Game ID', 1, 0, 'C', true);
$pdf->Cell(70, 10, 'Title', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Genre', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Release Year', 1, 0, 'C', true);
$pdf->Cell(70, 10, 'Developer', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Rating', 1, 1, 'C', true);

// Setup for the rows
$pdf->SetFont('Arial', '', 9);

$totalGames = 0;

// loop through the games and display them
while ($row = $result->fetch_assoc()) 
{

    $pdf->Cell(20, 10, $row['gameID'], 1);
    $pdf->Cell(70, 10, $row['title'], 1);
    $pdf->Cell(45, 10, $row['genre'], 1);
    $pdf->Cell(35, 10, $row['releaseYear'], 1, 0, 'C');
    $pdf->Cell(70, 10, $row['developer'], 1);
    $pdf->Cell(30, 10, $row['rating'], 1, 1, 'C');

    $totalGames++;
}

// Close database connection
$conn->close();

// Display the PDF in the browser
$pdf->Output('I', 'DanielVideoGames.pdf');
?>
