<?php
session_start();
if(isset($_SESSION['sessUserId'])){
	header('location:admin');
}
if(isset($_POST['login'])){
	require '../../connect/connect.php';
	$username=$_POST['username'];
	$password=$_POST['password'];
	$statement=$pdo->prepare("SELECT * FROM login
		WHERE username=:username AND password=:password
		");
	unset($_POST['login']);
	$statement->execute($_POST);
	if($statement->rowCount()>0){
		$user=$statement->fetch();
		$_SESSION['sessUserId']=$user['id'];
		header('location:admin');
	}
	else{
?>
<!-- alert text if username and password  is wrong-->
<script type = "text/Javascript">
	alert("Sorry , wrong username or password");
	setTimeout("location.href = '../../public-html/index.php';");
</script>
<?php
}
}
?>
<h2>Log in</h2>
<!-- form for login into admin panel-->
<form action="" method="post" style="padding: 40px">
	<label>Enter Username</label>
	<input type="text" name="username" required><br><br>
	<label>Enter Password</label>
	<input type="password" name="password" required><br><br>
	<input type="submit" name="login" value="login"><br><br>
</form>
<a href  ="../../public-html/">Back To Front End</a>
<style type="text/css">
a{
	text-decoration: none;
}
</style>