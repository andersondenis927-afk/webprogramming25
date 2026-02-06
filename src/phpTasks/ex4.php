    <!DOCTYPE html>
    <html lang="en">
    <head>
        <header>
            <?php include 'header.php'; ?>
        </header>
    </head>
    <body>

    <form method ="post">
        Name: <input type="text" name="name" required><br><br>
        Age: <input type="number" name="age" required><br><br>
        <input type="submit" name="submit" value="Check">
    </form>

    <?php 
    if (isset($_POST['submit_age'])) {

        $name1 = $_POST['name'];
        $age1 = $_POST['age'];

        if ($age1 >= 18) {
            echo "Hello, $name1! You have a right to vote!";
        }
        else {
            echo "Hello, $name1! You dont have a right to vote!";
        }
    }
    ?>
    <br>
    <?php
    $month = date("F");

    switch ($month){
        case "August";
            echo "It's August, so it's still holiday.";
            break;

        default:    
            echo "Not August, this is $month so I don't have any holidays.";
    }
    ?>
    <br>    

    <form method="post">
        Write a number:
        <input type="number" name="number" required>
        <br><br>
        <input type="submit" name="submit" value="Show the table">
    </form>

    <?php
    if (isset($_POST['submit_table'])){
        $n = $_POST['number'];

        echo "<h3>Multiplication table for the number $n</h3>";

        for ($i = 1; $i <= 10; $i++) {
            echo "$n * $i = " . ($n * $i) . "<br>";
        }
    }
    ?>
    <br>
    <form method="post">
        Enter a number n: 
        <input type="number" name="number" required>
        <br><br>
        <input type="submit" name="submit" value="Show numbers">
    </form>

    <?php
    if (isset($_POST['submit_number'])) {

        $n = $_POST['number']; 
        $i = 1; 

        echo "<h3>Number from 1 to $n:</h3>";

        while ($i <= $n) {
            echo $i . " ";
            $i++; 
        }
    }
    ?>
    <br>
    <?php

    $myarray = array("HTML", "CSS", "PHP", "JavaScript");

    echo "<h3>The elements of an array:</h3>";

    foreach ($myarray as $value) {
        echo $value . "<br>";
    }

    ?>
    <br>
        <footer>
            <?php include 'footer.php'; ?>
        </footer>
        
    </body>
    </html>