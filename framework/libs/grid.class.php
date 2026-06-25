<?php

define("C_TYPE_DATAOBJECT", 1);

define("C_TYPE_ARRAY", 2);



class Grid extends Object 

{

	### functional 

	public $dataProvider; // dataprovider -> can be a dataobject, or an array (for now)

	public $elements;      // array of elements -> title_name => element_name

	public $count = C_DEFAULT_COUNT;	   //rows per page

	public $totalcount;    // total number of elements returned by dataprovider

	public $cellModifiers;   // array of functions for processing a cell (array(element => array(function,global))) => global = true means it's from the global scope, false means that it is part of this class

	public $rowProcess;   // wraper function for row processing

	public $addedColumns; //added columns (array of array(name, url, text, image))

	public $checkbox; //base name for the checkbox -> concatenated with the id

	public $order;     //array of order statements

	public $editfield; //special column for editing -> url reused for generating 'add' button

	public $deletefield; //special column for deleting -> javascript confirmation added automaticly

	public $surpressaddfield=false; //surpress the add button

	public $input_prefix = "inp_"; //for makeInput function

	

	public $shown_ids = array(); // we put all shown ids here

	public $navProcess; //

	public $delegate="getArray"; //function called on data provider (case C_TYPE_DATAOBJECT) to retreive rows

	public $conditions = array(); //array of conditions 

	

	public $emptyMessage =C_NOITEMS_MESSAGE; //message to display if no rows are retreived

	public $confirmationMessage = "Confirm deletion"; //message to display in delete confirmation alert

	

	### look & feel

	public $width="100%"; //table width

	public $align="center"; //default align

	

	public $_lastRowCount=0; // internal use - for td css

	public $_lastRowCount2 = 0; //for rows css

	public $start;

	public $links;

	

	########## Constructor ##########

	function Grid($dataProvider)

	{

		$this->dataProvider = $dataProvider;

		$this->_getElements();

		$this->setElements();

		$this->setDelegate("getArray");

		$control = ControlVars::getInstance();

		if ($control->getRequest("_ordby") && in_array($control->getRequest("_ordby"), array_values($this->elements)))

		{

			$strOrder = $control->getRequest("_ordby");

			if ($control->getRequest("_dir"))

			{

				$strOrder .= ' '.$control->getRequest("_dir");

			}

			$this->addOrder($strOrder);

		}

	}

	

	########## Setters ##########

	

	/**

	 * Sets the wrappers for row, title and nav 

	 *

	 * @param function_pointer $rowProcess

	 * @param function_pointer $titleProcess

	 * @param function_pointer $navProcess

	 */

	function setElements($rowProcess=null, $titleProcess=null, $navProcess=null)

	{

		$this->rowProcess = $rowProcess ? $rowProcess : "_defaultrowProcess";

		$this->titleProcess = $titleProcess ? $titleProcess : "_defaulttitleProcess";

		$this->navProcess = $navProcess ? $navProcess : "_defaultnavProcess";

	}

	

	/**

	 * Set the fields array

	 *

	 * @param array(title => field) $fields

	 */

	function setFields($fields)

	{

		$this->elements = $fields;

	}

	

	

	/**

	 * Add a column to the grid

	 *

	 * @param string $name - the name of the column- we use this only for reference

	 * @param string $url	 - where the link will point

	 * @param string $text - text to put in the column

	 * @param string $image - image to put in the column

	 * @param function_pointer $modifier -  wrapper function for this column - the function will receive the row array as a parameter

	 * @param boolean $modifierGlobal - this tells if modifier function is in global scope or a part of this class 

	 * @param array $addFields - fields to add to the generated url , besides the id 

	 */

	function addColumn($name,$url, $text, $image="", $modifier="", $modifierGlobal=false, $addFields =  null, $extra_html="")

	{

		$this->addedColumns[$name] = array(

								"url"	 		=>	$url, 

								"text"	 		=>	$text, 

								"image" 		=>	$image,

								"modifier"		=>	$modifier,

								"modifierGlobal"	=>	$modifierGlobal,

								"addedFields"		=>	$addFields,

								"extra_html"		=> 	$extra_html

						     );

	}

	

