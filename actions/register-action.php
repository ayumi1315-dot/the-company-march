<?php

    include "../classes/User.php";
    // instantiate.createobject
    $user = new User;

    //call the nethod
    $user->store($_POST);
    // $_POST [
    // first_name = John
    // last_name = Smith
    // username = john.smith   
    // password = john.simth//
    // ]
?>