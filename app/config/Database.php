<?php
class Database
{
    public $servername = "Localhost"; 
    public $username = "root";
    public $password = "";
    public $database= "dataviena";
    public $conn;

    public function ketnoi()
    {
        $this->conn = mysqli_connect($this->servername, $this->username, $this->password, $this->database);
        if (!$this->conn) {
            die("Kết nối thất bại: " . mysqli_connect_error());
        }
        mysqli_set_charset($this->conn, "utf8mb4");
        return $this->conn;
    }
}

?>