	/**

	 * Set the number of rows to display per page

	 *

	 * @param int $count

	 */

	function setCount($count)

	{

		$this->count = $count;

	}

	

	/**

	 * Set the function to call in order to retreive the rows in case of C_TYPE_DATAOBJECT

	 *

	 * @param function_pointer $delegate

	 */

	function setDelegate($delegate)

	{

		$this->delegate = $delegate;

	}

	

	/**

	 * Add an order statement to the query

	 *

	 * @param string $order

	 */

	function addOrder($order)

	{

		$this->order[] = $order;

	}

	

	/**

	 * Sets conditions...

	 *

	 * @param string $conditions

	 */

	function addCondition($condition)

	{

		$this->conditions[] = $condition;

	}

	

	/**

	 * Adds a link on each row of the specified column

	 *

	 * @param string$field

	 * @param string$link

	 * @param  array $prepend_fields - without id which is added automaticly

	 */

	function addColumnLink($field, $link, $prepend_fields = array())

	{

		$this->links[$field] =  array("link" => $link,  "prepend_fields" => $prepend_fields);

	}

	

	function _getConditions()

	{

		$str = ' WHERE 1=1 ';

		if (is_array($this->conditions))

		{

			foreach ($this->conditions as $condition)

			{

				$str .= ' AND '.$condition.' ';

			}

		}

		return $str;

	}

	

	/**

	 * Set the message to display if no items are found

	 *

	 * @param string $message

	 */

	function setEmptyMessage($message)

	{

		$this->emptyMessage = $message;

	}

	

	/**

	 * Surpress the add field

	 *

	 */

	function surpressAdd()

	{

		$this->surpressaddfield = true;

	}

	

	/**

	 * Returns shown ids

	 *

	 * @return array

	 */

	function getShownIds()

	{

		return $this->shown_ids;

	}

	

	/**

	 * Add a checkbox column

	 *

	 * @param string $basename - this will be the basename each checkbox (each checkbox will have the id and the name formed by concatenating the basename with the id of the element)

	 * @param string formname - the form that wraps the table - used for referencing all the checkboxes

	 */

	function addCheckBox($basename, $formname, $value="1")

	{

		$this->checkbox = array(

			"basename"	=>	$basename,

			"formname"	=>	$formname,

			"value"		=>	$value

		);

	}

	

	/**

	 * Sets the default table alignement

	 *

	 * @param string $align

	 */

	function setAlign($align="center")

	{

		$this->align = $align;

	}

	

	function setWidth($width="100%")

	{

		$this->width = $width;

	}

	

	/**

	 * Sets a modifier function for an element

	 *

	 * Note: the function will always receive in the first parameter the id of the 

	 * data object, and in the second param the element specified in $element. 

	 * the $extra_params comes in third

	 * 

	 * @param string $element

	 * @param function_pointer $modifier

	 * @param boolean $global

	 */

	function addModifier($element, $modifier, $global = false, $extra_params = null)

	{

		$this->cellModifiers[$element] = array(

			$modifier, 

			$global,

			$extra_params

		);

	}

	

	/**

	 * Adds a special column for editing an element - the same url will be used for adding

	 *

	 * @param string $url // url for editing

	 * @param string $text //text to display 

	 * @param string $image //image to display

	 * @param string $addtext //text to display in the add link

	 */

	function addEditField($url, $text, $image, $addtext="Add", $addimage="")

	{

		$this->editfield = array(

			"url"			=>	$url,

			"text"			=>	$text,

			"image"		=>	$image,

			"addtext"		=>	$addtext,

			"addimage"	=>	$addimage

		);

	}

	

	/**

	 * Adds a special column for deleting 

	 *

	 * @param string $url

	 * @param string $text

	 * @param string $image

	 * @param string $confirmtext // confirmation alert text

	 */

	function addDeleteField($url, $text, $image, $confirmtext)

	{

		$this->deletefield = array(

			"url"		=>	$url,

			"text"		=>	$text,

			"image"	=>	$image,

			"confirmtext"	=>	$confirmtext

		);

		$this->confirmationMessage = $confirmtext;

	}

	

	########## Do The Do ##########

	function compile()

