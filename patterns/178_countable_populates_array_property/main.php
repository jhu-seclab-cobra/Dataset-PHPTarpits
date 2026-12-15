<?php

class ImportRow implements Countable
{
    private string $line;
    public array $fields;

    public function __construct(string $line)
    {
        $this->line = $line;
    }

    public function count(): int
    {
        $this->fields = explode("\t", $this->line);
        return count($this->fields);
    }
}

$input = $_GET["p1"];
$row = new ImportRow($input);
// No vulnerability: the column count is an integer
echo count($row);
// XSS vulnerability
echo $row->fields[0];
