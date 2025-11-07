<?php
require 'authen.php';
?>
<!-- form to add new offer -->
<form action="adoffer" method="POST" enctype="multipart/form-data">
	<label>Title</label>
	<input type="text" name="title" required>
	<label>Description</label>
	<textarea name="description"></textarea>
	<label>Image</label>
	<input type="file" name="image[]"  multiple id="file">
	<input type="submit" name="submit" value="Add offer">
</form>