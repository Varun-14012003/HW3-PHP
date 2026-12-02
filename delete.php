<?php

include 'db.php';

if (isset($_GET['id'])) {
    $sql = $conn->prepare('delete from tasks where id = ?');
    $sql->bind_param('i', $_GET['id']);
    $sql->execute();
}
header('Location: dashboard.php');
?>