<?php
require_once 'BaseViewModel.php';

class PenulisViewModel extends BaseViewModel {
    private $model;
    public function __construct($model) { $this->model = $model; }

    // halaman daftar
    public function index() {
        $rows = '';
        foreach ($this->model->all() as $p) {
            $rows .= $this->bind($this->load('penulis_row'), [
                'id' => $p['id'], 'nama' => $p['nama'], 'negara' => $p['negara']
            ]);
        }
        $content = $this->bind($this->load('penulis_list'), [], ['rows' => $rows]);
        return $this->layout('Penulis', $content, 'penulis');
    }

    // form tambah / edit
    public function form($id = null) {
        $p = $id ? $this->model->find($id) : ['id' => '', 'nama' => '', 'negara' => ''];
        $content = $this->bind($this->load('penulis_form'), [
            'id' => $p['id'], 'nama' => $p['nama'], 'negara' => $p['negara'],
            'judul_form' => $id ? 'Edit Penulis' : 'Tambah Penulis'
        ]);
        return $this->layout('Penulis', $content, 'penulis');
    }

    public function save($post) {
        if (!empty($post['id'])) $this->model->update($post['id'], $post['nama'], $post['negara']);
        else $this->model->create($post['nama'], $post['negara']);
    }

    public function delete($id) { $this->model->delete($id); }
}
