<?php
$adddeal = new MySql($pdo,'deals');
$listCat = new MySql($pdo,'categories');
$accords = $listCat->lookAll();
$patternVars = [
	'accords'=>$accords
];
if (isset($_POST['submit'])) {
	unset($_POST['submit']);
	$folder='../../images/deals';//file path
        if($folder[strlen($folder)-1]!='/')
                $folder=$folder.'/';
            $sum=0;
            foreach ($_FILES['image']['name'] as $file) 
            {
            	$filename = $_POST['title'].'.jpg';
            	   $temp=$folder;
                $tmp=$_FILES['image']['tmp_name'][$sum];
                $sum=$sum + 1;
                $temp=$temp.$sum.'img'.$filename;
                move_uploaded_file($tmp,$temp);
                $temp='';
                $tmp='';
            }
	//$_POST['imgsumer'] = $imgsumer;
	$adddeal->push($_POST);
	echo 'Deal added';
}
	//setting title and content
$title = "Add Deals";
$item = startTemplate('../view/adddeal-struct.php',$patternVars);
?>