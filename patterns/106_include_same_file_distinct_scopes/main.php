<?php

function showLocal()
{
    $message = 'initial';
    include 'wrap.php';
    // XSS vulnerability
    echo $message;
}

$message = 'initial';
include 'wrap.php';
// XSS vulnerability
echo $message;
showLocal();