	{

		$control = ControlVars::getInstance();

		$str = "";

		if (count($this->checkbox) > 0)

		{

			$str .= $this->_generateCheckboxJS();

		}

		$str  .= $this->_generateDefaultTableHead();

		

		$str .= $this->_defaultTitleProcess();

		switch ($this->_getType())

		{

			case C_TYPE_DATAOBJECT:

				$rows = $this->_getRowsDO();

				break;

				

			case C_TYPE_ARRAY:

				$rows = $this->_getRowsArray();

				break;

				

			default:

				trigger_error("Error: could not determine type of dataprovider");

				break;	

		}

		

		$rowwrapper = $this->rowProcess;



		if ($this->totalcount == 0)

		{

			$str .= $this->_displayNoItemsMessage();

		}

		foreach ($rows as $row)

		{

			$str .= $this->$rowwrapper($row);

		}

		if (count($rows) < $this->count)

		{

			for($i=count($rows); $i<$this->count; $i++)

			{

				$str .= $this->$rowwrapper(array(), true);

			}

		}

		

		$cssclass = $this->_getAlternativeCssClass();

		$rcssclass = $this->_getAlternativeTRCssClass();

		if ($this->totalcount > $this->count)

		{

			$str .= '<tr class="'.$rcssclass.'">'."\n";

			$str .= '<td align="'.$this->align.'" colspan="'.$this->_getColspan().'" class="'.$cssclass.'">'.$this->generatePageSelector($this->start, $this->count, $this->totalcount, $control, "_start").'</td>'."\n";

			$str .= '</tr>'."\n";

		}

		

		$cssclass = $this->_getAlternativeCssClass();

		$rcssclass = $this->_getAlternativeTRCssClass();

		if (is_array($this->editfield) && !empty($this->editfield) && !$this->surpressaddfield)

		{

			$str .= '<tr class="'.$rcssclass.'">'."\n";

			$str .= '<td align="'.$this->align.'" colspan='.$this->_getColspan().'  class="'.$cssclass.'">'.$this->_makeAddField().'</td>'."\n";

			$str .= '</tr>'."\n";

		}

		$str .= $this->_generateDefaultTableBottom();

		return $str;

	}

	

	

	##############################

	

	

	########## Data Providers ##########

	function _getRowsDO()

	{

		$control = ControlVars::getInstance();

		$this->start = $control->getRequest("_start") ? $control->getRequest("_start") : "0";

		if (!is_array($this->order))

		{

			$this->order = array();

		}

		$orderStr = implode(",", $this->order);

		if (empty($orderStr))

		{

			$orderStr = $this->dataProvider->tableID;

		}

		if ($this->delegate == "getArray")

		{

			$rows = $this->dataProvider->getArray($this->start, $this->count, $orderStr);

			$this->totalcount = $this->dataProvider->getCount();

		}

		else 

		{

			$method = $this->delegate;

			

			$rows = $this->dataProvider->$method($this->start, $this->count, $orderStr, $this->totalcount, $this->_getConditions());

		}

		return $rows;

	}

	

	function _getRowsArray()

	{

		//todo...

	}

	

	function _getType()

	{

		if ($this->dataProvider instanceof Model)

		{

			return C_TYPE_DATAOBJECT;	

		}

		else if(is_array($this->dataProvider))

		{

			return C_TYPE_ARRAY;

		}

		else 

		{

			trigger_error("Error: unsupported dataprovider type in Grid");

		}

	}

	

	########## Private hard working methods .. ##########

	function _generateDefaultTableHead()

	{

		$str = $this->generateDefaultCss();

		$str .= '

			<table class="tableMain" cellpadding=0 cellspacing=0 width='.$this->width.' >

		';

		

		return $str;

	}

	

	function _generateDefaultTableBottom()

	{

		$str = '</table>';

		return $str;

	}

	

	function _defaultrowProcess($row, $empty_row=false)

