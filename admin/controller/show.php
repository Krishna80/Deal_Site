<?php
$showDeal = new MySql($pdo,'deals');
if (isset($_GET['id'])) {
		$id = $_GET['id'];
		$detail = [
			'id' => $id,
			'state' => 'view'
		];
		$deal = $showDeal->alter($detail, 'id');
	}
header('Location:hidden');