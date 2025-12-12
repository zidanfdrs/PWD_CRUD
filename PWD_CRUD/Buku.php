<?php
require_once 'Database.php';

class Buku {
    private $db;
    private $table_name = "buku";

    public $id;
    public $judul;
    public $penulis;
    public $tahun_terbit;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // TAMPIL SEMUA (READ ALL)
    public function tampilkanSemua() {
        $query = "SELECT * FROM $this->table_name ORDER BY id DESC";
        return $this->db->query($query);
    }

    // TAMPIL 1 BUKU (READ ONE)
    public function tampilkanSatu($id) {
        $query = "SELECT * FROM $this->table_name WHERE id=? LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            $this->id = $row['id'];
            $this->judul = $row['judul'];
            $this->penulis = $row['penulis'];
            $this->tahun_terbit = $row['tahun_terbit'];
            return true;
        }
        return false;
    }

    // TAMBAH BUKU (CREATE)
    public function tambah() {
        $query = "INSERT INTO $this->table_name (judul, penulis, tahun_terbit) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);

        $stmt->bind_param("ssi", $this->judul, $this->penulis, $this->tahun_terbit);
        return $stmt->execute();
    }

    // UBAH BUKU (UPDATE)
    public function ubah() {
        $query = "UPDATE $this->table_name SET judul=?, penulis=?, tahun_terbit=? WHERE id=?";
        $stmt = $this->db->prepare($query);

        $stmt->bind_param("ssii", $this->judul, $this->penulis, $this->tahun_terbit, $this->id);
        return $stmt->execute();
    }

    // HAPUS BUKU (DELETE)
    public function hapus($id) {
        $query = "DELETE FROM $this->table_name WHERE id=?";
        $stmt = $this->db->prepare($query);

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
