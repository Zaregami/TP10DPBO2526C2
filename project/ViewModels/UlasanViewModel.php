<?php
require_once 'BaseViewModel.php';

class UlasanViewModel extends BaseViewModel {
    private $model;
    private $buku; // buat dropdown buku

    public function __construct($model, $buku) {
        $this->model = $model;
        $this->buku = $buku;
    }

    public function index() {
        $rows = '';
        foreach ($this->model->all() as $u) {
            $rows .= $this->bind($this->load('ulasan_row'), [
                'id' => $u['id'], 'buku' => $u['buku'], 'pengulas' => $u['pengulas'],
                'rating' => $u['rating'], 'komentar' => $u['komentar']
            ]);
        }
        $content = $this->bind($this->load('ulasan_list'), [], ['rows' => $rows]);
        return $this->layout('Ulasan', $content, 'ulasan');
    }

    public function form($id = null) {
        $u = $id ? $this->model->find($id)
                 : ['id' => '', 'buku_id' => '', 'pengulas' => '', 'rating' => '', 'komentar' => ''];
        $content = $this->bind($this->load('ulasan_form'), [
            'id' => $u['id'], 'pengulas' => $u['pengulas'], 'rating' => $u['rating'],
            'komentar' => $u['komentar'],
            'judul_form' => $id ? 'Edit Ulasan' : 'Tambah Ulasan'
        ], [
            'opsi_buku' => $this->options($this->buku->all(), 'judul', $u['buku_id'])
        ]);
        return $this->layout('Ulasan', $content, 'ulasan');
    }

    public function save($post) {
        if (!empty($post['id']))
            $this->model->update($post['id'], $post['buku_id'], $post['pengulas'], $post['rating'], $post['komentar']);
        else
            $this->model->create($post['buku_id'], $post['pengulas'], $post['rating'], $post['komentar']);
    }

    public function delete($id) { $this->model->delete($id); }
}
