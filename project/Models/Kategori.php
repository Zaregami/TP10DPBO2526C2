<?php
class Kategori {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function all() {
        return $this->db->query("SELECT * FROM kategori ORDER BY id")->fetchAll();
    }
    public function find($id) {
        $s = $this->db->prepare("SELECT * FROM kategori WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch();
    }
    public function create($nama, $deskripsi) {
        $s = $this->db->prepare("INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)");
        $s->execute([$nama, $deskripsi]);
    }
    public function update($id, $nama, $deskripsi) {
        $s = $this->db->prepare("UPDATE kategori SET nama = ?, deskripsi = ? WHERE id = ?");
        $s->execute([$nama, $deskripsi, $id]);
    }
    public function delete($id) {
        $s = $this->db->prepare("DELETE FROM kategori WHERE id = ?");
        $s->execute([$id]);
    }
}
