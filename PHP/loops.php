<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Document</title>
</head>
<body>
<h1>count to 10 using while loop</h1>
<?php
$count = 1;

while ($count <= 10) { 
    echo "The current count is: " . $count . "<br>"; 
    $count++;
}
?>
<h1>Count to 5 using do while</h1>
<?php
$count = 1; 

do {
    echo "The current count is: " . $count . "<br>"; 
    $count++; 
} while ($count <= 5); 
?>
<h1>Counting using for loop</h1>
<?php
for ($i = 1; $i <= 5; $i++) {
  echo "The current count is: " . $i . "<br>";
}
include 'footer.php';
?>
</body>
</html>