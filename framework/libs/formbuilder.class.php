<?php
usingClass('FormBuilder');
/**
 * Helper class to build standard forms 
 *
 */
class FormBuilder extends Object 
{
	public $controller;
	public $form_name;
	public $form_fields;
	public $form_name;
	public $send_method;
	public $enc_type;
	public $model;
	public $fields;
	public $submit_button_text;
	public $second_button_text;
	public $second_button_action;
	
	function FormBuilder($controller, $form_name, $method="post", $enc_type = 'multipart/form-data')
	{
		$this->controller = $controller;
		$this->form_name = $form_name;
		$this->send_method = $method;
		$this->enc_type = $enc_type;
		$this->fields = array();
		$this->submit_button_text = 'Envoyer';
	}
	
	/**
	 * Set the model object to edit
	 *
	 * @param Model $model
	 */
	function setModel(&$model)
	{
		$this->model = &$model;
	}
	
	/**
	 * Set the text on the submit button
	 *
	 * @param string $text
	 */
	function setSubmitText($text)
	{
		$this->submit_button_text = $text;
	}
	
	/**
	 * Add a field to the form
	 *
	 * @param string $field nameof the field, same as Model field name 
	 * @param string$type  name of the edit control class for this field
	 * @param string $label  label to appear beside the element 
	 * @param array$options array with options to pass  to the edit control
	 */
	function addField($field,$type,  $label, $options = array())
	{
		$this->fields[] = array('field' => $field, "type" => $type, "label" => $label, "options" => $options);
	}
	
	/**
	 * Add a second button near the submit button
	 *
	 * @param string $text - text to appear  on the button
	 * @param string $action - js action  to perform when it's clicked
	 */
	function addSecondButton($text, $action)
	{
		$this->second_button_text = $text;
		$this->second_button_action = $action;
	}
	
	/**
	 * Returns the form 
	 *
	 */
	function build()
	{
		$ret = '<form name="'.$this->form_name.'" id="'.$this->form_name.'" method="'.$this->send_method.'" enctype="'.$this->enc_type.'">';
		$ret .= '<ul>';
		foreach ($this->fields as $field)
		{
			if (class_exists($field['type']))
			{
				$obj = new $field['type']($this->model, $field['field'], $field['label'], $field['options'], $this->controller);
				$ret .= $obj->display();
			}
			else 
			{
				trigger_error('Error: '.$field['type'].' class dosen\'t exist', E_USER_ERROR);
			}
		}
		$ret .= '</ul>';
		return $ret;
	}
	
	function save()
	{
		foreach ($this->fields  as $field) 
		{
			if (class_exists($field['type']))
			{
				$obj = new $field['type']($this->model, $field['field'], $field['label'], $field['options'], $this->controller);
				$obj->save();
			}
			else 
			{
				trigger_error('Error: '.$field['type'].' class dosen\'t exist', E_USER_ERROR);
			}
		}
	}
}
?>