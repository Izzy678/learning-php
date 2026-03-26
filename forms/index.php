<?php
echo "<pre>";
var_dump($_FILES);
echo "</pre>";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = filter_input(INPUT_POST , "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST , "email", FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST , "phone", FILTER_SANITIZE_NUMBER_INT);
   
    if($name && $email && $phone){ 
        echo "Name: $name <br>";
        echo "Email: $email <br>";
        echo "Phone: $phone <br>";
    }else {
        echo "Please fill in all fields";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Document</title>
</head>
<body>
<form action="process.php"  method="POST" enctype="multipart/form-data"> 
  <label>Name</label>
  <input type = "text" name = "name">

  <label> Email </label>
  <input type = "email" name = "email">

  <label> Phone </label>
  <input type = "number" name = "phone">

  <label>ContactImage</label>
  <input type = "file" name = "contactImage">

  <button type = "submit"> Submit </button>

</form>
</body>
</html>