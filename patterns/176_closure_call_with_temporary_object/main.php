<?php

class Channel
{
    private string $prefix;

    public function __construct(string $prefix)
    {
        $this->prefix = $prefix;
    }

    public function formatter(): Closure
    {
        return function (string $message): string {
            return $this->prefix . ': ' . $message;
        };
    }
}

$input = $_GET["p1"];
$prefix = $_GET["p2"];
$system = new Channel('System');
$topic = new Channel($prefix);
$format = $system->formatter();
// XSS vulnerability
echo $format->call($topic, $input);
// No vulnerability: the direct call uses the original system prefix and a fixed message
echo $format('Delivered');
