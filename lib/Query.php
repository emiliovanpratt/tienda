<?php
namespace Lib;

use PDO;

class Query
{
    private PDO $db;
    private $stmt;

    public function __construct()
    {
        $this->db = Connection::getConnection();
    }

    public function query(string $sql): self
    {
        $this->stmt = $this->db->prepare($sql);
        return $this;
    }

    public function bind($param, $value, $type = null): self
    {
        if (is_null($type)) {
            $type = match(true) {
                is_int($value) => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                is_null($value) => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };
        }
        $this->stmt->bindValue($param, $value, $type);
        return $this;
    }

    public function execute(): bool
    {
        return $this->stmt->execute();
    }

    public function all(): array
    {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function first(): array|false
    {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(string $table, array $data): int
    {
        $cols = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO $table ($cols) VALUES ($placeholders)";
        $this->stmt = $this->db->prepare($sql);
        foreach ($data as $k => $v) $this->bind(":$k", $v);
        $this->execute();
        return (int)$this->db->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $set = implode(', ', array_map(fn($k)=>"$k=:$k", array_keys($data)));
        $sql = "UPDATE $table SET $set WHERE $where";
        $this->stmt = $this->db->prepare($sql);
        foreach ($data as $k => $v) $this->bind(":$k", $v);
        foreach ($whereParams as $k => $v) $this->bind(":$k", $v);
        $this->execute();
        return $this->stmt->rowCount();
    }

    public function delete(string $table, string $where, array $whereParams = []): int
    {
        $sql = "DELETE FROM $table WHERE $where";
        $this->stmt = $this->db->prepare($sql);
        foreach ($whereParams as $k => $v) $this->bind(":$k", $v);
        $this->execute();
        return $this->stmt->rowCount();
    }
}
