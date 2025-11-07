<!--Krishna karki 16418530-->
<?php
class MySql{
	public $pdo; public $table;
	//constructor
	function __construct($pdo,$table){
		$this->pdo=$pdo;
		$this->table=$table;
	}
	function protect($record, $pk=''){
		try{
			$this->push($record);
		}
		catch(Exception $e){
			$this->alter($record, $pk);
		}
	}
	//insert function
	function push($record) {
		$keys = array_keys($record);
		$values = implode(', ', $keys);
		$valuesWithColon = implode(', :', $keys);
		$query = 'INSERT INTO ' . $this->table . ' (' . $values . ') VALUES (:' . $valuesWithColon . ')';
		$stmt = $this->pdo->prepare($query);
		$stmt->execute($record);
	}
	//update function
	function alter($record,$pk=''){
		$query= "UPDATE $this->table set ";
		$parameters=[];
		foreach ($record as $key => $value){
			$parameters[]=$key."= :".$key;
		}
		$query .=implode(', ',$parameters);
		$query .= " WHERE $pk= :pk";
		$record['pk'] = $record[$pk];
		$stmt = $this->pdo->prepare($query);
		$stmt->execute($record);
	}
	//search function
	function look ($field, $value) {
		$stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table . ' WHERE ' . $field . ' = :value');
		$criteria = [
			'value' => $value
		];
		$stmt->execute($criteria);
		return $stmt;
	}

	function look1 ($value) {
		$stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table . 'LIMIT');
		$criteria = [
			'value' => $value
		];
		$stmt->execute($criteria);
		return $stmt;
	}
//search all function
	function lookAll() {
		$stmt = $this->pdo->prepare('SELECT * FROM ' . $this->table );
		$stmt->execute();
		return $stmt;
	}
	//drop function
	function delete($field, $value){
		    $execution = $this->pdo->prepare('DELETE FROM ' . $this->table . ' WHERE ' . $field . ' = :value');
		    $Criteria = [
					'value' => $value
		        ];
		        $execution->execute($Criteria);
		        return $execution;
		}
	function protectUser($users, $user) {
		$valid= false;
		if($user['firstname'] == '') {
			$valid = false;
		}
		if($user['surname'] == '') {
			$valid = false;
		}
		if($user['email'] == '') {
			$valid = false;
		}
		if($user['day'] == '') {
			$valid = false;
		}

		if($valid) {$users->protect($user);
		}
		
		return$valid;
	}
}
	