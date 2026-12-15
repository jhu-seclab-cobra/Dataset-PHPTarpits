<?php

$title = 'Search: ' . $input;
// No vulnerability: the site name keeps its original value
echo $siteName;
// XSS vulnerability
echo $heading;
