<?php
$pdo = new PDO('mysql:dbname=deals;host=127.0.0.1', 'student', 'student');
session_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="/styles.css"/>
		<title>Del's Deals - Home</title>
	</head>
	<body>
	<header>
		<section>
			<aside>
				<p>All the best Deals on the internet!</p>
			</aside>
			<img src="/images/logo.png"/>
		</section>
	</header>
	<nav>
		<ul>
			<li><a href="/">Home</a></li>
			<li><a href="/deals.php">Our Deals</a></li>
			<li><a href="/about.html">About Us</a></li>
			<li><a href="/enqiries.php">Make an enquiry</a></li>
		</ul>

	</nav>
<img src="/images/randombanner.php"/>
	<main class="admin">


	<section class="left">
		<ul>
			<li><a href="categories.php">Categories</a></li>
			<li><a href="deals.php">Deals</a></li>
		</ul>
	</section>

	<section class="right">



	<?php


	if (isset($_POST['submit'])) {

		$stmt = $pdo->prepare('UPDATE deals
								SET title = :title,
								    description = :description,
								    price = :price,
								    categoryId = :categoryId
								   WHERE id = :id
						');

		$criteria = [
			'title' => $_POST['title'],
			'description' => $_POST['description'],
			'price' => $_POST['price'],
			'categoryId' => $_POST['categoryId'],
			'id' => $_POST['id']
		];

		$stmt->execute($criteria);

		if ($_FILES['image']['error'] == 0) {
			$fileName = $pdo->lastInsertId() . '.jpg';
			move_uploaded_file($_FILES['image']['tmp_name'], '../images/deals/' . $fileName);
		}

		echo 'deal saved';
	}
	else {
		if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {

			$deal = $pdo->query('SELECT * FROM deals WHERE id = ' . $_GET['id'])->fetch();


		?>

			<h2>Edit Deal</h2>

			<form action="editdeal.php" method="POST" enctype="multipart/form-data">

				<input type="hidden" name="id" value="<?php echo $deal['id']; ?>" />
				<label>Title</label>
				<input type="text" name="title" value="<?php echo $deal['title']; ?>" />

				<label>Description</label>
				<textarea name="description"><?php echo $deal['description']; ?></textarea>

				<label>Price</label>
				<input type="text" name="price" value="<?php echo $deal['price']; ?>" />

				<label>Category</label>

				<select name="categoryId">
				<?php
					$stmt = $pdo->prepare('SELECT * FROM categories');
					$stmt->execute();

					foreach ($stmt as $row) {
						if ($deal['categoryId'] == $row['id']) {
							echo '<option selected="selected" value="' . $row['id'] . '">' . $row['name'] . '</option>';
						}
						else {
							echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
						}

					}

				?>

				</select>


				<?php

					if (file_exists('../images/deals/' . $deal['id'] . '.jpg')) {
						echo '<img src="../images/deals/' . $deal['id'] . '.jpg" />';
					}
				?>
				<label>Product image</label>

				<input type="file" name="image" />

				<input type="submit" name="submit" value="Save" />

			</form>

		<?php
		}

		else {
			?>
			<h2>Log in</h2>

			<form action="index.php" method="post">

				<label>Password</label>
				<input type="password" name="password" />

				<input type="submit" name="submit" value="Log In" />
			</form>
		<?php
		}

	}
	?>

</section>
	</main>
<footer>
		&copy; Del's Deals 2016
	</footer>
</body>
</html>