	{

		array_push($this->shown_ids, $row[$this->_getIdField()]);

		$cssclass = $this->_getAlternativeCssClass();

		$rcssclass = $this->_getAlternativeTRCssClass();

		$str = '

			<tr class="'.$rcssclass.'">

		';

		

		if (is_array($this->checkbox) && !empty($this->checkbox) && !$empty_row)

		{

			$str .= '<td align="'.$this->align.'"  class="'.$cssclass.'">'.$this->_makeCheckBoxField($row[$this->_getIdField()]).'</td>';

		}

		else if (is_array($this->checkbox) && !empty($this->checkbox) && $empty_row)

		{

			$str .= '<td align="'.$this->align.'"  class="'.$cssclass.'">&nbsp;</td>';

		}

		

		///CORE

		foreach ($this->elements as $name => $element)

		{

			if (is_array($this->cellModifiers[$element]) && !empty($row))

			{

				$method = $this->cellModifiers[$element][0];

				if ($this->cellModifiers[$element][1])

				{

					$cell = $method($row[$this->_getIdField()], $row[$element], $this->cellModifiers[$element][2]);

				}

				else 

				{

					$cell = $this->$method($row[$this->_getIdField()], $row[$element], $this->cellModifiers[$element][2]);

				}

			}

			else if(is_array($this->links[$element]) && !empty($this->links[$element]))

			{

				$cell = '<a href="'.$this->links[$element]['link'].'&'.$this->_getIdField().'='.$row[$this->_getIdField()];

				if (is_array($this->links[$element]['prepend_fields']))

				{

					foreach ($this->links[$element]['prepend_fields'] as $field)

					{

						$cell .= '&'.$field.'='.$row[$field];

					}

				}

				$cell.= '">'.$row[$element].'</a>';

			}

			else 

			{

				$cell = $row[$element];

			}

			if (!$cell)

			{

				$cell = "&nbsp;";

			}

			$str .= '<td align="'.$this->align.'" class="'.$cssclass.'">'.$cell.'</td>';

		}

		////CORE

		if (count($this->addedColumns) > 0)

		{

			foreach ($this->addedColumns as $name=>$column)

			{

				if (!$empty_row)

				{	

					$str .= '<td align="'.$this->align.'"  class="'.$cssclass.'">';

					if ($column['modifier'])

					{

						$method = $column['modifier'];

						if($method=="makeYesNo")

						{

									$texttmp=$column['text'];

							

									if($row[$texttmp]==0)

									{

										$item ="<img src=".$column['modifierGlobal'].">";

									}

									else

									{

									$item ="<img src=".$column['image'].">";

									

								

									}

									

						}

						else

						{	

								if ($column['modifierGlobal'])

								{

									$item = $method($row);

								}

								else 

								{

									$item = $this->$method($row);

								}

						}

						if ($column["url"])

						{

							if (is_array($column['addedFields']))

							{

								foreach ($column['addedFields'] as $field)

								{

									$prepend .= "&".$field."=".$row[$field];

								}

							}

							$item = '<a href="'.$column['url'].'&'.$this->_getIdField().'='.$row[$this->_getIdField()].$prepend.'" class="grida" '.$column['extra_html'].'>'.$item.'</a>';

						}

					}

					else 

					{

						$addedFields = array();

						if (is_array($column['addedFields']))

						{

							foreach ($column['addedFields'] as $field)

							{

								array_push($addedFields, 

									array(

										"name"	=> $field,

										"value"	=> $row[$field]

									)

								);

							}

						}

						$item = $this->_makeColumnField($name, $row[$this->_getIdField()], $addedFields);

					}

					

					$str .= $item;

					$str .= '</td>';

				}

				else 

				{

					$str .= '<td align="'.$this->align.'" class="'.$cssclass.'">&nbsp;</td>';

				}

			}

		}

		

		if (is_array($this->editfield) && !empty($this->editfield))

		{

			if (!$empty_row)

			{

				$str .= '<td align="'.$this->align.'"  class="'.$cssclass.'">'.$this->_makeEditField($row[$this->_getIdField()]).'</td>';

			}

			else 

			{

				$str .= '<td align="'.$this->align.'" class="'.$cssclass.'">&nbsp;</td>';

			}

		}

		if (is_array($this->deletefield) && !empty($this->deletefield))

		{

			if (!$empty_row)

			{

				$str .= '<td align="'.$this->align.'"  class="'.$cssclass.'">'.$this->_makeDeleteField($row[$this->_getIdField()]).'</td>';

			}

			else 

			{

				$str .= '<td align="'.$this->align.'" class="'.$cssclass.'">&nbsp;</td>';

			}

		}

		

		$str .= '</tr>';

		return $str;

	}

	

