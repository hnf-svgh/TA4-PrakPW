<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

if (!isset($_SESSION['next_id'])) {
    $_SESSION['next_id'] = 1;
}

if (!isset($_SESSION['loggedin'])) {
    $_SESSION['loggedin'] = false;
}

function check_login() {
    if($_SESSION['loggedin'] !== true){
        header("location: index.php");
        exit;
    }
}
?>