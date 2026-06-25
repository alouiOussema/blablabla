<?php
require_once(C_PATH_FRAMEWORK.'thirdparty/ExcelReader/reader.php');
require_once(C_PATH_FRAMEWORK.'thirdparty/ExcelReader/oleread.inc');

class Spreadsheet_Excel_Reader_Factory extends Object 
{
	
	/**
	 * Returns an instance of Spreadsheet_Excel_Reader
	 *
	 * @return Spreadsheet_Excel_Reader
	 */
	static function getInstance() {	
		return new Spreadsheet_Excel_Reader();	
	}
}
?>