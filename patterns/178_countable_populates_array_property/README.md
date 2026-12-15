# Pattern: Countable Populates Array Property

## Category

Objects

## Definition

A row splits its fields when the importer asks for the column count. The importer shows the count and previews the first field from the same split.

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
```
