<?php


require 'authen.php';


//fetching all the customer enquiry

foreach ($enquiry as $data) {
echo '<ol type="1">';
echo '<li>'.'Fullname: '.$data['fullname'].'<br>'.'Email: '.$data['email'].'<br>'.'Contact: '.$data['contact'].'<br>'.'Enquiry: '.$data['enquiry'].'</li>';
echo '</ol>';

echo '<label>Status</label>'.'<input type="text" name="Status" value="'.$data['status'].'">';


	
}
?>
