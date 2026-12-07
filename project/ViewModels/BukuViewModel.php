<?php
require_once 'BaseViewModel.php';

class BukuViewModel extends BaseViewModel {
    private $model;
    private $penulis;   // dipake buat dropdown
    private $kategori;  // dipake buat dropdown

    public function __construct($model, $penulis, $kategori) {
        $this->model = $model;
        $this->penulis = $penulis;
        $this->kategori = $kategori;
    }

    public function index() {
        $rows = '';
        foreach ($this->model->all() as $b) {
            $rows .= $this->bind($this->load('buku_row'), [
                'id' => $b['id'], 'judul' => $b['judul'], 'tahun' => $b['tahun'],
                'penulis' => $b['penulis'], 'kategori' => $b['kategori']
            ]);
        }
        $content = $this->bind($this->load('buku_list'), [], ['rows' => $rows]);
        return $this->layout('Buku', $content, 'buku');
    }

    public function form($id = null) {
        $b = $id ? $this->model->find($id)
                 : ['id' => '', 'judul' => '', 'tahun' => '', 'penulis_id' => '', 'kategori_id' => ''];
        $content = $this->bind($this->load('buku_form'), [
            'id' => $b['id'], 'judul' => $b['judul'], 'tahun' => $b['tahun'],
            'judul_form' => $id ? 'Edit Buku' : 'Tambah Buku'
        ], [
            'opsi_penulis'  => $this->options($this->penulis->all(), 'nama', $b['penulis_id']),
            'opsi_kategori' => $this->options($this->kategori->all(), 'nama', $b['kategori_id'])
        ]);
        return $this->layout('Buku', $content, 'buku');
    }

    public function save($post) {
        if (!empty($post['id']))
            $this->model->update($post['id'], $post['judul'], $post['tahun'], $post['penulis_id'], $post['kategori_id']);
        else
            $this->model->create($post['judul'], $post['tahun'], $post['penulis_id'], $post['kategori_id']);
    }

    public function delete($id) { $this->model->delete($id); }
}
