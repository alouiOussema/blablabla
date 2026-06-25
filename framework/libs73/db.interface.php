<?php
class DB extends BaseObject 
{
	 function connect($server, $user, $pass){}
	 function selectDB($dbName){}
	 function query($sql) {}
	 function numRows(){}
	 function getLastID(){}
	 function nextRecord(){}
	 function getArray(){}
	 function getScalar(){}
	 function startTransaction(){}
	 function commitTransaction(){}
	 function rollbackTransaction(){}
	 function escape($string){}
}
?>