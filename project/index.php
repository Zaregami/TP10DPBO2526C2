<?php
// entry point + router: baca ?entity=...&action=..., panggil viewmodel yang sesuai
require_once 'config/database.php';
require_once 'Models/Penulis.php';
require_once 'Models/Kategori.php';
require_once 'Models/Buku.php';
require_once 'Models/Ulasan.php';
require_once 'ViewModels/PenulisViewModel.php';
require_once 'ViewModels/KategoriViewModel.php';
require_once 'ViewModels/BukuViewModel.php';
require_once 'ViewModels/UlasanViewModel.php';

$db = Database::connect();

// bikin model
$penulis  = new Penulis($db);
$kategori = new Kategori($db);
$buku     = new Buku($db);
$ulasan   = new Ulasan($db);

// bikin viewmodel (yang butuh dropdown dikasih model tambahan)
$vms = [
    'penulis'  => new PenulisViewModel($penulis),
    'kategori' => new KategoriViewModel($kategori),
    'buku'     => new BukuViewModel($buku, $penulis, $kategori),
    'ulasan'   => new UlasanViewModel($ulasan, $buku),
];

$entity = $_GET['entity'] ?? 'buku';
$action = $_GET['action'] ?? 'list';
$id     = $_GET['id'] ?? null;

if (!isset($vms[$entity])) $entity = 'buku';
$vm = $vms[$entity];

switch ($action) {
    case 'create':
        echo $vm->form();
        break;
    case 'edit':
        echo $vm->form($id);
        break;
    case 'save':
        $vm->save($_POST);
        header("Location: index.php?entity=$entity");
        break;
    case 'delete':
        $vm->delete($id);
        header("Location: index.php?entity=$entity");
        break;
    default:
        echo $vm->index();
}
