<?php

require_once '../connection/connection.php';
require_once 'Logger.php';

class DocumentController extends Database {
    private string $tableName = "documents";
    private string $key = "document_id";
    private PDO $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }

    public function counter(): array|false {
    try {
        $sql = "SELECT COUNT(*) AS total_client FROM $this->tableName";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: [];
    } catch (PDOException $e) {
        Logger::error("Clients Counter: " . $e->getMessage());
        return false;
    }
    }
    public function counter_all_clients_by_date(): array|false {
    try {
        $sql = "CALL get_record_stats('clients')";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: [];
    } catch (PDOException $e) {
        Logger::error("Guest Counter: " . $e->getMessage());
        return false;
    }
    }

    public function count_null_records(): array|false {
    try {
        $sql = "
            SELECT 
                COUNT(*) AS total_records,
                SUM(CASE 
                    WHEN MONTH(`created_at`) = MONTH(CURDATE()) 
                     AND YEAR(`created_at`) = YEAR(CURDATE()) 
                    THEN 1 ELSE 0 END) AS this_month_records,
                SUM(CASE 
                    WHEN YEARWEEK(`created_at`, 1) = YEARWEEK(CURDATE(), 1)
                    THEN 1 ELSE 0 END) AS this_week_records,
                SUM(CASE 
                    WHEN DATE(`created_at`) = CURDATE()
                    THEN 1 ELSE 0 END) AS today_records
            FROM `clients`
            WHERE `exit_date` IS NULL
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: [];
    } catch (PDOException $e) {
        Logger::error("Guest Counter: " . $e->getMessage());
        return false;
    }
    }


    public function store(array $data): bool {
        try {
            $sql = "INSERT INTO $this->tableName (" . implode(',', array_keys($data)) . ")
                    VALUES (" . implode(',', array_fill(0, count($data), '?')) . ")";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(array_values($data));
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            Logger::error("Client Store: " . $e->getMessage());
            return false;
        }
    }

    public function fetch_all(): array|false {
        try {
            $sql = "SELECT 
                    `client_id`,
                    CONCAT(`clients`.`firstname`,' ', `clients`.`lastname`) AS client_name,
                    `clients`.`fathername`,
                    `clients`.`phone`,
                    `clients`.`is_employee`, 
                    `clients`.`position`,
                    `clients`.`department_name`,
                    `clients`.`administration_name`,
                    provinces.`province_name`,
                    districts.`district_name`,
                    `clients`.`address_description`,
                    CONCAT(guarantors.firstname,' ', guarantors.lastname) AS guarantor_name,
                    `clients`.`guarantor_id`,
                    CONCAT(hostelers.firstname,' ', hostelers.lastname) AS hosteler_name,
                    `clients`.`hosteler_id`,
                    `clients`.`reference_date`,
                    `clients`.`meeting_date`,
                    `clients`.`exit_date`,
                    time_diff_text(`clients`.`reference_date`, `clients`.`exit_date`) AS day_diff,
                    `clients`.`descriptions`,
                    `clients`.`created_by`,
                    `clients`.`created_at`,
                    `clients`.`updated_at` 
                    FROM `clients`
                    INNER JOIN provinces ON provinces.province_id=clients.province_id
                    INNER JOIN districts ON districts.district_id=clients.district_id
                    INNER JOIN guarantors ON guarantors.guarantor_id=clients.guarantor_id
                    INNER JOIN hostelers ON hostelers.hosteler_id=clients.hosteler_id
                    ORDER BY clients.client_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            Logger::error("Client Fetch All: " . $e->getMessage());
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
            Logger::error("Client Fetch One: " . $e->getMessage());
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
            Logger::error("Client Update: " . $e->getMessage());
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
            Logger::error("Client Delete: " . $e->getMessage());
            return false;
        }
    }
}
