<?php

declare(strict_types=1);

namespace app\model;

use app\core\Model;
use app\core\Security;
use Exception;
use PDOException;

class UserModel
{
    private $conn;
    private $table = 'users';

    public function __construct()
    {
        $this->conn = Model::getInstance()->getConn();
    }

    public function create($data)
    {
        try {
            $data = Security::sanitize($data);

            $sql = "INSERT INTO {$this->table} (email, password) 
                VALUES (:email, :password)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':email' => $data['email'],
                ':password' => Security::hashPassword($data['password'])
            ]);

            return $this->conn->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception('Error: ' . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception('Error: ' . $e->getMessage());
        }
    }

    public function getByEmail(string $email)
    {
        try {
            $email = Security::sanitize($email);

            $sql = "SELECT * FROM {$this->table} WHERE email = :email";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':email' => $email]);

            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
        return null;
    }

    public function getById(int $id)
    {
        try {
            $id = (int) $id;

            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $id]);

            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
        return null;
    }
}
