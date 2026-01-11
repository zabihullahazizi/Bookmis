<?php

require_once './connection/connection.php';
require_once 'Logger.php';

class AdministrationController extends Database {
    private string $tableName = "administrations";
    private string $key = "administration_id";
    private PDO $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }
    public function store(array $data): bool {
        try {
            $sql = "INSERT INTO $this->tableName (" . implode(',', array_keys($data)) . ")
                    VALUES (" . implode(',', array_fill(0, count($data), '?')) . ")";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(array_values($data));
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            Logger::error("Administration store error: " . $e->getMessage());
            return false;
        }
    }
    public function fetch_all(): array|false {
        try {
            $sql = "SELECT * FROM {$this->tableName} ORDER BY administration_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            Logger::error("Administration fetch all error: " . $e->getMessage());
            return false;
        }
    }
    public function fetch_once(int $id): array|false {
        try {
            $sql = "SELECT * FROM $this->tableName WHERE $this->key=:id LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
        } catch (PDOException $e) {
            Logger::error("Administration fetch one error: " . $e->getMessage());
            return false;
        }
    }
    public function fetch_some(int $id): array|false {
        try {
            $sql = "SELECT * FROM `departments` WHERE administration_id=:id ORDER BY department_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
        } catch (PDOException $e) {
            Logger::error("Administration department fetch some error: " . $e->getMessage());
            return false;
        }
    }

    public function update(array $data, int $id): bool {
        try {
            $columns = array_keys($data);
            $setClause = implode(" = ?, ", $columns) . " = ?";
            $sql = "UPDATE $this->tableName SET $setClause WHERE $this->key = ? LIMIT 1";

            $stmt = $this->conn->prepare($sql);
            $values = array_values($data);
            $values[] = $id;

            $stmt->execute($values);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            Logger::error("Administration update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete(int $id): bool {
        try {
            $sql = "DELETE FROM `$this->tableName` WHERE $this->key = :id LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            Logger::error("Administration update error: " . $e->getMessage());
            return false;
        }
    }
}
