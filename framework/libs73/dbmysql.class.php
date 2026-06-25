<?php
class DBMysql  extends  DB 
{
	var   $_linkID, $_resultID, $_transactionStarted, 
		$_lastID, $_affectedRows, $_numRows;
	 function __construct($server = null, $user = null, $pass = null, $connect = true) 
	{
	
		if($connect) $this->connect($server, $user, $pass);
	}
	/*function DBMysql($server = null, $user = null, $pass = null, $connect = true) 
	{
	
		if($connect) $this->connect($server, $user, $pass);
	}*/
	
	/**
	 * Get DBMysql instance
	 *
	 * @return DBMysql
	 */
	static function &getInstance()
	{
		static $db;
		if (!$db)
		{
			$db = new DBMysql(C_DB_SERVER, C_DB_USER, C_DB_PASS);
			$db->selectDB(C_DB_DATABASE);
		}
		return $db;
	}
	
	function connect($server, $user, $pass) 
	{
		$this->_linkID = @mysqli_connect($server, $user, $pass);
		
		if(!$this->_linkID) {
			trigger_error(mysqli_error());
			exit();
		}

		$this->_transactionStarted = false;	
	}
	
	function getLinkID() {
		return $this->_linkID;
	}
	
	function setLinkID($linkID) {
		$this->_linkID = $linkID;
	}
	
	function close() 
	{
		if($this->_linkID) {
			mysqli_close($this->_linkID);
		}
	}
	
	function selectDB($dbName) 
	{
		mysqli_select_db($this->_linkID,$dbName);
	}
	
	function _solveError($sql) 
	{
		$this->rollbackTransaction();
		if (mysqli_error($this->_linkID))
				trigger_error('Mysql error ('.mysqli_errno($this->_linkID).'): '.
								mysqli_error($this->_linkID)."\n".'MYSQL SERVER: '.
								mysqli_get_server_info($this->_linkID)."\n".$sql, E_USER_ERROR);
	}
	
	function query($sql, $start=0, $count=0, $order=null, $groupby=null)
	{			
		if ($groupby && strpos(strtolower($sql), 'group by') === false)
			$sql .= ' GROUP BY '.$groupby;
		if ($order && strpos(strtolower($sql), 'order by') === false)
			$sql .= ' ORDER BY '.$order;
		
		$nolimit = true;
		if ($start > 0 || $count > 0)
			$nolimit = (strpos(strtolower($sql), 'limit')===false ? true : false);
		if ($nolimit && $start==0 && $count>0) 
			$sql .= ' LIMIT '.$count;
		else 
		if ($nolimit && $start>0 && $count>0) 
			$sql .= ' LIMIT '.$start.','.$count;
		
		
		// execute query
		$this->_resultID = mysqli_query($this->_linkID,$sql);
		
		if (mysqli_error($this->_linkID))
			$this->_solveError($sql);
		
		$this->_lastID = mysqli_insert_id($this->_linkID);
		$this->_affectedRows = mysqli_affected_rows($this->_linkID);
		if($this->_resultID !== TRUE) 
		{
			$this->_numRows = mysqli_num_rows($this->_resultID);
		}
		return $this->_resultID;
	} 
	
	function numRows() {
		return $this->_numRows;
	}
	
	function getNumRows() {
		return $this->_numRows;
	}
	
	function affectedRows() {
		return $this->_affectedRows;
	}
	
	function getLastID() {
		return $this->_lastID;
	}
	
	function nextRecord() {
		if($this->_numRows) {
			$row = mysqli_fetch_array($this->_resultID);
			return $row;
		} else return null;
	}
	
	function getArray()
	{
		$a = array();
		while ($row = mysqli_fetch_array($this->_resultID)) {
			$a[] = $row;
		}
		return $a;
	}
	
	function getAssoc()
	{
		$a = array();
		while ($row = mysqli_fetch_assoc($this->_resultID)) {
			$a[] = $row;
		}
		return $a;
	}
	
	function getNumericArray()
	{
		$a = array();
		while ($row = mysqli_fetch_row($this->_resultID)) {
			$a[] = $row;
		}
		return $a;
	}
	
	function listAssoc()
	{
		$a = array();
		while ($row = mysqli_fetch_row($this->_resultID)) {
			$a[$row[0]] = $row[1];
		}
		return $a;
	}
	
	function getScalar()
	{
		if (mysqli_num_rows($this->_resultID)) {
			$a = mysqli_fetch_array($this->_resultID);
			return $a[0];
		}
		else
			return null;
	}
	
	function startTransaction()
	{
		if (!$this->_transactionStarted) {
			$this->_transactionStarted = true;
			if ((int)substr(mysqli_get_server_info($this->_linkID), 0, 1) >= 4) {
				$this->query('BEGIN');
			}
			$this->_queryBackup = array();
		}
	}
	
	function commitTransaction()
	{
		if ($this->_transactionStarted) {
			$this->_transactionStarted = false;
			if ((int)substr(mysqli_get_server_info($this->_linkID), 0, 1) >= 4) {
				$this->query('COMMIT');
			}
			$this->_queryBackup = array();
		}
	}
	
	function rollbackTransaction()
	{
		if ($this->_transactionStarted) {
			$this->_transactionStarted = false;
			if ((int)substr(mysqli_get_server_info($this->_linkID), 0, 1) >= 4) {
				$this->query('ROLLBACK');
			}
			$queries = '';
			foreach ($this->_queryBackup AS $qbItem) {
				$queries.= $qbItem.";\n";
			}
			$errorStr = '# Database Rollback performed on '.date('m.d.Y h:i:s a').
						"\n\n".
						"# MYSQL SERVER: ".mysqli_get_server_info($this->_linkID).
						"\n\n".
						(mysqli_error($this->_linkID) ? '# MYSQL ERROR ('.mysqli_errno($this->_linkID).') '.mysqli_error($this->_linkID)."\n\n" : '').
						"# QUERIES PERFORMED:\n\n".$queries."\n\n";
			$this->_queryBackup = array();
		}
	}
	
	function escape($string)
	{
		return mysqli_escape_string($this->_linkID,$string);
	}
}
?>