<?php
require 'script/checkuser.php';
class checkUserTest extends \PHPUnit_Framework_TestCase
{

public function testUsername(){
	$username = [
		'username'=>'',
		'password'=>'55655',
		'email'=>'karki.80.krishna@gmail.com',
		'type'=>'admin'

	];
	$tester = blankUser($username);
	$this->assertTrue($tester);
	echo $tester;

}
public function testPassword(){
	$password = [
		'username'=>'krishna',
		'password'=>'',
		'email'=>'karki.80.krishna@gmail.com',
		'type'=>'admin'

	];
	$tester = blankUser($password);
	$this->assertTrue($tester);
	echo $tester;

}
public function testEmail(){
	$email = [
		'username'=>'krishna',
		'password'=>'55655',
		'email'=>'',
		'type'=>'admin'

	];
	$tester = blankUser($email);
	$this->assertTrue($tester);
	echo $tester;

}
public function testType(){
	$type = [
		'username'=>'krishna',
		'password'=>'55655',
		'email'=>'karki.80.krishna@gmail.com',
		'type'=>''

	];
	$tester = blankUser($type);
	$this->assertTrue($tester);
	echo $tester;
}
public function testAll(){
	$type = [
		'username'=>'krishna',
		'password'=>'55655',
		'email'=>'karki.80.krishna@gmail.com',
		'type'=>'admin'

	];
	$tester = blankUser($type);
	$this->assertFalse($tester);
	echo $tester;
}
}
?>