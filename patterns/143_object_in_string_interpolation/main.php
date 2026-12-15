<?php

class Label
{
    private string $text;

    public function __construct(string $text)
    {
        $this->text = $text;
    }

    public function __toString(): string
    {
        return htmlspecialchars($this->text);
    }
}

$input = $_GET["p1"];
$label = new Label($input);
// No vulnerability: the label escapes its text during conversion
print "Search: $label";
