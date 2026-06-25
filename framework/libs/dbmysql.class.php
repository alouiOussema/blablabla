<?php
class DBMysql extends Object implements DB 
{
	public  $_linkID, $_resultID, $_transactionStarted, 
		$_lastID, $_affectedRows, $_numRows;
	
	function DBMysql($server = null, $user = null, $pass = null, $connect = true) 
	{
		if($connect) $this->connect($server, $user, $pass);
	}
	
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
	
	public function connect($server, $user, $pass) 
	{
		$this->_linkID = @mysql_connect($server, $user, $pass);
		
		if(!$this->_linkID) {
			trigger_error(mysql_error());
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
			mysql_close($this->_linkID);
		}
	}
	
	public function selectDB($dbName) 
	{
		mysql_select_db($dbName, $this->_linkID);
	}
	
	function _solveError($sql) 
	{
		$this->rollbackTransaction();
		if (mysql_error($this->_linkID))
				trigger_error('Mysql error ('.mysql_errno($this->_linkID).'): '.
								mysql_error($this->_linkID)."\n".'MYSQL SERVER: '.
								mysql_get_server_info($this->_linkID)."\n".$sql, E_USER_ERROR);
	}
	
	public function query($sql, $start=0, $count=0, $order=null, $groupby=null)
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
		$this->_resultID = mysql_query($sql, $this->_linkID);
		
		if (mysql_error($this->_linkID))
			$this->_solveError($sql);
		
		$this->_lastID = mysql_insert_id($this->_linkID);
		$this->_affectedRows = mysql_affected_rows($this->_linkID);
		if($this->_resultID !== TRUE) 
		{
			$this->_numRows = mysql_num_rows($this->_resultID);
		}
		return $this->_resultID;
	} 
	
	public function numRows() {
		return $this->_numRows;
	}
	
	function getNumRows() {
		return $this->_numRows;
	}
	
	function affectedRows() {
		return $this->_affectedRows;
	}
	
	public function getLastID() {
		return $this->_lastID;
	}
	
	public function nextRecord() {
		if($this->_numRows) {
			$row = mysql_fetch_array($this->_resultID);
			return $row;
		} else return null;
	}
	
	public function getArray()
	{
		$a = array();
		while ($row = mysql_fetch_array($this->_resultID)) {
			$a[] = $row;
		}
		return $a;
	}
	
	public function getAssoc()
	{
		$a = array();
		while ($row = mysql_fetch_assoc($this->_resultID)) {
			$a[] = $row;
		}
		return $a;
	}
	
	public function getNumericArray()
	{
		$a = array();
		while ($row = mysql_fetch_row($this->_resultID)) {
			$a[] = $row;
		}
		return $a;
	}
	
	public function listAssoc()
	{
		$a = array();
		while ($row = mysql_fetch_row($this->_resultID)) {
			$a[$row[0]] = $row[1];
		}
		return $a;
	}
	
	public function getScalar()
	{
		if (mysql_num_rows($this->_resultID)) {
			$a = mysql_fetch_array($this->_resultID);
			return $a[0];
		}
		else
			return null;
	}
	
	public function startTransaction()
	{
		if (!$this->_transactionStarted) {
			$this->_transactionStarted = true;
			if ((int)substr(mysql_get_server_info($this->_linkID), 0, 1) >= 4) {
				$this->query('BEGIN');
			}
			$this->_queryBackup = array();
		}
	}
	
	public function commitTransaction()
	{
		if ($this->_transactionStarted) {
			$this->_transactionStarted = false;
			if ((int)substr(mysql_get_server_info($this->_linkID), 0, 1) >= 4) {
				$this->query('COMMIT');
			}
			$this->_queryBackup = array();
		}
	}
	
	public function rollbackTransaction()
	{
		if ($this->_transactionStarted) {
			$this->_transactionStarted = false;
			if ((int)substr(mysql_get_server_info($this->_linkID), 0, 1) >= 4) {
				$this->query('ROLLBACK');
			}
			$queries = '';
			foreach ($this->_queryBackup AS $qbItem) {
				$queries.= $qbItem.";\n";
			}
			$errorStr = '# Database Rollback performed on '.date('m.d.Y h:i:s a').
						"\n\n".
						"# MYSQL SERVER: ".mysql_get_server_info($this->_linkID).
						"\n\n".
						(mysql_error($this->_linkID) ? '# MYSQL ERROR ('.mysql_errno($this->_linkID).') '.mysql_error($this->_linkID)."\n\n" : '').
						"# QUERIES PERFORMED:\n\n".$queries."\n\n";
			$this->_queryBackup = array();
		}
	}
	
	public function escape($string)
	{
		return mysql_escape_string($string);
	}
}
?>