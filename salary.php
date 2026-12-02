<html>
<body>

<h2>Employee Salary Calculator</h2>

<form method="post">
    Enter Basic Salary:
    <input type="number" name="basic" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $basic = $_POST['basic'];

    $hra = $basic * 20 / 100;
    $da = $basic * 10 / 100;
    $deduction = $basic * 5 / 100;

    $net = $basic + $hra + $da - $deduction;

    echo "Basic Salary = Rs. ".$basic."<br>";
    echo "HRA = Rs. ".$hra."<br>";
    echo "DA = Rs. ".$da."<br>";
    echo "Deduction = Rs. ".$deduction."<br>";
    echo "Net Salary = Rs. ".$net;
}
?>

</body>
</html>