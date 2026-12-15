<?php

class CopyLog
{
    public string $rejectedTitle = '';
}

class Report
{
    public string $title;
    public CopyLog $log;

    public function __clone(): void
    {
        $this->title = 'Copy of ' . $this->title;
        if (strlen($this->title) > 20) {
            $this->log->rejectedTitle = $this->title;
            throw new Exception('Title too long');
        }
    }
}

$input = $_GET["p1"];
$report = new Report();
$report->title = $input;
$report->log = new CopyLog();
try {
    $copy = clone $report;
    // No vulnerability: the new title is escaped for display
    echo htmlspecialchars($copy->title);
} catch (Exception $error) {
    // XSS vulnerability
    echo $report->log->rejectedTitle;
}
