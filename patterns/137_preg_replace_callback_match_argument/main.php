<?php

$input = $_GET["p1"];
$names = [];
$redact = function (array $match) use (&$names): string {
    if ($match[1] !== 'name') {
        return $match[0];
    }
    $names[] = $match[2];
    return 'name=hidden';
};
$summary = preg_replace_callback('/^([a-z]+)=(.*)$/m', $redact, $input);
// No vulnerability: the edited text is escaped before output
echo htmlspecialchars($summary);
foreach ($names as $name) {
    // XSS vulnerability
    echo $name;
}
