<?php

$shoeOffer = new MySql($pdo,'offers');

$offers=$shoeOffer->lookAll();
$patternVars = [
'offers'=>$offers
];
$title = "Home Page";
$item = startTemplate('../view/home-struct.php',$patternVars);

?>