<?php

class Query
{
    public array $fields = [];
}

$input = $_GET["p1"];
$query = new Query();
parse_str($input, $query->fields);
if (isset($query->fields['name']) && is_string($query->fields['name'])) {
    // XSS vulnerability
    echo $query->fields['name'];
}
