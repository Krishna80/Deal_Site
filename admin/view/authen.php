<?php
session_start();
if(!isset($_SESSION['sessUserId'])){  //check for the correct login woth valid username and password*/
	header('location:index.php');
}