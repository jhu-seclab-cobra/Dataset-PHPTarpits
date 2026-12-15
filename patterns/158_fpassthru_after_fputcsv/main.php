<?php

$input = $_GET["p1"];
$preview = fopen('php://memory', 'w+');
fputcsv($preview, ['Name', $input], ',', '"', '');
rewind($preview);
// XSS vulnerability
fpassthru($preview);
fclose($preview);
