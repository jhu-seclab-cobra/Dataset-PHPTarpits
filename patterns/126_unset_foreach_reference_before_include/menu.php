<?php

$label = $input;
// No vulnerability: unset detached the loop variable from the last label
echo $labels[1];
// XSS vulnerability
echo $label;
