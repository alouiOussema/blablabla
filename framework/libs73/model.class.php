<?php

class Model extends BaseObject 
{
	var $table, $fields, $tableID;
	var $_isNext;
	var $db_find;

	/*function Model() {
		$this->table = "";
		$this->fields = array();
		
		$this->reset();
		if (!$this->table || !$this->tableID || empty($this->fields)) {
			$this->loadMetaData();
		}
	}*/
	 function __construct() {
		$this->table = "";
		$this->fields = array();
		
		$this->reset();
		if (!$this->table || !$this->tableID || empty($this->fields)) {
			$this->loadMetaData();
		}
	}
	function loadMetaData() {
		static $class_cache;
		$classname = get_class($this);
		if (is_array($class_cache) && in_array($classname, $class_cache)) {
			$this->table = $class_cache[$classname]['table'];
			$this->tableID = $class_cache[$classname]['tableID'];
			$this->fields = $class_cache[$classname]['fields'];
		} else {
			if (!$this->table) {
				usingClass("Inflector");
				$inflector = new Inflector();
				$this->table = strtolower($inflector->pluralize(get_class($this)));	
			}
			if (!$this->tableID) {
				$this->tableID = 'id';
			}
			$db = DBFactory::getInstance();
			$db->query("DESCRIBE ".$this->table);
			$fields = $db->getArray();
			foreach ($fields as $field) {
				array_push($this->fields, $field['Field']);
			}
			$class_cache[$classname]['table'] = $this->table;
			$class_cache[$classname]['tableID'] = $this->tableID;
			$class_cache[$classname]['fields'] = $this->fields;
		}
	}

	function get($id) {
		$db = DBFactory::getInstance();
		$db->query("SELECT * FROM {$this->table} WHERE {$this->tableID} = '$id' LIMIT 1");
		$row = $db->nextRecord();
		if(empty($row))
		{
			return null;
		}

		foreach($this->fields as $field) {
			$this->$field = stripslashes($row[$field]);
		} return 1;
	}

	function reset() {
		foreach($this->fields as $field) {
			$this->$field = null;
		}
	}

	function insert() {
		$db = DBFactory::getInstance();
		$sql = 'INSERT INTO '.$this->table;
		$fieldStr = '';
		$valueStr = '';

		foreach ($this->fields AS $field)
			if (isset($this->$field) && !is_null($this->$field)) {
				$fieldStr.= ",`".$field."`";
				$valueStr.= ",'".$db->escape($this->$field)."'";
			}

		$fieldStr = substr($fieldStr, 1);
		$valueStr = substr($valueStr, 1);

		$sql.= " (".$fieldStr.") VALUES (".$valueStr.")";
		
		if ($fieldStr) {
			$db->query($sql);
		}

		return $db->getLastID();
	}

	function update($id=null, $overwritefields=false)
	{
		$db = DBFactory::getInstance();
		/* @var $db TDB */

		if (!$id) {
			$id = $this->tableID;
			$id = $this->$id;
		}
		if (!$id) {
			trigger_error('Cannot update record in table '.$this->_tableName.' because an id has not been provided', E_USER_WARNING);
			return false;
		}

		$sql = 'UPDATE `'.$this->table.'` SET ';
		foreach ($this->fields AS $field) {
			if ((isset($this->$field) && !is_null($this->$field) && strlen($this->$field)) || $overwritefields)
				$sql.= '`'.$field.'` = "'. $db->escape($this->$field).'",';
		}

		$sql = substr($sql, 0, strlen($sql)-1);

		$sql.= ' WHERE `'.$this->tableID.'` = "'.$id.'" LIMIT 1';
		
		$db->query($sql);
		return $id;
	}

	function delete($id = null) {
		$db = DBFactory::getInstance();

		if(!$id) {
			$id = $this->tableID;
			$id = $this->$id;
		}
		if(!$id) {
			//trigger_error("Cannot delete record in table " . $this->table . " because id has not been provided");
			return null;
		}

		$sql = "DELETE FROM {$this->table} WHERE {$this->tableID} = '$id' LIMIT 1";
		$db->query($sql);
		return $id;
	}

	function idExists($id=null)
	{
		$db = DBMysql::getInstance();
		/* @var $db TDB */

		if (!$id) {
			$fieldID = $this->tableID;
			$id = $this->$fieldID;
		}

		if (!$id) return false;

		$sql = 'SELECT count(*) AS total FROM `'.$this->table.'` WHERE `'.$this->tableID.'` = "'.$db->escape($id).'"';
		
		$db->query($sql);
		$n = $db->getScalar();
		if ($n > 0)
			return true;
		else
			return false;
	}

