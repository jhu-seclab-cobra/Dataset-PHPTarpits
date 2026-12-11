# Pattern: Header Location From Request

## Category

Built-in Functions

## Definition

The header function with a Location header sets the redirect target of the response. A target built from a request value sends the client to the address that the request chose.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: YES
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

$input = $_GET["p1"];
// Open redirect vulnerability
header('Location: ' . $input);
```
