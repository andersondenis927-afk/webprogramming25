<footer style="
    padding:50px 0;
    background:lightgray;
    font-family:'Poppins', sans-serif;
">
    <div style="
        width:1200px;
        margin:0 auto;
        display:flex;
        justify-content:space-between;
    ">
        <div>
            <span style="
                text-transform:uppercase;
                font-size:29px;
                font-weight:800;
            ">
                WEB PROGRAMMING
            </span>
        </div>

        <div>
            <h3 style="
                font-weight:500;
                font-size:17px;
                margin-bottom:10px;
            ">
                Task
            </h3>
            <ul style="list-style:none;padding:0;margin:0;">
                <li style="margin-top:7px;opacity:0.8;">
                    <a href="ex1.php" style="text-decoration:none;color:black;">Ex1</a>
                </li>
                <li style="margin-top:7px;opacity:0.8;">
                    <a href="ex2.php" style="text-decoration:none;color:black;">Ex2</a>
                </li>
                <li style="margin-top:7px;opacity:0.8;">
                    <a href="ex3.php" style="text-decoration:none;color:black;">Ex3</a>
                </li>
                <li style="margin-top:7px;opacity:0.8;">
                    <a href="ex4.php" style="text-decoration:none;color:black;">Ex4</a>
                </li>
                <li style="margin-top:7px;opacity:0.8;">
                    <a href="ex5.php" style="text-decoration:none;color:black;">Ex5</a>
                </li>
                <li style="margin-top:7px;opacity:0.8;">
                    <a href="ex6.php" style="text-decoration:none;color:black;">Ex6</a>
                </li>
            </ul>
        </div>

        <div>
            <h3 style="
                font-weight:500;
                font-size:17px;
                margin-bottom:10px;
            ">
                Contact me
            </h3>
            <ul style="list-style:none;padding:0;margin:0;">
                <li style="margin-top:7px;opacity:0.8;">
                    denis.anderson@student.hamk.fi
                </li>
            </ul>
        </div>
    </div>
</footer>

<?php
$fileName = basename($_SERVER['PHP_SELF']);
$lastModified = filemtime($fileName);
$formattedDate = date("F d, Y H:i:s", $lastModified);

echo "<div style='margin-top:30px;font-size:14px;opacity:0.7;'>
        Last modified: $formattedDate
      </div>";
?>
