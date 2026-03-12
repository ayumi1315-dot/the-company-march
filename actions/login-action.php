<?php
include "../classes/User.php";

//instantiate an obj
$user = new User;

//call the method
$user->login($_POST); //this contains the username and the password


?>