<?php

class Form
{
    public $name = '';
}

function fill(Form $form, $name)
{
    $form->name = $name;
    if (strlen($name) > 3) {
        throw new Exception('Name too long');
    }
}

$input = $_GET["p1"];
$form = new Form();
try {
    fill($form, $input);
} catch (Exception $e) {
    // XSS vulnerability
    echo $form->name;
}
