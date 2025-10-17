<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Programming Example</title>
</head>
<body>
<?php

echo "<h2>Web programming involves the following tools</h2>";
echo "<ul>
        <li>static HTML</li>
        <li>client side scripting</li>
        <li>server side scripting</li>
      </ul>";


echo "<h3>Can you say, <span style='color:red;'>\"Peace for Ethiopia\"</span>, please</h3>";


$class = "This is information technology department";
echo "<h6>$class</h6>";

$str = strtoupper($class);
echo "<p style='color:red; font-weight:bold;'>$str</p>";

$length = strlen($str);
echo "<p>The number of characters from the above text is <b style='color:red;'>$length</b></p>";


$n = 3200456;
$birr = number_format($n, 2);
echo "<p>In commercial bank of Ethiopia, I have <b style='color:red;'>$birr</b> birr deposit.</p>";


$gravity = 9.8;
$val = 10;
echo "<p>$gravity &asymp; <b style='color:red;'>$val</b></p>";


$x = 7;
$y = 4;
echo "<p>Before swap X=$x and Y=$y,";
$temp = $x;
$x = $y;
$y = $temp;
echo "after swap <b style='color:red;'>X=$x and Y=$y</b></p>";
          echo "<pre><font color='red'>";

$equal_block = 10;   
$space_between = 5;  
$middle_rows = 4;    

echo "<pre>";

echo str_repeat("=", $equal_block) . str_repeat(" ", $space_between) . str_repeat("=", $equal_block) . "\n";


for ($i = 1; $i <= $middle_rows; $i++) {
   
    echo str_repeat(" ", 4) . "|||" ; 
    echo str_repeat(" ", $space_between + $equal_block - 3); 
    echo "|||" . "\n"; 
}
echo str_repeat("=", $equal_block) . str_repeat(" ", $space_between) . str_repeat("=", $equal_block) . "\n";
echo "</pre>";
?>
</body>
</html>
