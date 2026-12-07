<?php
// helper bareng buat semua viewmodel: baca template, bind placeholder, sanitasi
class BaseViewModel {

    // ambil file html dari folder Views
    protected function load($name) {
        return file_get_contents(__DIR__ . '/../Views/' . $name . '.html');
    }

    // ganti {{key}} dengan nilai. $data di-sanitasi, $raw dipasang apa adanya (html hasil render)
    protected function bind($tpl, $data, $raw = []) {
        foreach ($data as $key => $val) {
            $tpl = str_replace('{{' . $key . '}}', htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8'), $tpl);
        }
        foreach ($raw as $key => $val) {
            $tpl = str_replace('{{' . $key . '}}', $val, $tpl);
        }
        return $tpl;
    }

    // bikin <option> buat dropdown fk
    protected function options($rows, $labelKey, $selectedId) {
        $out = '';
        foreach ($rows as $r) {
            $opt = $this->load('option');
            $out .= $this->bind($opt, [
                'value'    => $r['id'],
                'label'    => $r[$labelKey],
                'selected' => ($r['id'] == $selectedId) ? 'selected' : ''
            ]);
        }
        return $out;
    }

    // bungkus konten ke layout utama
    public function layout($title, $content, $active) {
        $tpl = $this->load('layout');
        $tpl = $this->bind($tpl, ['title' => $title, 'active' => $active], ['content' => $content]);
        return $tpl;
    }
}
