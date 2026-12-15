<?php

$input = $_GET["p1"];
$render = function (array $row): void {
    include 'layout.php';
};
$render(['name' => $input, 'role' => 'Reader']);
