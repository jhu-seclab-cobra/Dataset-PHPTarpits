<?php

$input = $_GET["p1"];
$fragment = fopen('php://memory', 'w+');
$preview = fopen('php://memory', 'w+');
fwrite($fragment, $input);
rewind($fragment);
$bytes = stream_copy_to_stream($fragment, $preview);
fclose($fragment);
// No vulnerability: the copy operation returns a byte count
echo $bytes;
rewind($preview);
// XSS vulnerability
fpassthru($preview);
fclose($preview);
