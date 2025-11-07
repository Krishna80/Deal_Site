<?php
require 'left.php';
require 'authen.php';
?>
<section class="right">
	<!-- Edit the category -->
	<h2>Edit Category</h2>
	<form action="" method="POST">
		<input type="hidden" name="id" value="<?php echo $currentCat['id']; ?>" />
		<label>Name</label>
		<input type="text" name="name" value="<?php echo $currentCat['name']; ?>" />
		<input type="submit" name="submit" value="Save Category" />
	</form>
	
</section>