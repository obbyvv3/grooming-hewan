<?php
class Database
{
    private $db;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "grooming_hewan";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }

    // Mengambil koneksi PDO
    public function getConnection()
    {
        return $this->db;
    }

    // Menampilkan semua data
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data berdasarkan kondisi
    public function get($tabel, $where)
    {
        $kolom = array_keys($where);
        $kondisi = implode(" AND ", array_map(
            function ($item) {
                return "$item = ?";
            },
            $kolom
        ));

        $sql = "SELECT * FROM $tabel WHERE $kondisi LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    // Menghitung data berdasarkan kondisi
    public function countWhere($tabel, $where)
    {
        $kolom = array_keys($where);
        $kondisi = implode(" AND ", array_map(
            function ($item) {
                return "$item = ?";
            },
            $kolom
        ));

        $sql = "SELECT COUNT(*) FROM $tabel WHERE $kondisi";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->fetchColumn();
    }

    // Menambahkan data
    public function insert($tabel, $data = [])
    {
        $kolom = implode(", ", array_keys($data));
        $tanda = implode(", ", array_fill(0, count($data), "?"));

        $sql = "INSERT INTO $tabel ($kolom) VALUES ($tanda)";

        $query = $this->db->prepare($sql);
        return $query->execute(array_values($data));
    }

    // Mengubah data
    public function save($tabel, $data = [], $where = [])
    {
        $kolom = array_keys($data);

        $set = implode(", ", array_map(
            function ($item) {
                return "$item = ?";
            },
            $kolom
        ));

        $kondisi = implode(" AND ", array_map(
            function ($item) {
                return "$item = ?";
            },
            array_keys($where)
        ));

        $sql = "UPDATE $tabel SET $set WHERE $kondisi";

        $query = $this->db->prepare($sql);

        return $query->execute(array_merge(
            array_values($data),
            array_values($where)
        ));
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        $kondisi = implode(" AND ", array_map(
            function ($item) {
                return "$item = ?";
            },
            array_keys($where)
        ));

        $sql = "DELETE FROM $tabel WHERE $kondisi";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->rowCount();
    }

    // Menjalankan query SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Membuat objek database
$db = new Database();

// Mengambil koneksi PDO
$pdo = $db->getConnection();
?>
