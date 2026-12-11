<?php

class Box
{
    public $title = 'initial';
}

$box = new Box();
include 'lib.php';
// XSS vulnerability
echo $box->title;
