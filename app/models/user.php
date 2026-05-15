<?php
class User
{
    public $id;
    public $usename;
    public $password;
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function layUser($username, $password)
    {
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function themUser($username, $password, $hoten = '', $email = '', $sdt = '')
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, pass, hoten, email, sdt) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $username, $hashedPassword, $hoten, $email, $sdt);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function checkUser($usename) {
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $usename);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function layDSUser() {
        $query = "SELECT id, username, hoten, email, sdt, diachi, ngaysinh, role, ngaytao FROM users ORDER BY ngaytao DESC";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function layUserTheoId($id) {
        $query = "SELECT * FROM users WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function layUserTheoUsername($username) {
        $query = "SELECT id, username, hoten, email, sdt, diachi, ngaysinh, role FROM users WHERE username = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function capNhatUser($id, $hoten, $email, $sdt, $diachi, $ngaysinh) {
        $query = "UPDATE users SET hoten = ?, email = ?, sdt = ?, diachi = ?, ngaysinh = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssi", $hoten, $email, $sdt, $diachi, $ngaysinh, $id);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function demUser() {
        $query = "SELECT COUNT(*) as total FROM users WHERE role = 1";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
}
