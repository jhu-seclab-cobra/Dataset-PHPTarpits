<?php

$input = $_GET["p1"];
// Open redirect vulnerability
header('Location: ' . $input);
