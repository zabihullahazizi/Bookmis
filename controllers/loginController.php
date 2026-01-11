<?php

if (!isset($_SESSION)) {
    session_start();
}

require_once 'Logger.php';
require_once './connection/connection.php';

class LoginController extends Database {

    private $conn;
    private $username;
    private $password; 
    // Return code constants
    const DB_ERROR = 100;
    const USER_NOT_FOUND = 101;
    const WRONG_PASSWORD = 102;
    const USER_INACTIVE = 103;
    const SUCCESS = 104;
    
    const ERROR_MAP = [
        self::DB_ERROR => 1000,
        self::USER_NOT_FOUND => 1001,
        self::WRONG_PASSWORD => 1002,
        self::USER_INACTIVE => 1003,
        self::SUCCESS => 1004
    ];

    // Fixed constructor
    public function __construct($username, $password)
    {
        $this->username = $username;
        $this->password = $password; 
    }

    private function getCon(){
        $this->conn =  Database::getInstance();
        return $this->conn;
    }

    public function loginCheck()
    {
        $loginResult = $this->authenticate();
        return self::ERROR_MAP[$loginResult] ?? 1005; // Default error
    }

    private function authenticate()
    {
        try {
            $sql = "SELECT 
                        users.`employee_id`, 
                        CONCAT(employees.firstname, ' ', employees.lastname) AS employee_name,
                        employees.position AS employee_position,
                        `username`, 
                        `hashed_password`, 
                        `user_role`, 
                        `user_status`, 
                        employees.photo AS employee_photo 
                    FROM `users` 
                    INNER JOIN employees 
                        ON employees.employee_id = users.employee_id 
                    WHERE username = :username 
                    LIMIT 1";
            
            $stmt = $this->getCon()->prepare($sql);
            $stmt->bindParam(':username', $this->username, PDO::PARAM_STR);
            $stmt->execute();

            // User not found
            if ($stmt->rowCount() === 0) {
                return self::USER_NOT_FOUND;
            }

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Password verification
            if (!password_verify($this->password, $user['hashed_password'])) {
                return self::WRONG_PASSWORD;
            }

            // Account active check
            if ($user['user_status'] == "غیر فعال") {
                return self::USER_INACTIVE;
            }

            // Set session data
            $_SESSION["employee_id"] = $user["employee_id"];
            $_SESSION["employee_name"] = $user["employee_name"];
            $_SESSION["employee_position"] = $user["employee_position"];
            $_SESSION["employee_photo"] = $user["employee_photo"]; 
            $_SESSION["user_role"] = $user["user_role"];

            return self::SUCCESS;

        } catch (PDOException $e) {
            Logger::error("Login Error: " . $e->getMessage());
            return self::DB_ERROR;
        }
    }
}