	function _defaultTitleProcess()

	{

		if (count($this->checkbox) > 0)

		{

			$str = '<th><input type="checkbox" name="'.$this->checkbox['basename'].'_main" id="'.$this->checkbox['basename'].'_main" onclick="grid'.$this->checkbox['basename'].'_checkall()"></th>' ;

		}

		foreach ($this->elements as $name=>$element)

		{

			$str .= '<th class="">'."\n";

			$str .= '<a href="'.$this->_makeHeadUrl($element).'" class="">'.$name.'</a>'."\n";

			$str .= '</th>'."\n";

		}

		

		if (is_array($this->addedColumns))

		{

			foreach ($this->addedColumns as $name => $column)

			{

				

				$head = $name ? $name : "&nbsp;";

				$str .= '<th  class="gridheader">'.$head.'</th>'."\n";

			}

		}

		

		if (is_array($this->editfield) && !empty($this->editfield))

		{

			$str .= '<th>&nbsp;</th>';

		}

		if (is_array($this->deletefield) && !empty($this->deletefield))

		{

			$str .= '<th>&nbsp;</th>';

		}

		

		

		

		return $str;

	}

	

	function _makeHeadUrl($element)

	{

		$control = ControlVars::getInstance();

		$retUrl = Dispatcher::getPageUrl($control->getRequest(REQUEST), OP.'='.$control->getRequest(OP));

		foreach ($_GET as $key=>$val)

		{

			if ($key != REQUEST && $key != OP && $key != '_start' && $key != '_ordby' && $key != '_dir')

			{

				$retUrl .= '&'.urlencode($key).'='.urlencode($val);

			}

		}

		foreach ($_POST as $key=>$val)

		{

			if ($key != REQUEST && $key != OP && $key != '_start' && $key != '_ordby' && $key != '_dir')

			{

				$retUrl .= '&'.urlencode($key).'='.urlencode($val);

			}

		}

		$retUrl .= '&_start='.$control->getRequest("_start");

		if ($control->getRequest("_ordby") == $element)

		{

			$retUrl .= '&_ordby='.$element;

			$retUrl .= '&_dir='.($control->getRequest("_dir") == "asc" || $control->getRequest("_dir") == "" ? "desc" : "asc");

		}

		else 

		{

			$retUrl .= '&_ordby='.$element;

			$retUrl .= '&_dir=asc';

		}

		return $retUrl;

	}

	

	function _getIdField()

	{

		if ($this->_getType() == C_TYPE_DATAOBJECT)

		{

			return $this->dataProvider->tableID;

		}

		else 

		{

			//TODO..

		}

	}

	

	

	function _makeEditField($id=null)

	{

		if ($this->editfield['image'])

		{

			$str = '

				<a href="'.$this->editfield["url"].'&'.$this->_getIdField().'='.$id.'" class="grida" alt="'.$this->editfield['text'].'"><img src="'.$this->editfield['image'].'" border=0 align="middle" style="display:inline"></a>

			';

		}

		else 

		{

			$str = '

				<a href="'.$this->editfield["url"].'&'.$this->_getIdField().'='.$id.'" class="grida">'.$this->editfield['text'].'</a>

			';	

		}

		return $str;

	}

	

	function _makeDeleteField($id)

	{

		if ($this->deletefield['image'])

		{

			$str = '

				<a href="'.$this->deletefield['url'].'&'.$this->_getIdField().'='.$id.'" class="grida" alt="'.$this->deletefield['text'].'" onclick="return confirm(\''.$this->confirmationMessage.'\')"><img src="'.$this->deletefield['image'].'" border=0 align="middle" style="display:inline"></a>

			';

		}

		else 

		{

			$str = '

				<a href="'.$this->deletefield['url'].'&'.$this->_getIdField().'='.$id.'" class="grida" alt="'.$this->deletefield['text'].'" onclick="return confirm(\''.$this->confirmationMessage.'\')">'.$this->deletefield['text'].'</a>

			';

		}

		return $str;

	}

	

