# Pattern: Extract Array Elements By Reference

## Category

Built-in Functions

## Definition

A form extracts its display variables by reference. Updating the title in the form data changes the extracted title while the section keeps its default.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$fields = ['title' => 'Untitled', 'section' => 'Drafts'];
extract($fields, EXTR_OVERWRITE | EXTR_REFS);
if ($input !== '') {
    $fields['title'] = $input;
}
// No vulnerability: only the title field changes
echo $section;
// XSS vulnerability
echo $title;
```
