<html>
<body>

<h2>Average of Three Numbers</h2>

<form method="post">
    Number 1:
    <input type="number" name="n1" required><br><br>

    Number 2:
    <input type="number" name="n2" required><br><br>

    Number 3:
    <input type="number" name="n3" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $a = $_POST['n1'];
    $b = $_POST['n2'];
    $c = $_POST['n3'];

    $avg = ($a + $b + $c) / 3;

    echo "Average = ".$avg;
}
?>

</body>
</html>