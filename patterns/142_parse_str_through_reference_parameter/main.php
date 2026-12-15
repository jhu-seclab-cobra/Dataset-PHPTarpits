<?php

function readFilters(string $query, array &$filters): void
{
    parse_str($query, $filters);
}

$input = $_GET["p1"];
$filters = [];
readFilters($input, $filters);
if (isset($filters['name']) && is_string($filters['name'])) {
    // XSS vulnerability
    echo $filters['name'];
}
