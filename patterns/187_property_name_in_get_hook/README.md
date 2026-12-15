# Pattern: Property Name In Get Hook

## Category

Objects

## Definition

Two property getters use `__PROPERTY__` to look up their own names in a field map. The title comes from the request and the section comes from the page layout.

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

class Article
{
    public array $fields;

    public string $title {
        get => $this->fields[__PROPERTY__];
    }

    public string $section {
        get => $this->fields[__PROPERTY__];
    }
}

$input = $_GET["p1"];
$article = new Article();
$article->fields = ['title' => $input, 'section' => 'News'];
// XSS vulnerability
echo $article->title;
// No vulnerability: the section getter selects the fixed section
echo $article->section;
```
