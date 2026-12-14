<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'Database.php';

class Auth extends Database
{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function login($username, $password)
    {
        $sql = "SELECT id_users, username, password, level FROM users WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                $_SESSION['login'] = $row['id_users'];
                $_SESSION['user'] = [
                    'id_users' => $row['id_users'],
                    'username' => $row['username'],
                    'level'    => (int) $row['level'],
                ];

                $stmt->close();
                return $row;
            }
        }

        

        $stmt->close();
        return false;
    }

    public function register($username, $password, $level = 1)
    {
        $username = trim($username);

        if ($username === '' || $password === '') {
            return ['status' => false, 'message' => 'Username dan password wajib diisi!'];
        }

        // Cek apakah username sudah terdaftar
        $checkSql = "SELECT id_users FROM users WHERE username = ? LIMIT 1";
        $checkStmt = $this->conn->prepare($checkSql);

        if (!$checkStmt) {
            return ['status' => false, 'message' => 'Terjadi kesalahan query!'];
        }

        $checkStmt->bind_param('s', $username);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult && $checkResult->num_rows > 0) {
            $checkStmt->close();
            return ['status' => false, 'message' => 'Username sudah digunakan!'];
        }
        $checkStmt->close();

        // Hash password sebelum disimpan
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $level = (int) $level;

        $insertSql = "INSERT INTO users (username, password, level) VALUES (?, ?, ?)";
        $insertStmt = $this->conn->prepare($insertSql);

        if (!$insertStmt) {
            return ['status' => false, 'message' => 'Gagal menyiapkan data registrasi!'];
        }

        $insertStmt->bind_param('ssi', $username, $hashedPassword, $level);
        $success = $insertStmt->execute();
        $insertStmt->close();

        if ($success) {
            return ['status' => true, 'message' => 'Registrasi berhasil! Silakan login.'];
        }

        return ['status' => false, 'message' => 'Registrasi gagal!'];
    }
}