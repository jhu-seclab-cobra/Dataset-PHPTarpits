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
