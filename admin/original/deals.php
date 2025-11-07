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

		if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
		?>


			<h2>Deals</h2>

			<a class="new" href="adddeal.php">Add new deal</a>

			<?php
			echo '<table>';
			echo '<thead>';
			echo '<tr>';
			echo '<th>Title</th>';
			echo '<th style="width: 10%">Price</th>';
			echo '<th style="width: 5%">&nbsp;</th>';
			echo '<th style="width: 5%">&nbsp;</th>';
			echo '</tr>';

			$cars = $pdo->query('SELECT * FROM deals');

			foreach ($cars as $car) {
				echo '<tr>';
				echo '<td>' . $car['title'] . '</td>';
				echo '<td>£' . $car['price'] . '</td>';
				echo '<td><a style="float: right" href="editdeal.php?id=' . $car['id'] . '">Edit</a></td>';
				echo '<td><form method="post" action="deletedeal.php">
				<input type="hidden" name="id" value="' . $car['id'] . '" />
				<input type="submit" name="submit" value="Delete" />
				</form></td>';
				echo '</tr>';
			}

			echo '</thead>';
			echo '</table>';

		}

		else {
			?>
			<h2>Log in</h2>

			<form action="admin.php" method="post">
				<label>Password</label>
				<input type="password" name="password" />

				<input type="submit" name="submit" value="Log In" />
			</form>
		<?php
		}
	?>

</section>
	</main>
<footer>
		&copy; Del's Deals 2016
	</footer>

</body>
</html>
