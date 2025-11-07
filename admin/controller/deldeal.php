<?php
$deldeal = new MySql($pdo,'deals');
$deldeal->delete('id',$_GET['id']);
//setting title and content
$title = 'Delete Deal';
$item = 'Deal deleted';
