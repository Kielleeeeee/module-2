<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Document</title>
</head>
<body>
<h1>Grade </h1>
<?php
$grade = 69;
 echo 'Your grade is ' . $grade . '<br>';

if ($grade >= 90) {
    echo "pasado";
} elseif ($grade >= 70) {
    echo 'pwede na';
} else {
    echo "bagsak ka";
}
include 'footer.php';
?>

</body>
</html>