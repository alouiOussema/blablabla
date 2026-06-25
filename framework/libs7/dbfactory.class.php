<?php
class DBFactory extends Object 
{
	/**
	 * Currently only mysql implementation exists
	 *
	 * @return DBMysql
	 */
	static function &getInstance()
	{
		switch (C_DB_INTERFACE) {
			default:
				return DBMysql::getInstance();
				break;
		}
	}
}
?>