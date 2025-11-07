<!--Krishna karki 16418530-->
<?php
require '../connect/connect.php';
require '../Model/mysql.php';
require '../function/starttemplate.php';
if(!isset($_GET['page'])){
$_GET['page']= 'home';
}

require'../Controller/'.$_GET['page'].'.php';
$patternVars=[
'title'=> $title,
'item'=> $item
];
echo startTemplate('../view/structure.php',$patternVars);

?>