	function _makeAddField()

	{

		if ($this->editfield["addimage"])

		{

			$str = '

				<a href="'.$this->editfield["url"].'" class="grida" alt="'.$this->editfield['addtext'].'"><img src="'.$this->editfield['addimage'].'" border=0 align="middle" style="display:inline"></a>

			';

		}

		else if ($this->editfield['addtext'])

		{

			$str = '

				<a href="'.$this->editfield["url"].'" class="grida" alt="'.$this->editfield['addtext'].'">'.$this->editfield['addtext'].'</a>

			';

		}

		else 

		{

			$str = $this->_makeEditField();

		}

		return $str;

	}

	

	function _makeCheckBoxField($id)

	{

		return '<input type="checkbox" name="'.$this->checkbox['basename'].'_'.$id.'" id="'.$this->checkbox['basename'].'_'.$id.'" value="'.$this->checkbox['value'].'">';

	}

	

	function _makeColumnField($column_name, $id, $addedFields)

	{

		$str = "";

		$column = $this->addedColumns[$column_name];

		if ($column['url'])

		{

			foreach ($addedFields as $addedField)

			{

				$prepend .= "&".$addedField['name']."=".$addedField['value'];

			}

			$str = '<a href="'.$column['url'].'&'.$this->_getIdField().'='.$id.$prepend.'" class="grida" alt="'.$column['text'].'" '.$column['extra_html'].'>';

		}

		if ($column['image'])

		{

			$str .= '<img src="'.$column['image'].'" align="middle" border=0 style="display:inline">';

		}

		else 

		{

			$str .= $column['text'];

		}

		if ($column['url'])

		{

			$str .= '</a>';

		}

		return $str;

	}

	

	function _getColspan()

	{

		$colspan = (count($this->checkbox) > 0 ? 1 : 0) + count($this->elements) + count($this->addedColumns) + (is_array($this->editfield) ? 1 : 0) + (is_array($this->deletefield) ? 1 : 0);

		return $colspan;

	}

	

	function _displayNoItemsMessage()

	{

		$colspan = $this->_getColspan();

		$str = '

			<tr class="'.$this->_getAlternativeTRCssClass().'">

				<td colspan='.$colspan.' align="'.$this->align.'">'.$this->emptyMessage.'</td>

			</tr>

		';

		return $str;

	}

	

	function _dummy($obj)

	{

		return $obj;

	}

	

	function _getElements()

	{

		if ($this->_getType() == C_TYPE_DATAOBJECT)

		{

			foreach ($this->dataProvider->fields as $field)

			{

				$this->elements[$field] = $field;

			}

			

		}

	}

	

	function generatePageSelector($start, $perpage, $total, &$controlVars, $addpath='', $startVar='_start')

