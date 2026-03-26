<?php
$fruits = ["apple", "banana", "cherry"];
echo $fruits[0];
echo "<br>";
echo $fruits[1];
echo "<br>";
echo $fruits[2];
echo "<br>";


//mixed array

$mixed = ["apple", 1, true, "banana", 2, false];
echo $mixed[0];
echo "<br>";
echo $mixed[1];
echo "<br>";
echo $mixed[2];
echo "<br>";
echo $mixed[3];
echo "<br>";
echo $mixed[4];
echo "<br>";


//associative array
$associative = ['name' => 'John', 'age'=> 30 ];
echo $associative['name'];


//loop
 
//for loop 
for($i = 0; $i<10; $i++){
    echo $i;
    echo "<br>";
}

//while loop
$i = 0;
while($i<10){
    echo $i;
    echo "<br>";
    $i++;
}

//for each loop

foreach($fruits as $fruit){
    echo $fruit;
    echo "<br>";
}
?>