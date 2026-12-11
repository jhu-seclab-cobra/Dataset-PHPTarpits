<?php

$input = $_GET["p1"];
$rows = json_decode($input, true);
// No vulnerability: count returns an integer
echo 'Rows: ' . count($rows);
foreach ($rows as $row) {
    // XSS vulnerability
    echo $row['name'];
}
