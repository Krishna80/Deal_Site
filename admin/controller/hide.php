<?php
$hideDeal = new MySql($pdo,'deals');
if (isset($_GET['id'])) {
		$id = $_GET['id'];
		$detail = [
			'id' => $id,
			'state' => 'cloak'
		];
		$deal = $hideDeal->alter($detail, 'id');
	}
header('Location:deals');

