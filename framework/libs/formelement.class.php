<?php
/**
 * Abstract class for form elements
 *
 */
class FormElement extends Object 
{
	public $field;
	public $label;
	public $model;
	public $options;
	public $controller;
	
	function FormElement(&$model, $field, $label, $options, $controller)
	{
		$this->model = &$model;
		$this->field = $field;
		$this->label = $label;
		$this->options = $options;
		$this->controller = $controller;
	}
	
	function display()
	{
		
	}
	
	function save()
	{
		$field = $this->field;
		$this->model->$field = $this->controller->getRequest($field);
		return true;
	}
}

class FormText extends FormElement 
{
	function display()
	{
		$field = $this->field;
		$ret = '<li>
			<label>'.$this->label.'</label> 
			<input type="text" name="'.$field.'" id="'.$field.'" value="'.$this->model->$field.'" '.$this->options['extra_html'].' />
		</li>';
		return $ret;
	}
}

class FormTextarea extends FormElement 
{
	function display()
	{
		$field = $this->field;
		$ret = '<li>
			<label>'.$this->label.'</label>
			<textarea id="'.$field.'" name="'.$field.'" id="'.$field.'" '.$this->options['extra_html'].'>'.$this->model->$field.'</textarea>
			</li>
			';
		return $ret;	
	}
}

class FormList extends FormElement 
{
	function display()
	{
		$field = $this->field;
		$ret = '
			<li>
			<label>'.$this->label.'</label>
			<select name="'.$this->field.'" id="'.$this->field.'">
		';
		foreach ($this->options['options'] as $key => $val)
		{
			$ret .= '<option value="'.$key.'" '.($key == $this->model->field ? "selected" : "").'>'.$val.'</option>';
		}
		$ret .= '</select></li>';
		return $ret;
	}
}

class FormHidden extends FormElement 
{
	function display()
	{
		$field = $this->field;
		$ret = '<input type="hidden" name="'.$this->field.'" value="'.$this->model->$field.'" id="'.$this->field.'" />';
		return $ret;
	}
}

class FormCheckbox extends FormElement 
{
	function display()
	{
		$field = $this->field;
		if ($this->options['type'] == "boolean")
		{
			$ret = '<li><label>'.$this->label.'</label><input type="hidden" name="'.$field.'" value="1" '.($this->model->$field ? "checked" : "").' /></li>';	
		}
		else if (is_array($this->options['values']))
		{
			$ret = '<li><label>'.$this->label.'</label>';
			foreach ($this->options['values'] as $key => $val)
			{
				$ret .= '<input type="checkbox" name="'.$field.'[]" value="'.$key.'" '.(in_array($key, $this->options['checked']) ? "checked" : "").' /> '.$val.' ';
			}
			$ret .= '</li>';
		}
		return $ret;
	}
}
?>