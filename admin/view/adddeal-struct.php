<?php
require 'left.php';
?>
<!-- Adding deals to the database-->
<section class="right">
	<h2>Add Deal</h2>
	<!-- form with required field to insert new deals-->
	<form action="adddeal" method="POST" enctype="multipart/form-data">
		<label>Title</label>
		<input type="text" name="title" required />
		<label>Description</label>
		<textarea name="description" required></textarea>
		<label>Price</label>
		<input type="text" name="price" required />
		<label>Stock level</label>
		<input type="text" name="stock" required>
		<label>Price band</label>
		<textarea name="priceband"></textarea>
		<label>Category</label>
		<select name="categoryId">
			<!--fetching category id -->
			<?php
				foreach ($accords as $note) {
					echo '<option value="' . $note['id'] . '">' . $note['name'] . '</option>';
				}
			?>
		</select>
		<label>Image</label>
	<!-- upload images -->
		<input type="file" name="image[]" multiple id="file" />

		<input type="submit" name="submit" value="Add Deal" />
	</form>
</section>