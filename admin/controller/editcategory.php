<?php
$editCat = new MySql($pdo,'categories');
if (isset($_POST['submit'])) {
	$criteria = [
		'name' => $_POST['name'],
		'id' => $_POST['id']
	];
	unset($criteria['submit']);
	$editCat->protect($criteria,'id');
	echo 'Category Saved';
}
$currentCat = $editCat->look(id,$_GET['id'])->fetch();
$patternVars = [
	'currentCat'=>$currentCat
];
//setting title and content
$title = 'Edit Category';
$item = startTemplate('../view/editcategory-struct.php',$patternVars);