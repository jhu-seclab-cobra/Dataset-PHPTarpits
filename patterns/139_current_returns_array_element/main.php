<?php

$input = $_GET["p1"];
$rows = [
    ['name' => $input, 'role' => 'Reader'],
    ['name' => 'Editor', 'role' => 'Staff'],
];
// XSS vulnerability
echo current($rows)['name'];
// No vulnerability: the role in the current row is a fixed label
echo current($rows)['role'];
