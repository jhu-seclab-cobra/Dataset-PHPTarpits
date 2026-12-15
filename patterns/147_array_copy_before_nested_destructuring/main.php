<?php

$input = $_GET["p1"];
$rows = [['Name', 'Guest'], ['Role', 'Member']];
$saved = $rows;
[[, &$name]] = $rows;
$name = $input;
// No vulnerability: the saved rows were copied before the reference was bound
echo $saved[0][1];
// No vulnerability: the edited name is escaped for display
echo htmlspecialchars($rows[0][1]);
