# Pattern: Iterator Current In Foreach

## Category

Objects

## Definition

A catalogue iterator presents the title of each record as the current value and its position as the key. The page displays both in a numbered list.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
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
```
