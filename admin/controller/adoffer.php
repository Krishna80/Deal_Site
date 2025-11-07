<?php
//setting title and content
$title = "Add Offer";
if (isset($_POST['submit'])) {
	$adOffer = new MySql($pdo,'offers');
	unset($_POST['submit']);
	$adOffer->push($_POST);
	$target='../../images/offers';//file path
        if($target[strlen($target)-1]!='/')
                $target=$target.'/';
            $count=0;
            foreach ($_FILES['image']['name'] as $file) 
            {
            	$filename = $_POST['id'].'.jpg';
            	   $temp=$target;
                $tmp=$_FILES['image']['tmp_name'][$count];
                $count=$count + 1;
                $temp=$temp.$count.'img'.$filename;
                move_uploaded_file($tmp,$temp);
                $temp='';
                $tmp='';
            }
	echo 'Offer Added';
}

else{
	$item = startTemplate('../view/adoffer-struct.php',[]);
}
?>