# Pattern: Clone With Referenced Property

## Category

Objects

## Definition

The cloned badge keeps the reference between its name and the form variable. The role is a separate string property. A later edit to the form changes the name in the preview.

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

class Badge
{
    public string $name;
    public string $role;
}

$input = $_GET["p1"];
$name = 'Guest';
$badge = new Badge();
$badge->name = &$name;
$badge->role = 'Reader';
$preview = clone $badge;
$name = $input;
// XSS vulnerability
echo $preview->name;
// No vulnerability: the role is an ordinary property with a fixed value
echo $preview->role;
```
