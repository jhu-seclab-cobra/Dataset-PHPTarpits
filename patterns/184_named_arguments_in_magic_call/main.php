<?php

class Messages
{
    public function __call(string $name, array $arguments): void
    {
        // No vulnerability: the message type and heading are fixed
        echo $name . ' / ' . $arguments['heading'];
        // XSS vulnerability
        echo $arguments['text'];
    }
}

$input = $_GET["p1"];
$messages = new Messages();
$messages->notice(text: $input, heading: 'Preview');
