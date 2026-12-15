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
