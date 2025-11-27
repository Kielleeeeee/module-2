<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Document</title>
</head>
<body>
<h1>choose your car</h1>
<?php
$car = "toyota";
echo 'Your choice: ' . $car . '<br>';
switch ($car) {
  case "toyota":
    echo "Your favorite car is toyota!";
    break;
  case "mitsubishi":
    echo "Your favorite car is mitsubishi";
    break;
  case "Muzda":
    echo "Your favorite car is muzda";
    break;
  default:
    echo "none";
}
include 'footer.php';
?>

</body>
</html>