<?php
interface DB 
{
	public function connect($server, $user, $pass);
	public function selectDB($dbName);
	public function query($sql) ;
	public function numRows();
	public function getLastID();
	public function nextRecord();
	public function getArray();
	public function getScalar();
	public function startTransaction();
	public function commitTransaction();
	public function rollbackTransaction();
	public function escape($string);
}
?>