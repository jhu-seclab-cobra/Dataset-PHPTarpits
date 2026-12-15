# Pattern: Include Writes Referenced Array Element

## Category

Include

## Definition

An included template writes a setting through a reference to the theme array. Reading the same key through the original array gives the new setting. The other key keeps its default.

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

$input = $_GET["p1"];
$settings = ['theme' => ['title' => 'Home', 'footer' => 'Contact']];
$theme = &$settings['theme'];
include 'header.php';

// file header.php
<?php

$theme['title'] = $input;
// XSS vulnerability
echo $settings['theme']['title'];
// No vulnerability: the template changed only the title
echo $settings['theme']['footer'];
```
