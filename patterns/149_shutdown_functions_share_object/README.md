# Pattern: Shutdown Functions Share Object

## Category

Functions

## Definition

Two shutdown functions use the same footer. The first finishes the caption and the second prints the footer. PHP calls them in registration order.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

class Footer
{
    public string $caption = '';

    public function render(): void
    {
        // XSS vulnerability
        echo $this->caption;
    }
}

$input = $_GET["p1"];
$footer = new Footer();
register_shutdown_function(function () use ($footer, $input): void {
    $footer->caption = 'Prepared by ' . trim($input);
});
register_shutdown_function([$footer, 'render']);
```
