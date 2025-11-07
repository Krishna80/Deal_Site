<?php

require 'script/checkdeal.php';
class  checkDealTest extends \PHPUnit_Framework_TestCase
{
	public function testCheckDealTitle(){
		$title = [
			'title'=>'',
			'description'=>'Old but refurbished and complete working order. Windows 7 with 4gb RAM. Great for office work. Comes with mouse, keyboard and monitor included.',
			'price'=>'300 each',
			'categoryId'=>'1'
		];
		$tester = blankDeal($title);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckPrice(){
		$price =[
			'title'=>'Used Office Computers',
			'description'=>'Old but refurbished and complete working order. Windows 7 with 4gb RAM. Great for office work. Comes with mouse, keyboard and monitor included.',
			'price'=>'',
			'categoryId'=>'1'
		];
		$tester = blankDeal($price);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckCategoryId(){
		$categoryId=[
			'title'=>'Used Office Computers',
			'description'=>'Old but refurbished and complete working order. Windows 7 with 4gb RAM. Great for office work. Comes with mouse, keyboard and monitor included.',
			'price'=>'300 each',
			'categoryId'=>''
		];
		$tester = blankDeal($categoryId);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckDesc(){
		$description =[
			'title'=>'Used Office Computers',
			'description'=>'',
			'price'=>'300 each',
			'categoryId'=>'1'
		];
		$tester = blankDeal($description);
		$this->assertTrue($tester);
		echo $tester;
	}
	public function testCheckAll(){
		$description = [
			'title'=>'Used Office Computers',
			'description'=>'Old but refurbished and complete working order. Windows 7 with 4gb RAM. Great for office work. Comes with mouse, keyboard and monitor included.',
			'price'=>'300 each',
			'categoryId'=>'1'

		];
		$tester = blankDeal($description);
		$this->assertFalse($tester);
		echo $tester;
	}
}
?>