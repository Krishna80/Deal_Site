<!--Krishna karki 16418530-->
<?php
function startTemplate($filename,$patternVars){
	extract($patternVars);
	ob_start();
	require $filename;
	$item = ob_get_clean();
	return $item;
	
}