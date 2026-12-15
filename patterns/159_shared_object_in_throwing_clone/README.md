# Pattern: Shared Object In Throwing Clone

## Category

Objects

## Definition

A report and its copy share a log. When the proposed title is too long, the clone method records it before throwing. The original report can still read the rejected title.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class CopyLog
{
    public string $rejectedTitle = '';
}

class Report
{
    public string $title;
    public CopyLog $log;

    public function __clone(): void
    {
        $this->title = 'Copy of ' . $this->title;
        if (strlen($this->title) > 20) {
            $this->log->rejectedTitle = $this->title;
            throw new Exception('Title too long');
        }
    }
}

$input = $_GET["p1"];
$report = new Report();
$report->title = $input;
$report->log = new CopyLog();
try {
    $copy = clone $report;
    // No vulnerability: the new title is escaped for display
    echo htmlspecialchars($copy->title);
} catch (Exception $error) {
    // XSS vulnerability
    echo $report->log->rejectedTitle;
}
```
