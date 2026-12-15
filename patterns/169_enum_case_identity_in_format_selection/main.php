<?php

enum Format
{
    case Markup;
    case Text;
}

function displayFormat(string $name): Format
{
    return $name === 'raw' ? Format::Markup : Format::Text;
}

$input = $_GET["p1"];
$name = $_GET["p2"];
$format = displayFormat($name);
if ($format === Format::Markup) {
    // XSS vulnerability
    echo $input;
} elseif ($format === Format::Text) {
    // No vulnerability: text captions are escaped
    echo htmlspecialchars($input);
}
