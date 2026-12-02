<html>
<body>

<h2>GST Calculator</h2>

<form method="post">
    Enter Amount:
    <input type="number" name="amount" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];

    $gst = $amount * 18 / 100;

    $final = $amount + $gst;

    echo "GST Amount = Rs. ".$gst."<br>";
    echo "Final Amount = Rs. ".$final;
}
?>

</body>
</html>