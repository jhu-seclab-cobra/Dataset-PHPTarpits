<?php

function publicProfile(array $profile): array
{
    unset($profile['email']);
    return $profile;
}

$input = $_GET["p1"];
$profile = ['details' => ['name' => 'Guest', 'role' => 'Member'], 'email' => ''];
$name = &$profile['details']['name'];
$name = trim($input);
$card = publicProfile($profile);
// XSS vulnerability
echo $card['details']['name'];
// No vulnerability: the reference points only to the name
echo $card['details']['role'];
