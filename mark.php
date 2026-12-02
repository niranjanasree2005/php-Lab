<html>
<body>

<h2>Student Mark Calculator</h2>

<form method="post">
    Mark 1: <input type="number" name="m1" required><br><br>
    Mark 2: <input type="number" name="m2" required><br><br>
    Mark 3: <input type="number" name="m3" required><br><br>
    Mark 4: <input type="number" name="m4" required><br><br>
    Mark 5: <input type="number" name="m5" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $total = $_POST['m1'] + $_POST['m2'] +
             $_POST['m3'] + $_POST['m4'] +
             $_POST['m5'];

    $avg = $total / 5;

    if($avg >= 90)
        $grade = "A+";
    elseif($avg >= 80)
        $grade = "A";
    elseif($avg >= 70)
        $grade = "B";
    elseif($avg >= 60)
        $grade = "C";
    else
        $grade = "D";

    echo "Total Marks = ".$total."<br>";
    echo "Average = ".$avg."<br>";
    echo "Grade = ".$grade;
}
?>

</body>
</html>