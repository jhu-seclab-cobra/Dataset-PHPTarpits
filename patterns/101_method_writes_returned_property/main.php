<?php

class Rows
{
    private $rows = [];
    private $name = 'safe';

    public function add($row)
    {
        $this->rows[] = $row;
    }

    public function put($key, $row)
    {
        $this->rows[$key] = $row;
    }

    public function all()
    {
        return $this->rows;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
}

$input = $_GET["p1"];
$table = new Rows();
$table->add($input);
$table->put('k', $input);
$table->setName($input);
$all = $table->all();
// XSS vulnerability
echo $all[0];
// XSS vulnerability
echo $table->all()['k'];
// XSS vulnerability
echo $table->getName();
