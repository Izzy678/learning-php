<?php
 $name = "John";
 $age = 30;
 $is_student = true;
 echo $name;
 echo "<br>";

 echo "hello" . " my name is: $name" . "<br>";

 $variableType = gettype($name);

 echo "The variable type of $name is: $variableType" . "<br>";

 $varDump = var_dump($name);

 echo $varDump; 
 echo "<br>";

 echo strtoupper($name);
 echo "<br>";

 echo strlen($name);
 echo "<br>";

 echo str_word_count($name);
 echo "<br>";

 echo str_replace("John", "Jane", $name);
 echo "<br>";

 echo strpos($name, "o");
 echo "<br>";
?>