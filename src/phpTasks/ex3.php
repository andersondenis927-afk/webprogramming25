<!DOCTYPE html>
<html lang="en">
<head>
    <header>
        <?php include 'header.php'; ?>
    </header>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">    
</head>
<body>
    <div class="container mt-5">
    <h3 class="mb-4">User Form</h3>

    <form method="post" class="w-50">
        <div class="mb-3">
            <label class="form-label">Firstname:</label>
            <input type="text" name="firstname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lastname:</label>
            <input type="text" name="lastname" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">
            Submit
        </button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];

        echo "<div class='alert alert-success mt-4'>
                <h5>Hello $firstname $lastname, you are welcome to my site.</h5>
              </div>";
    }
    ?>
</div>

<br>

<?php
$g1 = 5;
$g2 = 4;
$g3 = 5;
?>

<div class="container mt-4">
    <h3 class="mb-3">Student Grades</h3>

    <table class="table table-striped table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>S.n.</th>
                <th>Name</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>John</td>
                <td><?php echo $g1; ?></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Alice</td>
                <td><?php echo $g2; ?></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Bob</td>
                <td><?php echo $g3; ?></td>
            </tr>
        </tbody>
    </table>
</div>
<br>
<?php
$str1 = "Hello";
$str2 = "World";

$result = $str1 . "" . $str2;
$length = strlen($result);

echo $length;

?>
<br>    
<?php
$a = 298;
$b = 234;
$c = 46;

$sum = $a + $b + $c;

echo $sum;
?>

<br>

<?php
$userAgent = $_SERVER['HTTP_USER_AGENT'];

if (strpos($userAgent, 'Chrome') !== false) {
    echo "You are using Google Chrome";
} elseif (strpos($userAgent, 'Firefox') !== false) {
    echo "You are using Mozilla Firefox";
} elseif (strpos($userAgent, 'Safari') !== false) {
    echo "You are using Safari";
} else {
    echo "Browser not defined";
}
?>


    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>

