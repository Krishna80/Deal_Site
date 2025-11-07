<?php
require 'left.php';
require 'authen.php';
?>
<section class="right">
	<!-- edit the inserted deal -->
	<h2>Edit Deal</h2>
	<form action="" method="POST" enctype="multipart/form-data">
		<input type="hidden" name="id" value="<?php echo $pact['id']; ?>" />
		<label>Title</label>
		<input type="text" name="title" value="<?php echo $pact['title']; ?>" />
		<label>Description</label>
		<textarea name="description"><?php echo $pact['description']; ?></textarea>
		<label>Price</label>
		<input type="text" name="price" value="<?php echo $pact['price']; ?>" />
		<label>Category</label>
		<select name="categoryId">
			<?php
			foreach ($accords as $note) {
				if ($pact['categoryId'] == $note['id']) {
					echo '<option selected="selected" value="' . $note['id'] . '">' . $note['name'] . '</option>';
				}
				else {
					echo '<option value="' . $note['id'] . '">' . $note['name'] . '</option>';
				}
			}
			?>
		</select>
		<input type="submit" name="submit" value="Save" />
	</form>
</section>