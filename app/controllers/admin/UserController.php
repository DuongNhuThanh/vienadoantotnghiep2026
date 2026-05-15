<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/user.php';

class UserController
{
    public $db;
    public $user;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->user = new User($this->db);
    }
    public function layUser($username, $password){
        $kq = $this->user->layUser($username, $password);
        return $kq;
    }
    public function checkUser($usename) {
        $kq = $this->user->checkUser($usename);
        return $kq;
    }
    public function themUser($username, $password, $hoten = '', $email = '', $sdt = ''){
        $kq = $this->user->themUser($username, $password, $hoten, $email, $sdt);
        return $kq;
    }
    public function layDSUser(){
        $kq = $this->user->layDSUser();
        return $kq;
    }
    public function layUserTheoId($id){
        $kq = $this->user->layUserTheoId($id);
        return $kq;
    }
    public function layUserTheoUsername($username){
        $kq = $this->user->layUserTheoUsername($username);
        return $kq;
    }
    public function capNhatUser($id, $hoten, $email, $sdt, $diachi, $ngaysinh){
        $kq = $this->user->capNhatUser($id, $hoten, $email, $sdt, $diachi, $ngaysinh);
        return $kq;
    }
    public function demUser(){
        $kq = $this->user->demUser();
        return $kq;
    }
}
?>