<?php
function blankEnquiry($enquiry){
	$tester = false;
	if($enquiry['fullname']==''){
		$tester = true;
	}
	elseif ($enquiry['email']=='') {
		$tester = true;
	}

	elseif ($enquiry['contact']=='') {
		$tester = true;
	}
	elseif ($enquiry['enquiry']=='') {
		$tester = true;
	}
	return $tester;
}
?>