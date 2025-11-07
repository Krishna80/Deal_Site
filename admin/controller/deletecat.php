 <?php
 //setting title and content
 $title = 'Delete';
 $item = startTemplate('../view/deletecat-struct.php',[]);

 $delCat = new MySql($pdo,'categories');

 $falde =$delCat->delete('id',$_POST['id']);

 echo 'Category Deleted';

 ?>