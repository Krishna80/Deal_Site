<?php

$electro=new MySql($pdo,'deals');
$listdealM=new MySql($pdo,'categories');

$accords = $electro->look('categoryId',1);
$patternVars =[
'accords'=>$accords,
'listdealM'=>$listdealM
];


$title = "Electronics deal";
$item = startTemplate('../view/electronics-struct.php',$patternVars);

?>