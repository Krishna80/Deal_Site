<?php
//this function will load function
function startTemplate($filename,$patternVars){
	extract($patternVars);
	ob_start();
	require $filename;
	$item = ob_get_clean();
	return $item;
	
}