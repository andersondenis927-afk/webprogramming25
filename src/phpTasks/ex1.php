<html>
    <title>
         Exercise 1: Getting Started with PHP - YourFirstName 
    </title>
<head>
    <header>
        <?php include 'header.php'; ?>
    </header>
</head>
<body>
<?php
echo "<h3>Hello world! My name is \"David\" </h3> ";
?>

<?php
$title = "PHP is interesting.";
?>

<h4><?php echo $title; ?></h4>

<?php
$g1 = 5;
$g2 = 4;
$g3 = 5;
?>

<table border="1">
    <tr>
        <th>S.n.</th>
        <th>Name</th>
        <th>Grade</th>
    </tr>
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
</table>

<img src="image.png" width = 600>

<footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>

