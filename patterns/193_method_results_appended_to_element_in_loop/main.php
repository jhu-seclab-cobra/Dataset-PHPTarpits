<?php

class Report
{
    public function rows()
    {
        return [['id' => 1, 'title' => 'Home']];
    }

    public function convert($value)
    {
        return $value;
    }
}

$input = $_GET["p1"];
$report = new Report();
$text = [];
foreach ($report->rows() as $data) {
    $i = $data['id'];
    if ($data['title'] !== '') {
        $text[$i][] = $report->convert($data['title']);
    }
    if ($input !== '') {
        $text[$i][] = $report->convert($input);
    }
}
foreach ($text as $row) {
    foreach ($row as $cell) {
        // XSS vulnerability
        echo $cell;
    }
}