	{

		$returStr = "";

		

		$firstText = "&laquo; &laquo;";

		$nextPageText = "&raquo";

		$previousPageText = "&laquo";

		$lastPageText = "&raquo; &raquo;";

		$showingPageText = "Page";

		

		$ignores = array("_start", "PHPSESSID");

		

		/* @var $controlVars ControlVars */

		$addpath .= $controlVars->getQueryString($ignores);

		

		$start   = (int)$start;

		$perpage = (int)$perpage;

		if (!$perpage)

			$perpage = C_DEFAULT_COUNT;

		

		$totalPages  = (int)($total / $perpage) + ((int)($total / $perpage)<($total / $perpage) ? 1 : 0);

		$currentPage = (int)($start / $perpage) + 1;

		$lastPage    = ($totalPages - 1) * $perpage;

		if ($start - $perpage >= 0)

			$previousPage = $start - $perpage;

		else 

			$previousPage = 0;

		

		if ($start < $total - $perpage)

			$nextPage = $start + $perpage;

		if ($start > $lastPage)

			$start = $lastPage;

			

		$returStr = '';

		if ($start > 0)

			$returStr.=   '<span class="grida"><a href="'.$controlVars->getURL(C_URL_MAINPAGE.'?'.$addpath.'&'.$startVar.'=0').'" class="grida">'.$firstText.'</a> '.

						'| <a  class="grida" href="'.$controlVars->getURL(C_URL_MAINPAGE.'?'.$addpath.'&'.$startVar.'='.$previousPage).'" >'.$previousPageText.'</a> |</span>';

		else 

			$returStr.= '<span class="grida"><a href="#"  class="grida" style="color:lightgray;">'.$firstText.'</a> | <a href="#"  class="grida" style="color:lightgray;">'.$previousPageText.'</a> |</span>';



		$returStr.= ' <span  class="grida">'.$showingPageText.' '.$currentPage.'/'.$totalPages.'</span> ';

			

		if ($start < $total - $perpage) 

			$returStr.= '<span class="grida">| <a class="grida" href="'.$controlVars->getURL(C_URL_MAINPAGE.'?'.$addpath.'&'.$startVar.'='.$nextPage).'" >'.$nextPageText.'</a> '.

						'| <a  class="grida" href="'.$controlVars->getURL(C_URL_MAINPAGE.'?'.$addpath.'&'.$startVar.'='.$lastPage).'" >'.$lastPageText.'</a></span>';

		else

			$returStr.= '<span class="grida">| <a class="grida" href="#" style="color:lightgray;">'.$nextPageText.'</a> '.

						'| <a class="grida" href="#" style="color:lightgray;" >'.$lastPageText.'</a></span>';

		

		$str="<script language=\"javascript\">

		function changepage() {



	window.location=document.getElementById('pagefrm').value;



	

	}</script>";			

			$str.='	<select name="pagefrm"   id="pagefrm" onchange="changepage();" >';

				for($i=1 ; $i <= $totalPages; $i++)

				 {

				 $pageto = $i * $perpage-$perpage;

				  if ($i == $currentPage)

				  {

				   $str .= '<option value="'.$controlVars->getURL(C_URL_MAINPAGE.'?'.$addpath.'&'.$startVar.'='.$pageto).'"  selected>'.$i.' </option> ';

				  }

				  else 

				  {

				   $str .= '<option value="'.$controlVars->getURL(C_URL_MAINPAGE.'?'.$addpath.'&'.$startVar.'='.$pageto).'"  >'.$i.' </option> ';

				   

				  }

				  

				 }

				 $returStr.=$str;		

					//	$totalPages

		return $returStr;

	}

	

	function generateDefaultCss() 

