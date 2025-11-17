<?php

include 'config.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {

    foreach ($_SESSION['contacts'] as $key => $contact) {
        if ($contact['id'] === $id) {
            unset($_SESSION['contacts'][$key]); // Hapus elemen dari array
            $_SESSION['contacts'] = array_values($_SESSION['contacts']);
            break; 
        }
    }
}

header("location: dashboard.php");
exit;
?>