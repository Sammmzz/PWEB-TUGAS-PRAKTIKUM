<?php 

require_once __DIR__ . "/../config/Database.php";

class Buku {
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAll(){
        $query = "SELECT * FROM buku ORDER BY id_buku ASC";
        $result = $this->db->query($query);

        return $result;
    }
    public function getById($id)
    {
        $query = "SELECT * FROM buku WHERE id_buku = ?";
        $stmt = $this->db->prepare($query);

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($judul, $penulis, $penerbit, $edisi, $stok)
    {
        $query = "INSERT INTO buku (judul_buku, penulis, penerbit, edisi, stok) VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "ssssi",
            $judul,
            $penulis,
            $penerbit,
            $edisi,
            $stok
        );

        return $stmt->execute();
    }

    public function update($id, $judul, $penulis, $penerbit, $edisi, $stok)
    {
        $query = "UPDATE buku SET judul_buku = ?, penulis = ?, penerbit = ?, edisi = ?, stok = ? WHERE id_buku = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "ssssii",
            $judul,
            $penulis,
            $penerbit,
            $edisi,
            $stok,
            $id
        );

        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM buku WHERE id_buku = ?";
        $stmt = $this->db->prepare($query);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
