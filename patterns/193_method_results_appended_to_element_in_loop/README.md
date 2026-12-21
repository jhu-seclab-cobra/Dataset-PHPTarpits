# Pattern: Method Results Appended To Element In Loop

## Category

Array

## Definition

A report loop appends the converted values of each row to a list kept under the row number, one append per condition that holds. A nested foreach loop then reads every list back and displays each value, so the display covers the values of all appends, the one that holds request input included.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

class Report
{
    public function rows()
    {
        return [['id' => 1, 'title' => 'Home']];
    }

    public function convert($value)
    {
        return $value;
    }
}

$input = $_GET["p1"];
$report = new Report();
$text = [];
foreach ($report->rows() as $data) {
    $i = $data['id'];
    if ($data['title'] !== '') {
        $text[$i][] = $report->convert($data['title']);
    }
    if ($input !== '') {
        $text[$i][] = $report->convert($input);
    }
}
foreach ($text as $row) {
    foreach ($row as $cell) {
        // XSS vulnerability
        echo $cell;
    }
}
```
