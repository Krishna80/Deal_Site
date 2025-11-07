<?php
//adding categories
$cate = new MySql($pdo,'categories');
if (isset($_POST['submit'])) {
	$criteria = [
		'name' => $_POST['name']
	];
	unset($criteria['submit']);
	$role = $cate->protect($criteria);
	echo 'Category added';
}
//setting title and content
$title ='Add Category';
$item =startTemplate('../view/addcategory-struct.php',[]);
?>