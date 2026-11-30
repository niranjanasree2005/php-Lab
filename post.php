<html>
<body>
<form method="post" action=""
name:<input name="name">
<button type="submit">send</button>
</form>
<?php
$name=$_POST['name']?:"Guest";
$age=(int)($_POST['age']??0);
echo"HELLO,".$name;
?>
</body>
</html>