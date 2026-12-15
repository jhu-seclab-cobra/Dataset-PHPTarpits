<?php

$input = $_GET["p1"];
$stream = fopen('php://memory', 'w+');
$length = fwrite($stream, $input);
rewind($stream);
$preview = $length > 0 ? fread($stream, $length) : '';
fclose($stream);
// No vulnerability: fwrite returns a byte count
echo $length;
// XSS vulnerability
echo $preview;
