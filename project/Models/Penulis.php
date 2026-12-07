<?php
// model = urusan query ke db aja, ga ada html
class Penulis {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function all() {
        return $this->db->query("SELECT * FROM penulis ORDER BY id")->fetchAll();
    }
    public function find($id) {
        $s = $this->db->prepare("SELECT * FROM penulis WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch();
    }
    public function create($nama, $negara) {
        $s = $this->db->prepare("INSERT INTO penulis (nama, negara) VALUES (?, ?)");
        $s->execute([$nama, $negara]);
    }
    public function update($id, $nama, $negara) {
        $s = $this->db->prepare("UPDATE penulis SET nama = ?, negara = ? WHERE id = ?");
        $s->execute([$nama, $negara, $id]);
    }
    public function delete($id) {
        $s = $this->db->prepare("DELETE FROM penulis WHERE id = ?");
        $s->execute([$id]);
    }
}
