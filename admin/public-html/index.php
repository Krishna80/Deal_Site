<!--Krishna karki 16418530-->
<?php
require '../../connect/connect.php';//connecting database
require '../../Model/mysql.php';//connecting class
require '../function/starttemplate.php';//connecting template
require '../function/tablegen.php';
if(!isset($_GET['page'])){
$_GET['page'] = 'login';
}
require'../controller/'.$_GET['page'].'.php';

//setting title and content for every page
$patternVars=[
'title'=> $title,
'item'=> $item
];
echo startTemplate('../view/structure.php',$patternVars);

?>
