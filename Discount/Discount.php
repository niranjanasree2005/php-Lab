<html>
<body>

<h2>Shopping Discount Calculator</h2>
<table border="2">
<tr>
<th>Purchase amount<th>
<th>Discount</th>
</tr>
<tr>
<th>Above 5000<th>
<th>20%</th>
</tr>
<tr>
<th>Above 3000<th>
<th>10%</th>
</tr>
<tr>
<th>3000 or below<th>
<th>0%</th>
</tr>
<form method="post">
    Enter Amount:
    <input type="text" name="amount" required>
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

