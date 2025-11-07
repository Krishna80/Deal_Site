<?php
//function to check the blank field in add user form
function blankUser($login){
	$tester = false;
	if($login['username']==''){
		$tester = true;
	}
	elseif ($login['password']=='') {
		$tester = true;
	}
	elseif ($login['email']=='') {
		$tester = true;
	}
	elseif ($login['type']=='') {
		$tester = true;
	}
	return $tester;
}
?>