	{

		if (ONTHEME)

		{

			$retStr = '

			<style type="text/css">'."\n".'

				table.tableMain {

					border-right-style:solid;

					border-right-width: 1px;

					border-right-color: #cccccc;

					border-bottom-style:solid;

					border-bottom-width: 1px;

					border-bottom-color: #cccccc;

				}

				table.tableMain.td {

					border-bottom: 1px solid #e5e5e5;

					padding: 4px;

				}

				table.tableMain th a:link, table.adminlist th a:visited {

					color: #c64934;

					font-weight:600;

					text-decoration: none;

				}

				table.tableMain th a:hover {

					text-decoration: underline;

				}

				table.tableMain tr.row0 {

					background-color: #F9F9F9;

				}

				table.tableMain tr.row1 {

					background-color: #FFF;

				}	

				table.tableMain td {

					border-style: none;

					border-bottom: 1px solid #e5e5e5;

					padding: 4px;

					font-size:11px;

					color: #000;

				}

				table.tableMain tr.row0:hover {

					background-color: #f1f1f1;

				}

				table.tableMain tr.row1:hover {

					background-color: #f1f1f1;

				}		

				

				table.tableMain th {

					margin: 0px;

					padding: 6px 4px 2px 4px;

					height: 25px;

					background: url(images/backgroundon.jpg);

					background-repeat: repeat;

					font-size: 11px;

					color: #000;

				}

				

				table.tableMain th a,.grida  {

					color: #C64934;

					text-decoration: none;

				}

				

				td.gridltyellow'."\n".'

				{'."\n".'

					background-color: #F9F9F9;'."\n".'

					font-family: verdana, arial, helvetica, sans-serif;'."\n".'

					font-size: 12px;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				td.gridltblue'."\n".'

				{'."\n".'

					background-color: #FFFFFF;'."\n".'

					font-family: verdana, arial, helvetica, sans-serif;'."\n".'

					font-size: 12px;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				td.gridheader {'."\n".'

					font-weight: bold;'."\n".'

					background-color: #BEC8DA;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				td.gridpageSelector {'."\n".'

					background-color: #FBFBF2;'."\n".'

					font-family: verdana, arial, helvetica, sans-serif;'."\n".'

					font-size: 12px;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				

			</style>'."\n".''."\n".'

			';

		} else {

			$retStr = '

			<style type="text/css">'."\n".'

				table.tableMain {

					border-right-style:solid;

					border-right-width: 1px;

					border-right-color: #cccccc;

					border-bottom-style:solid;

					border-bottom-width: 1px;

					border-bottom-color: #cccccc;

				}

				table.tableMain.td {

					border-bottom: 1px solid #e5e5e5;

					padding: 4px;

				}

				table.tableMain th a:link, table.adminlist th a:visited {

					color:#09c;

					font-weight:600;

					text-decoration: none;

				}

				table.tableMain th a:hover {

					text-decoration: underline;

				}

				table.tableMain tr.row0 {

					background-color: #F9F9F9;

				}

				table.tableMain tr.row1 {

					background-color: #FFF;

				}	

				table.tableMain td {

					border-style: none;

					border-bottom: 1px solid #e5e5e5;

					padding: 4px;

					font-size:11px;

					

				}

				table.tableMain tr.row0:hover {

					background-color: #f1f1f1;

				}

				table.tableMain tr.row1:hover {

					background-color: #f1f1f1;

				}		

				

				table.tableMain th {

					margin: 0px;

					padding: 6px 4px 2px 4px;

					height: 25px;

					background: url(images/backgroundon.jpg);

					background-repeat: repeat;

					font-size: 11px;

					color: #000;

				}

				

				table.tableMain th a,.grida  {

					color: #C64934;

					text-decoration: none;

				}

				

				td.gridltyellow'."\n".'

				{'."\n".'

					background-color: #F9F9F9;'."\n".'

					font-family: verdana, arial, helvetica, sans-serif;'."\n".'

					font-size: 12px;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				td.gridltblue'."\n".'

				{'."\n".'

					background-color: #FFFFFF;'."\n".'

					font-family: verdana, arial, helvetica, sans-serif;'."\n".'

					font-size: 12px;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				td.gridheader {'."\n".'

					font-weight: bold;'."\n".'

					background-color: #BEC8DA;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				td.gridpageSelector {'."\n".'

					background-color: #FBFBF2;'."\n".'

					font-family: verdana, arial, helvetica, sans-serif;'."\n".'

					font-size: 12px;'."\n".'

					height: auto;'."\n".'

					padding: 7px;'."\n".'

				}'."\n".'

				'."\n".'

				

			</style>'."\n".''."\n".'

			';

		}

		return $retStr;

	}

	

	function _generateCheckboxJS()

	{

		$script = '

			<script language="javascript">

			function grid'.$this->checkbox['basename'].'_checkall() {

				if (document.getElementById("'.$this->checkbox['basename'].'_main").checked)

					val = true;

				else 

					val = false;

				var f = document.'.$this->checkbox['formname'].';

				

				for(i=0; i < f.elements.length; i++) {

					if (f.elements[i].type=="checkbox" && /^'.$this->checkbox['basename'].'[\_]([0-9]+)/.test(f.elements[i].id)) {

						f.elements[i].checked=val;

					} 

				}

			}

			</script>

		';

		return $script;

	}

	

	function _getAlternativeCssClass()

	{

		$classes = array(

			"gridltyellow", "gridltblue"

		);

		return "";

		return $classes[$this->_lastRowCount++ %2];

	}

	

	function _getAlternativeTRCssClass()

	{

		$classes = array(

			"row0", "row1"

		);

		return $classes[$this->_lastRowCount2++ %2];

	}

	

	function makeInput($id, $value, $extra_params)

	{

		

		return '<input type="text" name="'.$this->input_prefix.$extra_params.$id.'" value="'.$value.'">';

	}

}



?>