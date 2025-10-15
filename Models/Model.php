<?php

class Model
{
    private string $host = "localhost";
    private string $db_name = "library";
    private string $username = "root";
    private string $password = "";

    protected function connect()
    {
        try {
            $pdo = new PDO("mysql:host=$this->host;dbname=$this->db_name", $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;
        } catch (PDOException $e) {
            die("Connection fail: " . $e->getMessage());
        }
    }

    protected function getAllData(string $query, array $params = [])
    {
        $conn = $this->connect();
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function getOne(string $query, array $params = [])
    {
        $conn = $this->connect();
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result === false ? null : $result;
    }

    protected function execute(string $query, array $params = [])
    {
        $conn = $this->connect();
        $stmt = $conn->prepare($query);
        return $stmt->execute($params);
    }
}
