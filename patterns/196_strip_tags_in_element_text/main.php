<?php

$input = $_GET["p1"];
$caption = strip_tags($input);
// No vulnerability: the caption has no tags and appears only in the cell text
echo "<td>$caption</td>";
