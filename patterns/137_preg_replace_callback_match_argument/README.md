# Pattern: Preg Replace Callback Match Argument

## Category

Built-in Functions

## Definition

A callback saves each name it matches in a list and replaces the name in the text with a placeholder. The list receives the captured text through the match array. The script escapes the edited text before displaying it.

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

$input = $_GET["p1"];
$names = [];
$redact = function (array $match) use (&$names): string {
    if ($match[1] !== 'name') {
        return $match[0];
    }
    $names[] = $match[2];
    return 'name=hidden';
};
$summary = preg_replace_callback('/^([a-z]+)=(.*)$/m', $redact, $input);
// No vulnerability: the edited text is escaped before output
echo htmlspecialchars($summary);
foreach ($names as $name) {
    // XSS vulnerability
    echo $name;
}
```
