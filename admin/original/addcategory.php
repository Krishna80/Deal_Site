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

		$stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');

		$criteria = [
			'name' => $_POST['name']
		];

		$stmt->execute($criteria);
		echo 'Category added';
	}
	else {
		if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
		?>


			<h2>Add Category</h2>

			<form action="" method="POST">
				<label>Name</label>
				<input type="text" name="name" />


				<input type="submit" name="submit" value="Add Category" />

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
