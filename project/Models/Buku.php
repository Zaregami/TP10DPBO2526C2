<?php
class Buku {
    private $db;
    public function __construct($db) { $this->db = $db; }

    // join biar nama penulis & kategori ikut kebawa
    public function all() {
        $sql = "SELECT b.*, p.nama AS penulis, k.nama AS kategori
                FROM buku b
                JOIN penulis p ON b.penulis_id = p.id
                JOIN kategori k ON b.kategori_id = k.id
                ORDER BY b.id";
        return $this->db->query($sql)->fetchAll();
    }
    public function find($id) {
        $s = $this->db->prepare("SELECT * FROM buku WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch();
    }
    public function create($judul, $tahun, $penulis_id, $kategori_id) {
        $s = $this->db->prepare("INSERT INTO buku (judul, tahun, penulis_id, kategori_id) VALUES (?, ?, ?, ?)");
        $s->execute([$judul, $tahun, $penulis_id, $kategori_id]);
    }
    public function update($id, $judul, $tahun, $penulis_id, $kategori_id) {
        $s = $this->db->prepare("UPDATE buku SET judul = ?, tahun = ?, penulis_id = ?, kategori_id = ? WHERE id = ?");
        $s->execute([$judul, $tahun, $penulis_id, $kategori_id, $id]);
    }
    public function delete($id) {
        $s = $this->db->prepare("DELETE FROM buku WHERE id = ?");
        $s->execute([$id]);
    }
}
