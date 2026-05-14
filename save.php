<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $file = fopen("visitor_data.txt", "a");

    fwrite($file,
    "Name: ".$name."\n".
    "Email: ".$email."\n".
    "Message: ".$message."\n".
    "----------------------\n");

    fclose($file);

    echo "
    <h2 style='font-family:Arial'>
      Data Saved Successfully
    </h2>
    ";

}
?>