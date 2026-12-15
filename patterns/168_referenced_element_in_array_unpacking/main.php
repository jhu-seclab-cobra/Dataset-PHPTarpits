<?php

$input = $_GET["p1"];
$name = 'Guest';
$fields = [&$name, 'Member'];
$card = ['Directory', ...$fields];
$name = trim($input);
// No vulnerability: the site label precedes the unpacked fields
echo $card[0];
// XSS vulnerability
echo $card[1];
