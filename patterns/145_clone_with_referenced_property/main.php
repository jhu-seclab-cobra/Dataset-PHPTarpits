<?php

class Badge
{
    public string $name;
    public string $role;
}

$input = $_GET["p1"];
$name = 'Guest';
$badge = new Badge();
$badge->name = &$name;
$badge->role = 'Reader';
$preview = clone $badge;
$name = $input;
// XSS vulnerability
echo $preview->name;
// No vulnerability: the role is an ordinary property with a fixed value
echo $preview->role;
