<?php
session_start();
require_once 'config.php';
if(!isset($_SESSION['User'])){
  header('Location:index.php');
}
?>