<?php
session_start();

// Se não houver uma hora de abertura na sessão, manda de volta para o início
if (!isset($_SESSION['hora_abertura'])) {
    header("Location: login.php");
    exit();
}
?>