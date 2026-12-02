<html>
<body>

<h2>Shopping Discount Calculator</h2>

<form method="post">
    Enter Amount:
    <input type="number" name="amount" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $amount = $_POST['amount'];

    if($amount > 5000)
        $discount = $amount * 0.20;
    elseif($amount > 3000)
        $discount = $amount * 0.10;
    else
        $discount = 0;

    $final = $amount - $discount;

    echo "Discount = Rs. ".$discount."<br>";
    echo "Final Amount = Rs. ".$final;
}
?>

</body>
</html>