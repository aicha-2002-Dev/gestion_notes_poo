<?php

class Database
{
    private PDO $pdo;

    public function __construct()
    {
        try {
            $this->pdo = new PDO(
                "pgsql:host=localhost;dbname=gestion_notes;port=5432",
                "postgres",
                "mypostgres"
            );

            $this->pdo->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $this->pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (Exception $ex) {
            die('Erreur : ' . $ex->getMessage());
        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function query(
        string $sql,
        bool $single = true
    ): array {

        $query = $this->pdo->query($sql);

        return $single
            ? $query->fetch()
            : $query->fetchAll();
    }

    public function prepare(
        string $sql,
        array $datas
    ): PDOStatement {

        $prepare = $this->pdo->prepare($sql);

        $prepare->execute($datas);

        return $prepare;
    }

    public function executeQuery(
        string $sql,
        array $datas,
        bool $single = true
    ): array {

        $statement = $this->prepare($sql, $datas);

        return $single
            ? $statement->fetch()
            : $statement->fetchAll();
    }

    public function executeUpdate(
        string $sql,
        array $datas
    ): int {

        $prepare = $this->pdo->prepare($sql);

        $prepare->execute($datas);

        if (str_starts_with(
            strtoupper(trim($sql)),
            'INSERT'
        )) {
            return (int) $this->pdo->lastInsertId();
        }

        return $prepare->rowCount();
    }
}