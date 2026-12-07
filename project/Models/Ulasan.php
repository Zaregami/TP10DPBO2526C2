<?php
class Ulasan {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function all() {
        $sql = "SELECT u.*, b.judul AS buku
                FROM ulasan u
                JOIN buku b ON u.buku_id = b.id
                ORDER BY u.id";
        return $this->db->query($sql)->fetchAll();
    }
    public function find($id) {
        $s = $this->db->prepare("SELECT * FROM ulasan WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch();
    }
    public function create($buku_id, $pengulas, $rating, $komentar) {
        $s = $this->db->prepare("INSERT INTO ulasan (buku_id, pengulas, rating, komentar) VALUES (?, ?, ?, ?)");
        $s->execute([$buku_id, $pengulas, $rating, $komentar]);
    }
    public function update($id, $buku_id, $pengulas, $rating, $komentar) {
        $s = $this->db->prepare("UPDATE ulasan SET buku_id = ?, pengulas = ?, rating = ?, komentar = ? WHERE id = ?");
        $s->execute([$buku_id, $pengulas, $rating, $komentar, $id]);
    }
    public function delete($id) {
        $s = $this->db->prepare("DELETE FROM ulasan WHERE id = ?");
        $s->execute([$id]);
    }
}
