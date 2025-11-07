<?php
//making the object of mysql class
$showEnq = new MySql($pdo,'enquiry');
$enquiry = $showEnq->lookAll();
$patternVars = [
'enquiry'=>$enquiry
];
//setting title and content
$title = "Customer Enquiry";
$item = startTemplate('../view/enquiry-struct.php',$patternVars);