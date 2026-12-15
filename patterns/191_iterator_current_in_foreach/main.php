<?php

class Catalogue implements Iterator
{
    private int $position = 0;
    private array $records;

    public function __construct(array $records)
    {
        $this->records = $records;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return isset($this->records[$this->position]);
    }

    public function current(): string
    {
        return $this->records[$this->position]['title'];
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        ++$this->position;
    }
}

$input = $_GET["p1"];
$catalogue = new Catalogue([['title' => 'Home'], ['title' => $input]]);
foreach ($catalogue as $index => $title) {
    // No vulnerability: the item number comes from the integer position
    echo $index + 1;
    // XSS vulnerability
    echo $title;
}
