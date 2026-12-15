<?php

class ExportText
{
}

spl_autoload_register(function (string $class): void {
    throw new Exception('Unknown exporter: ' . $class);
});

$input = $_GET["p1"];
$format = $_GET["p2"];
try {
    if (class_exists('Export' . ucfirst($format))) {
        // No vulnerability: the report name is escaped in the confirmation
        echo 'Ready to export: ' . htmlspecialchars($input);
    }
} catch (Exception $error) {
    // XSS vulnerability
    echo 'Cannot export report: ' . $input;
}
