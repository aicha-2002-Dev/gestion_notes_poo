<?php

require_once dirname(__DIR__) . '/core/classeDatabase.php';

class ClasseRepository
{
    private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function getClasses(): array
    {
        $sql = "SELECT * FROM periodes";

        return $this->database->query($sql, false);
    }
}