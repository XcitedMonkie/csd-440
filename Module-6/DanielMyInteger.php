<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment 6</title>
    <link rel="stylesheet" href="fryer.css">
</head>
<body>

    <h1>MyInteger Class Testing</h1>

    <?php
    /*
        Daniel Fryer
        Assignment 6
        11/15/2026
     */
    class DanielMyInteger 
    {

        // Setup a private int to store the value
        private int $value;

        // Constructor that will set the private int to whats passed in
        public function __construct(int $number) 
        {
            $this->value = $number;
        }

        // Getter to return the value of the value
        public function getValue()
        {
            return $this->value;
        }

        // Setter to update the value
        public function setValue(int $number) 
        {
            $this->value = $number;
        }

        // Method to check if a number is even return true if it is
        public function isEven(int $number)
        {
            return $number % 2 == 0;
        }

        // Method to check if the number is odd return true if it is
        public function isOdd(int $number)
        {
            return $number % 2 != 0;
        }

        // Returns true if the stored integer is prime. Thanks to Geekforgeeks on helping me figure out how to find if a number is prime
        public function isPrime()
        {
            $number = $this->value;

            // Numbers less than 2 are not prime.
            if ($number <= 1) 
            {
                return false;
            }

            for ($i = 2; $i < $number; $i++) 
            {
                if ($number % $i == 0) 
                {
                    return false;
                }
            }

            return true;
        }
    }

    
    // Create the two instance of the class
    $number1 = new DanielMyInteger(7);
    $number2 = new DanielMyInteger(10);

    // Create a function to show the data in a table to make it easy to read
    function displayRow($label, $object) 
    {
        // get the value of the $object passed in
        $value = $object->getValue();

        // table row start
        echo "<tr>";
        echo "<td>" . $label . "</td>"; // display the passed in label
        echo "<td>" . $value . "</td>"; // display the value from the object
        echo "<td>" . ($object->isEven($value) ? "Yes" : "No") . "</td>"; // use the isEven Method to see if the value is even
        echo "<td>" . ($object->isOdd($value) ? "Yes" : "No") . "</td>"; // use the isOdd Method to see if the value is odd
        echo "<td>" . ($object->isPrime() ? "Yes" : "No") . "</td>"; // check to see if the Number is prime
        echo "</tr>"; // End the table row
    }

    // Create the table.
    echo "<h2>MyInteger Class Testing</h2>";

    echo "<table>";
    echo "<tr>";
    echo "<th>Test</th>";
    echo "<th>Stored Value</th>";
    echo "<th>Is Even</th>";
    echo "<th>Is Odd</th>";
    echo "<th>Is Prime</th>";
    echo "</tr>";

    // Testing the instances created
    displayRow("Object 1", $number1);
    displayRow("Object 2", $number2);

    // Updating the second instance to a new number to check my setter then display it as well using a random number
    $rand = rand(1, 50);

    $number2->setValue($rand);

    displayRow("Object 2 (After Setter)", $number2);

    echo "</table>";
    ?>

</body>
</html>
