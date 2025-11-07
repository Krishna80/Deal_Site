<?php
require 'script/checkenquiry.php';
class checkEnquiryTest extends \PHPUnit_Framework_TestCase{
	public function testCheckName(){
		$name = [
			'fullname'=>'',
			'email'=>'sami@outloook.com',
			'contact'=>'9848042729',
			'enquiry'=>'I am not being able to buy'
		];
		$tester = blankEnquiry($name);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckEmail(){
		$email = [
			'fullname'=>'samikshya bhora',
			'email'=>'',
			'contact'=>'9848042729',
			'enquiry'=>'I am not being able to buy'
		];
		$tester = blankEnquiry($email);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckContact(){
		$contact = [
			'fullname'=>'samikshya bohora',
			'email'=>'sami@outloook.com',
			'contact'=>'',
			'enquiry'=>'I am not being able to buy'
		];
		$tester = blankEnquiry($contact);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckEnquiry(){
		$enquiry =[
			'fullname'=>'samikshya bhora',
			'email'=>'sami@outloook.com',
			'contact'=>'9848042729',
			'enquiry'=>''

		];
		$tester = blankEnquiry($enquiry);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testAll(){
		$enquiry =[
			'fullname'=>'samikshya bhora',
			'email'=>'sami@outloook.com',
			'contact'=>'9848042729',
			'enquiry'=>'I am not being able to buy'

		];
		$tester = blankEnquiry($enquiry);
		$this->assertFalse($tester);
		echo $tester;
	}
}
?>