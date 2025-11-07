<?php
function blankDeal($deals){
	$tester = false;
	if($deals['title']==''){
		$tester = true;
	}
	elseif ($deals['description']=='') {
		$tester = true;
	}
	elseif($deals['price']==''){
		$tester = true;
	}
	elseif($deals['categoryId']==''){
		$tester = true;
	}
	return $tester;
}
?>