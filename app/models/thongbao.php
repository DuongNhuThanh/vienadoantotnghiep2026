<?php
class Thongbao
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function layDSTB()
    {
        $query = "SELECT * FROM thongbao_logs ORDER BY mathongbao DESC";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }

    public function themThongBao($maphieu, $nguoigiaotiep, $sdt_email, $loaihinh, $noidung, $trangthai = 'Thành công')
    {
        $maphieu = mysqli_real_escape_string($this->conn, $maphieu);
        $nguoigiaotiep = mysqli_real_escape_string($this->conn, $nguoigiaotiep);
        $sdt_email = mysqli_real_escape_string($this->conn, $sdt_email);
        $loaihinh = mysqli_real_escape_string($this->conn, $loaihinh);
        $noidung = mysqli_real_escape_string($this->conn, $noidung);
        $trangthai = mysqli_real_escape_string($this->conn, $trangthai);

        $query = "INSERT INTO thongbao_logs (maphieu, nguoigiaotiep, sdt_email, loaihinh, noidung, trangthai) 
                  VALUES ('$maphieu', '$nguoigiaotiep', '$sdt_email', '$loaihinh', '$noidung', '$trangthai')";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }

    public function demThongBaoTheoKenh($loaihinh)
    {
        $loaihinh = mysqli_real_escape_string($this->conn, $loaihinh);
        $query = "SELECT COUNT(*) as total FROM thongbao_logs WHERE loaihinh = '$loaihinh'";
        $res = mysqli_query($this->conn, $query);
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }

    public function demTongThongBao()
    {
        $query = "SELECT COUNT(*) as total FROM thongbao_logs";
        $res = mysqli_query($this->conn, $query);
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }
}
?>
