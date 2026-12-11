<?php

function includeLocal()
{
    include 'lib.php';
}

function includeGlobal()
{
    global $message;
    include 'lib.php';
}

$message = 'initial';
includeLocal();
// No vulnerability: the include wrote the local variable of includeLocal
echo $message;
includeGlobal();
// XSS vulnerability
echo $message;
