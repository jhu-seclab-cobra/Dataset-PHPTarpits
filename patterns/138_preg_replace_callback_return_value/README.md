# Pattern: Preg Replace Callback Return Value

## Category

Built-in Functions

## Definition

A template function returns the result of preg_replace_callback. The callback looks up the matched field and returns its value. That value replaces the placeholder in the text printed by the caller.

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

function render(string $template, array $fields): string
{
    $replace = function (array $match) use ($fields): string {
        return $fields[$match[1]];
    };
    return preg_replace_callback('/\{(\w+)\}/', $replace, $template);
}

$input = $_GET["p1"];
// XSS vulnerability
echo render('Hello, {name}', ['name' => $input]);
```
