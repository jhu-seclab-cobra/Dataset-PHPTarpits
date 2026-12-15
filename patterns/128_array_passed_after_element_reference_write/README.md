# Pattern: Array Passed After Element Reference Write

## Category

References

## Definition

A form updates a nested element by reference before passing the whole profile by value. The public profile retains that update when the function removes a private field.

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

function publicProfile(array $profile): array
{
    unset($profile['email']);
    return $profile;
}

$input = $_GET["p1"];
$profile = ['details' => ['name' => 'Guest', 'role' => 'Member'], 'email' => ''];
$name = &$profile['details']['name'];
$name = trim($input);
$card = publicProfile($profile);
// XSS vulnerability
echo $card['details']['name'];
// No vulnerability: the reference points only to the name
echo $card['details']['role'];
```
