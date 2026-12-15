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