	function save($id=null, $overwritefields=false)
	{
		if (!$id) {
			$fieldID = $this->tableID;
			$id = $this->$fieldID;
		}
		if (!$this->idExists($id))
			return $this->insert();
		else {
			$this->update($id, $overwritefields);
			return $id;
		}
	}

	function find($start = null, $count = null, $orderBy = null, $orderDir = null) {
		$this->_isNext = false;
		$this->db_find = DBFactory::getInstance();

		$sql = "SELECT * FROM {$this->table} WHERE 1 ";
		foreach($this->fields as $field)
		{
			if($field != $this->tableID && !is_null($this->$field))
				$sql .= "AND `$field` = '" . $this->db_find->escape($this->$field) . "'";
		}

		if($orderBy) $sql .= " ORDER BY $orderBy $orderDir";

		if($start && $count) $sql .= " LIMIT $start, $count";
		if($count && !$start) $sql .= " LIMIT $count";

		//echo $sql;
		$this->db_find->query($sql);
		if($this->db_find->numRows()) $this->_isNext = true;
	}

	function getArray($start = null, $count = null, $orderBy = null, $orderDir = null) {
		$db = DBFactory::getInstance();
		/* @var $db DB_Mysql */
		$sql = "SELECT * FROM {$this->table} WHERE 1 ";
		foreach($this->fields as $field)
		{
			if($field != $this->tableID && !is_null($this->$field))
				$sql .= "AND `$field` = '" . $db->escape($this->$field) . "'";
		}

		if($orderBy) $sql .= " ORDER BY $orderBy $orderDir";

		if($start && $count) $sql .= " LIMIT $start, $count";
		if($count && !$start) $sql .= " LIMIT $count";

		//echo $sql;
		$db->query($sql);
		$arr = array();

		while( $row = $db->nextRecord() ) $arr[] = $row;
		return $arr;
	}

	function nextRecord() {
		if(!$this->_isNext) return null;
		$row = $this->db_find->nextRecord();
		if(!$row) {
			$this->_isNext = false;
			return $this->_isNext;
		}

		foreach($this->fields as $field) {
			if(isset($row[$field]))	{
				$this->$field = stripslashes($row[$field]);
			}
		}
		return $this->_isNext;
	}

	function findFirst($orderBy = null, $orderDir = null) {
		$this->_isNext = false;
		$this->db_find = DBFactory::getInstance();

		$sql = "SELECT * FROM {$this->table} WHERE 1 ";
		foreach($this->fields as $field)
		{
			if($field != $this->tableID && !is_null($this->$field))
				$sql .= "AND `$field` = '" . $this->db_find->escape($this->$field) . "'";
		}


		if($orderBy) $sql .= " ORDER BY $orderBy $orderDir";

		$sql .= " LIMIT 1";

		$this->db_find->query($sql);
		if($this->db_find->numRows()) {
			$this->_isNext = true;
			$this->nextRecord();
		}
		return $this->_isNext;
	}


	function count() {
		$db = DBFactory::getInstance();
		$sql = "SELECT COUNT(*) FROM {$this->table} WHERE 1=1 ";

		foreach($this->fields as $field)
		{
			if($field != $this->tableID && !is_null($this->$field))
				$sql .= "AND `$field` = '" . $db->escape($this->$field) . "'";
		}

		$db->query($sql);
		$count = $db->getScalar();
		return $count;
	}
	
	function getCount() {
		return $this->count();
	}
	
	
	/**
	 * Populate BaseObject fields from assoc array
	 */
	function populate($row)
	{
		foreach ($this->fields AS $field) 
		{
			if(isset($row[$field]))	$this->$field = $row[$field];
		}
		
		$this->id = $row[$this->tableID];
	}
	
	/**
	 * Finds all items with same properties as data loaded in the dataBaseObject.
	 * Returns array of loaded data BaseObjects
	 *
	 */
	function findBaseObjects($start=0, $count=0, $orderBy=null) {
		$this->find($start, $count, $orderBy);
		$arr = array();
		foreach ($this->db_find->getArray() as $row)
		{
			$class = get_class($this);
			$obj = new $class();
			$obj->populate($row);
			$arr[] = $obj;
		}
		return $arr;
	}
	
	/**
	 * Empties table.. use with caution
	 *
	 */
	function truncate()
	{
		$db = DBFactory::getInstance();
		$sql = '
			TRUNCATE table '.$this->table.'
		';
		$db->query($sql);
	}
}
?>
