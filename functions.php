<?php

function sayhello(){
    echo "Hello World";
    echo "<br>";
}

sayhello();

function sayhelloTo($name){
    echo "Hello $name";
    echo "<br>";
}

sayhelloTo("John");

function greet($name = "guest"){
    echo "Hello $name";
    echo "<br>";
}

greet();
greet("Alice");

function returnHello(){
    return  "hello";
}

$greeting = returnHello();
echo "this is the retuned value from the function returnHello() : " . $greeting;
echo "<br>";


function multiply($a , $b){
    return $a * $b;
}

$result = multiply(10, 20);
echo "this is the result of the function multiply(10, 20) : " . $result;
echo "<br>";

function add($a , $b){
    return $a + $b;
}

$result = add(10, 20);
echo "this is the result of the function add(10, 20) : " . $result;
?>