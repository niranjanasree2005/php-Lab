<html>
<head>
<title>Player Detail</title>
</head>
<body>
<h2>Cricket players</h2>
<?php
$Player = array("Virat kohli", "M S Dhoni", "Rohit sharma", "Hardik", "Suryakumar yadav");
echo "<table border='6'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>players Name</th>";
echo "</tr>";
for ($i = 0; $i < count($Player); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $Player[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>