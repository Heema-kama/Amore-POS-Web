<?php
require_once __DIR__ . '/menuhelper.php';

function getActiveMenus()
{
    $firestore = getFirestore();
    $menusRef = $firestore->collection('menus');
    $menus = $menusRef->documents();

    $menuList = [];
    foreach ($menus as $menu) {
        if ($menu->exists()) {
            $data = $menu->data();

            if (menuAktif($data)) {
                $menuList[] = [
                    'id' => $menu->id(),
                    'nama' => $data['nama'] ?? 'Tanpa Nama',
                    'harga' => $data['harga_jual'] ?? 0,
                    'gambar_url' => resolveFoto($data, $menu->id()),
                    'kategori' => $data['kategori'] ?? '',
                    'stok' => ambilStok($data)
                ];
            }
        }
    }
    return $menuList;
}
?>