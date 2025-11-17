<?php

include 'config.php';

$_SESSION['loggedin'] = false; 

header("location: index.php");
exit;
?>