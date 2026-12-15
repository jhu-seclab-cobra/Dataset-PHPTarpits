# Pattern: Class Exists With Throwing Autoloader

## Category

Objects

## Definition

A class check for the selected exporter invokes the registered loader when the class is missing. If the loader throws, the error message includes the name of the report.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class ExportText
{
}

spl_autoload_register(function (string $class): void {
    throw new Exception('Unknown exporter: ' . $class);
});

$input = $_GET["p1"];
$format = $_GET["p2"];
try {
    if (class_exists('Export' . ucfirst($format))) {
        // No vulnerability: the report name is escaped in the confirmation
        echo 'Ready to export: ' . htmlspecialchars($input);
    }
} catch (Exception $error) {
    // XSS vulnerability
    echo 'Cannot export report: ' . $input;
}
```
