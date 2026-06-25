<?php
class IOStream extends Object 
{
	
	static public function resolve_file_exists($filename)
	{
		if (file_exists($filename))
		{
			$parts = explode('.',$filename);
			$ext = $parts[count($parts)-1];
			$filepart = substr($filename, 0, strlen($filename) - strlen($ext)-1);
			$filepart .= rand(100,999);
			$filename = $filepart.'.'.$ext;
			return resolve_file_exists($filename);
		}
		else
		{
			return $filename;
		}
	}
	
	static public function write_file($filename, $write_text, $mode = 'append')		## pass a filename and text to write, mode may be either "append" or "write"
	{
		clearstatcache();
		ignore_user_abort(true);		## prevent refresh from screwing up file operations
		if ($mode == 'write' || !is_file($filename))  $fopen_mode = 'w';
		else {
			$fopen_mode = 'a';
		}
		$fh = fopen($filename, $fopen_mode, true);
		if ($fh)
		{
			if (@flock($fh, LOCK_EX))
			{
				fwrite($fh, $write_text);
				fflush($fh);
				flock($fh, LOCK_UN);
			} else
			{
				trigger_error("Could not lock file '$filename'",E_USER_ERROR);
				fclose($fh);
				return false;
			}
			fclose($fh);
		} else
		{
			trigger_error("Could not open file '$filename'", E_USER_ERROR);
			return false;	
		}
		ignore_user_abort(false);
		return true;
	}
	
	static public function generateDownloadHeaders($filename, $real_file = false, $rename=false)
	{
		if ($real_file && file_exists($filename))
		{
			$size = filesize($filename);
		}
		if ($rename)
			$newfilename = $rename;
		else 
			$newfilename = $filename;
		header("Content-type: application/force-download"); 
		if ($real_file && $size) header("Content-Length: " . $size);
		header("Cache-Control: ");
		header("Pragma: ");
		header("Content-Disposition: attachment; filename=" . $newfilename);
	}
}
?>