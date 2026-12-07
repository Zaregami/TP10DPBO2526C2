<?php
require_once 'BaseViewModel.php';

class KategoriViewModel extends BaseViewModel {
    private $model;
    public function __construct($model) { $this->model = $model; }

    public function index() {
        $rows = '';
        foreach ($this->model->all() as $k) {
            $rows .= $this->bind($this->load('kategori_row'), [
                'id' => $k['id'], 'nama' => $k['nama'], 'deskripsi' => $k['deskripsi']
            ]);
        }
        $content = $this->bind($this->load('kategori_list'), [], ['rows' => $rows]);
        return $this->layout('Kategori', $content, 'kategori');
    }

    public function form($id = null) {
        $k = $id ? $this->model->find($id) : ['id' => '', 'nama' => '', 'deskripsi' => ''];
        $content = $this->bind($this->load('kategori_form'), [
            'id' => $k['id'], 'nama' => $k['nama'], 'deskripsi' => $k['deskripsi'],
            'judul_form' => $id ? 'Edit Kategori' : 'Tambah Kategori'
        ]);
        return $this->layout('Kategori', $content, 'kategori');
    }

    public function save($post) {
        if (!empty($post['id'])) $this->model->update($post['id'], $post['nama'], $post['deskripsi']);
        else $this->model->create($post['nama'], $post['deskripsi']);
    }

    public function delete($id) { $this->model->delete($id); }
}
