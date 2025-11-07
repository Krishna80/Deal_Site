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

		$stmt = $pdo->prepare('INSERT INTO deals (title, description, price, categoryId)
							   VALUES (:title, :description, :price, :categoryId)');

		$criteria = [
			'title' => $_POST['title'],
			'description' => $_POST['description'],
			'price' => $_POST['price'],
			'categoryId' => $_POST['categoryId']
		];

		$stmt->execute($criteria);

		if ($_FILES['image']['error'] == 0) {
			$fileName = $pdo->lastInsertId() . '.jpg';
			move_uploaded_file($_FILES['image']['tmp_name'], '../images/deals/' . $fileName);
		}
		

		echo 'Deal added';
	}
	else {
		if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
		?>


			<h2>Add Deal</h2>

			<form action="adddeal.php" method="POST" enctype="multipart/form-data">
				<label>Title</label>
				<input type="text" name="title" />

				<label>Description</label>
				<textarea name="description"></textarea>

				<label>Price</label>
				<input type="text" name="price" />

				<label>Category</label>

				<select name="categoryId">
				<?php
					$stmt = $pdo->prepare('SELECT * FROM categories');
					$stmt->execute();

					foreach ($stmt as $row) {
						echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
					}

				?>

				</select>

				<label>Image</label>

				<input type="file" name="image" />

				<input type="submit" name="submit" value="Add Deal" />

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
