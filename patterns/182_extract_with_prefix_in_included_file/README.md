# Pattern: Extract With Prefix In Included File

## Category

Include

## Definition

The preview function defines a published title. An included file uses EXTR_PREFIX_IF_EXISTS to put the submitted title under a prefixed name in that function.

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

function preview(array $changes): void
{
    $title = 'Published article';
    include 'draft.php';
    // No vulnerability: the published title keeps its original value
    echo $title;
    // XSS vulnerability
    echo $draft_title;
}

$input = $_GET["p1"];
preview(['title' => $input]);

// file draft.php
<?php

extract($changes, EXTR_PREFIX_IF_EXISTS, 'draft');
```
