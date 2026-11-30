<!DOCTYPE html>
<html lang="en">
<head>
<title>Lab 5a Q3</title>
</head>
<body>

<?php
function calculateArea($width, $length) {
    return $width * $length;
}

$w = 4;
$l = 2;
$area = calculateArea($w, $l);
?>

<h3>The area of a rectangle with a width of <?php echo $w; ?> and <?php echo $l; ?> is <?php echo $area; ?></h3>

</body>
</html>