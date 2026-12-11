# Pattern: Htmlspecialchars Url Scheme Position

## Category

Built-in Functions

## Definition

The htmlspecialchars function escapes the characters of HTML markup and quotes, but it leaves a URL scheme such as javascript: unchanged. When the escaped value is the start of a href attribute, the value chooses the scheme of the link. When fixed text with a scheme and a host comes first, the value is only part of the path.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$link = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
// XSS vulnerability
echo '<a href="' . $link . '">first</a>';
// No vulnerability: the fixed prefix keeps the value out of the URL scheme
echo '<a href="https://example.test/' . $link . '">second</a>';
```
