<?php
$listCategories = new MySql($pdo,'categories');
$listCategories = $listCategories->lookAll();
$patternvars =[
'listCategories'=>$listCategories
];
//setting title and content
$title = 'Category';
$item = startTemplate('../view/category-struct.php',$patternvars);
?>