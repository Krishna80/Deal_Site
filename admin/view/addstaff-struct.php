<?php
require'authen.php';
?>
<!-- from to add new staff-->
<form action="" method="POST">
	<label>Username</label>
	<input type="text" name="username" required>
	<label>password</label>
	<input type="password" name="password"  required>
	<label>Email address</label>
	<input type="text" name="email" required><br><br>
	<label>Account Type</label>
	<input type="text" name="type" required>
	<input type="submit" name="submit" value="Add account">

</form>