<?php

/**
 * page admin. the administration page
 */
class PageAdmin extends PageBase{
	
	
	public $pname = 'admin';
	
	
	public function getCss(){
		return array(
			
		);
	}
	

	public function getJs(){
		return array(
			
		);
	}
	
	
	function render ( $registry ){
		parent::render($registry);
		$this->pageData();
		parent::displayPage();
	}
	
	
	/**
	 * Data for this page !
	 **/
	public function pageData(){
		parent::pageData();
		$r = $this->registry->get('segments');
		if(isset($r[1])){
			$this->message = $this->$r[1]();
		}
	}

	
	private function dbo(){
		$s = 'do'.DB_DRIVER;
		$objects = $this->$s();
		return $this->getResponse($objects);
	}
	
/**
	 * MySQL database driver
	 */
	private function doMySQL(){
		$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		if ($mysqli->connect_error) {
	    	die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
		}
	
		$str_q = "SELECT TABLE_NAME AS class,
					GROUP_CONCAT(DISTINCT CONCAT_WS('', COLUMN_NAME) ORDER BY ORDINAL_POSITION SEPARATOR ', ') AS vars
				FROM information_schema.COLUMNS
				WHERE TABLE_SCHEMA='".DB_NAME."'
				GROUP BY TABLE_NAME
				ORDER BY TABLE_NAME";
	
		$objects = array();
		$result = $mysqli->query($str_q);
		while(($row = $result->fetch_array())==true){
			$objects[$row[0]] = array('cols' => $row[1], 'pk' => substr($row[1], 0, strpos($row[1], ',')));
		}
		return $objects;
	}

	
	/**
	 * PostgreSQL database driver
	 */
	private function doPostgreSQL(){
	//	options='--client_encoding=UTF8'
		$dbconn = pg_connect("host=".DB_HOST." port=5432 dbname=".DB_NAME." user=".DB_USER." password=".DB_PASS);
	
	//	get all columns
		$str_q = "SELECT c.table_name as className, textcat_all(c.column_name || ', ') as cols
					FROM information_schema.COLUMNS c
						WHERE c.table_catalog = '".DB_NAME."' AND c.table_schema = 'public'
						GROUP BY c.table_name order by c.table_name asc";
		$result = pg_query($dbconn, $str_q);
		$objects = array();
		while (($row = pg_fetch_row($result))==true) {
			$objects[$row[0]] = array('cols' => substr($row[1], 0, strlen($row[1])-2));
		}

	//	get pk-s
		$str_q = "SELECT table_name, column_name FROM information_schema.constraint_column_usage 
					WHERE table_catalog = '".DB_NAME."' AND table_schema = 'public'
					ORDER BY table_name ASC";
		$result = pg_query($dbconn, $str_q);
		while (($row = pg_fetch_row($result))==true) {
			if(isset($objects[$row[0]])){
				$objects[$row[0]] = array_merge($objects[$row[0]], array('pk' => $row[1]));
			}
		}
		return $objects;
	}
	
	
	/**
	 * Get response for generated objects 
	 * @param Array $objects
	 */
	private function getResponse($objects){
		$s = '';
		foreach($objects as $className=>$vals){
			$this->tools->prt($vals);
			$s .= "starting create object $className... <br />";
		//	$this->generateDBO($className, $vals['cols'], isset($vals['pk'])?$vals['pk']:'');
			$this->generateRecord($className, $vals['cols'], isset($vals['pk'])?$vals['pk']:'');
			$s .= "...end<br />";
		}
		return $s;
	}

	
	/**
	 * Phisicaly create classes
	 * @param String $className
	 * @param Array $cols
	 * @param String $pk
	 */
	private function generateDBO($className, $cols, $pk=''){
	
		$CName = ucfirst($className);
		$dbo_dir = "app/dbo";
		$dbo_file = $dbo_dir."/Dbo{$CName}.php";
		
		if(!is_dir($dbo_dir)) if(!mkdir($dbo_dir, 0777)) return "<span style='color:red'>ERROR 1</span>";
		if(!is_writeable($dbo_dir)) if(!chmod($dbo_dir, 0777)) return "<span style='color:red'>ERROR 2</span>";
		if(!$fp = fopen($dbo_file, 'wb')) return "<span style='color:red'>ERROR 3</span>";
		if(!flock($fp, LOCK_EX)){ fclose($fp); return "<span style='color:red'>ERROR 4</span>"; }

		$cols = trim($cols);
	//	$cols = substr($cols, 0, strlen($cols)-1);
		$cols = explode(', ', $cols);
		$cols = str_replace(',', '', $cols);
		$t = date('Y-m-d H:i:s');
		
		
		$x = <<<FOO
<?php

/**
 * Auto Generated Dbo
 *		-	generated at: {$t}
 */
class Dbo{$CName} extends Record{$CName}{

	

}
FOO;

		if(!fwrite($fp, $x)){ fclose($fp); return "<span style='color:red'>ERROR 5</span>"; }
		chmod($dbo_file, 0777);

		flock($fp, LOCK_UN);
		fclose($fp);

		return "<span style='color:green'>OK</span>";
	}
	
	
/**
	 * Phisicaly create classes
	 * @param String $className
	 * @param Array $cols
	 * @param String $pk
	 */
	private function generateRecord($className, $cols, $pk=''){
	
		$CName = ucfirst($className);
		$dbo_dir = "app/record";
		$dbo_file = $dbo_dir."/Record{$CName}.php";
		
		if(!is_dir($dbo_dir)) if(!mkdir($dbo_dir, 0777)) return "<span style='color:red'>ERROR 1</span>";
		if(!is_writeable($dbo_dir)) if(!chmod($dbo_dir, 0777)) return "<span style='color:red'>ERROR 2</span>";
		if(!$fp = fopen($dbo_file, 'wb')) return "<span style='color:red'>ERROR 3</span>";
		if(!flock($fp, LOCK_EX)){ fclose($fp); return "<span style='color:red'>ERROR 4</span>"; }

		$cols = trim($cols);
	//	$cols = substr($cols, 0, strlen($cols)-1);
		$cols = explode(', ', $cols);
		$cols = str_replace(',', '', $cols);
		$t = date('Y-m-d H:i:s');
		
		
		$x = <<<FOO
<?php

/**
 * Auto Generated Record
 *		-	generated at: {$t}
 */
class Record{$CName} extends ModelActiveRecord{

	const TABLE = '{$className}';

FOO;
		if(strlen(trim($pk))>0){
			$x .= <<<FOO
	
	protected \$pk = '{$pk}';

FOO;
		}
			$x .= <<<FOO
	
FOO;
		foreach($cols as $i)
			$x .= <<<FOO

	public \$$i;
FOO;
				$x .= <<<FOO


	public static function finder( \$fields = '*', \$className = __CLASS__ ){
		return parent::finder(\$fields, \$className);
	}

	
	public static function strictFields( \$strict ){
		return parent::strictFields(\$strict);
	}
	
	
	/**
	 * get table name.
	 */
	public function getTable(){
		return self::TABLE;
	}

FOO;
		if(strlen(trim($pk))>0){
			$x .= <<<FOO
//	we have $pk as Pk
	public function getPk(){
		return "$pk";
	}
FOO;
		}
			$x .= <<<FOO
	
FOO;
			
		$x .= <<<FOO

}
FOO;

		if(!fwrite($fp, $x)){ fclose($fp); return "<span style='color:red'>ERROR 5</span>"; }
		chmod($dbo_file, 0777);

		flock($fp, LOCK_UN);
		fclose($fp);

		return "<span style='color:green'>OK</span>";
	}

}

