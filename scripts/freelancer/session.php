<?php

if(isset($_GET['signing'])){
    $_SESSION['user_id'] = $_GET['signing'];
    $_COOKIE['user_data'] = "testing";
}