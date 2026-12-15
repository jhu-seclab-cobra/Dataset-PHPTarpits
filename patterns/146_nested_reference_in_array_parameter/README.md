# Pattern: Nested Reference In Array Parameter

## Category

References

## Definition

The form contains a reference to the title in a nested array. A function receives the form by value and assigns the nested entry. The title in the caller changes with it.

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

function fillForm(array $form, string $text): void
{
    $form['page']['title'] = trim($text);
}

$input = $_GET["p1"];
$title = 'Untitled';
$form = ['page' => ['title' => &$title]];
fillForm($form, $input);
// XSS vulnerability
echo $title;
```
