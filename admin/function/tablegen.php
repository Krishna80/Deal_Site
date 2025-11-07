
 <?php 
	class TableGen{
		public $colName;
		public $rowName = [];
		// this function will set column
		public function createCol($colName){
			$this->colName = $colName;
		}
		// this function will set row
		public function getRow($rowSetter){
			$this->rowName[] = $rowSetter;
		}
		// mmain function to load table template
		public function setHTML(){
			$tableSet = "";
			// tags of table : table, thead, tr 
			$tableSet .= "<table><thead><tr>";
			foreach ($this->colName as $cols) {
				//Aadding column title
				$tableSet .= "<th>$cols</th>";
			}
			$tableSet .= "</tr></thead><tbody>";
			foreach ($this->rowName as $rowOnTableSetter) {
				$tableSet .= "<tr>";
				foreach ($rowOnTableSetter as $inRowDat) {
					//adding row into the table
					$tableSet .= "<td>$inRowDat</td>";
				}
				$tableSet .= "</tr>";
			}
			$tableSet .= "</tbody></table>";
			return $tableSet;
		}
	}
?>
