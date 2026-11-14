<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment 5</title>
    <link rel="stylesheet" href="fryer.css">
</head>
<body>
    <h1>Customer Information</h1>

    <?php
    /*
        Daniel Fryer
        Assignment 5
        11/14/2026
    */

    // Create the customers array and load them
    $customers = [
        ["firstName" => "Daniel", "lastName" => "Fryer", "age" => 45, "phone" => "555-555-1001"],
        ["firstName" => "Beth", "lastName" => "Fryer", "age" => 41, "phone" => "555-555-1002"],
        ["firstName" => "James", "lastName" => "Fryer", "age" => 12, "phone" => "555-555-1003"],
        ["firstName" => "Bob", "lastName" => "Bobby", "age" => 28, "phone" => "555-555-1004"],
        ["firstName" => "Mary", "lastName" => "Ann", "age" => 33, "phone" => "555-555-1005"],
        ["firstName" => "Jennifer", "lastName" => "Smith", "age" => 88, "phone" => "555-555-1006"],
        ["firstName" => "Mike", "lastName" => "Peterson", "age" => 41, "phone" => "555-555-1007"],
        ["firstName" => "Linda", "lastName" => "Johnson", "age" => 29, "phone" => "555-555-1008"],
        ["firstName" => "David", "lastName" => "Davison", "age" => 64, "phone" => "555-555-1009"],
        ["firstName" => "Roger", "lastName" => "Moore", "age" => 9, "phone" => "555-555-1010"]
    ];

    // Display the customers in a table to make it easy to read
    function displayCustomers($records) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Phone Number</th>
              </tr>";

        // loop through the customers and display their data
        foreach ($records as $customer) {
            echo "<tr>";
            echo "<td>" . $customer["firstName"] . "</td>";
            echo "<td>" . $customer["lastName"] . "</td>";
            echo "<td>" . $customer["age"] . "</td>";
            echo "<td>" . $customer["phone"] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }

    // First we will show all 10 customers
    echo "<h2>All Customers</h2>";
    displayCustomers($customers);

    // Second table return users older than 30
    echo "<h2>Customers Older Than 30</h2>";

    // filter the array using an anonymous function 
    $olderCustomers = array_filter($customers, function($customer) {
        return $customer["age"] > 30;
    });

    // call the display to show the filtered customers in a table
    displayCustomers($olderCustomers);

    // Next I will find a customer with the last name of Smith
    echo "<h2>Customers With Last Name Smith</h2>";

    // Again use an anonymous function to help find the last name of Smith
    $smithCustomers = array_filter($customers, function($customer) {
        return $customer["lastName"] == "Smith";
    });

    // Display the Smith last name people in a table
    displayCustomers($smithCustomers);

    // Find a user by their phone number
    echo "<h2>Search By Phone Number</h2>";

    // get an array of the phone numbers
    $phoneNumbers = array_column($customers, "phone");

    // get the index of a phone number from the phoneNumbers array
    $index = array_search("555-555-1006", $phoneNumbers);

    // if the phone number is found show the customer information using the display table if not found let the user know
    if ($index !== false) {
        displayCustomers([$customers[$index]]);
    } else {
        echo "<p>Customer not found.</p>";
    }

    // Last search I will find people who are of the age of 33
    echo "<h2>Customers Who Are 33</h2>";

    // use another anonymous function to filter to the age of 33
    $age33 = array_filter($customers, function($customer) {
        return $customer["age"] == 33;
    });

    displayCustomers($age33);
    ?>

</body>
</html>
