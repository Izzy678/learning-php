<?php
$age = 18;

if ($age >= 18) {
    echo "You are an adult";
} else if ($age >= 13) {
    echo "You are a teenager";
} else {
    echo "You are not an adult";
}

$day = "Monday";

echo "<br>";

switch ($day) {
    case "Monday":
        echo "Today is Monday";
        break;
    case "Tuesday":
        echo "Today is Tuesday";
        break;
}
?>