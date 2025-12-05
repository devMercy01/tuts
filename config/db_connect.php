<?php

// connect to database
$conn = mysqli_connect('localhost', 'mercy', '1234567', 'ninja_pizza');

// check connection
if(!$conn){
echo 'Connection error: ' . mysqli_connect_error(); 
}

?>