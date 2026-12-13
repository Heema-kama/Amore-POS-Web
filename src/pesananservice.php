<?php
require_once __DIR__ . '/ratelimiter.php';
require_once __DIR__ . '/pengaturanservice.php';
require_once __DIR__ . '/menuhelper.php';

class PesananException extends Exception
{
}

const KURANGI_STOK_SAAT_PESAN = false;

function buatPesananBaru($namaPembeli, $cartItems)
{
    $limiter = new RateLimiter();
    if (!$limiter->check('checkout', 3, 60)) {
        $sisa = $limiter->getRemainingTime('checkout', 60);
        throw new PesananException("Terlalu banyak percobaan. Silakan tunggu $sisa detik lagi.");
    }

    $pengaturan = getPengaturanToko();
    if (isset($pengaturan['status_buka']) && $pengaturan['status_buka'] === false) {
        throw new PesananException("Maaf, toko sedang tutup. Silakan pesan kembali nanti.");
    }

    $diminta = [];
    foreach ((array) $cartItems as $item) {
        $id = isset($item['id']) ? (string) $item['id'] : '';
        $qty = (int) ($item['qty'] ?? 0);
        if ($id === '' || $qty < 1)
            continue;
        if ($qty > 99)
            throw new PesananException("Jumlah pesanan terlalu besar.");
        $diminta[$id] = ($diminta[$id] ?? 0) + $qty;
    }
    if (empty($diminta))
        throw new PesananException("Keranjang masih kosong.");
    if (count($diminta) > 50)
        throw new PesananException("Terlalu banyak jenis menu dalam satu pesanan.");

    $firestore = getFirestore();
    $pesananRef = $firestore->collection('pesanan')->newDocument();
    $pajak = $pengaturan['pajak'] ?? 0;
    $biayaLayanan = $pengaturan['biaya_layanan'] ?? 0;

    $firestore->runTransaction(function ($t) use ($firestore, $pesananRef, $diminta, $namaPembeli, $pajak, $biayaLayanan) {
        $menus = [];
        foreach ($diminta as $id => $qty) {
            $ref = $firestore->collection('menus')->document($id);
            $snap = $t->snapshot($ref);
            if (!$snap->exists())
                throw new PesananException("Ada menu yang sudah tidak tersedia. Muat ulang halaman.");
            $menus[$id] = ['ref' => $ref, 'data' => $snap->data()];
        }

        $total = 0;
        $itemsForDb = [];
        $updates = [];
        foreach ($diminta as $id => $qty) {
            $data = $menus[$id]['data'];
            $nama = $data['nama'] ?? 'Menu';
            if (!menuAktif($data))
                throw new PesananException("$nama sudah tidak tersedia.");

            $harga = (int) ($data['harga_jual'] ?? 0);

            $field = cariFieldStok($data);
            if ($field !== null) {
                $stokLama = (int) $data[$field];
                if ($stokLama < $qty) {
                    throw new PesananException($stokLama <= 0
                        ? "$nama sudah habis."
                        : "Stok $nama tinggal $stokLama porsi.");
                }
                $baru = $stokLama - $qty;
                if (is_string($data[$field]))
                    $baru = (string) $baru;
                elseif (is_float($data[$field]))
                    $baru = (float) $baru;
                if (KURANGI_STOK_SAAT_PESAN)
                    $updates[] = [$menus[$id]['ref'], $field, $baru];
            }

            $subtotal = $harga * $qty;
            $total += $subtotal;
            $itemsForDb[] = [
                'menu_id' => $id,
                'nama' => $nama,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => (int) $subtotal
            ];
        }

        foreach ($updates as list($ref, $field, $baru)) {
            $t->update($ref, [['path' => $field, 'value' => $baru]]);
        }

        $totalAkhir = $total + ($total * ($pajak / 100)) + $biayaLayanan;

        $t->create($pesananRef, [
            'nama_pembeli' => $namaPembeli,
            'items' => $itemsForDb,
            'subtotal' => $total,
            'pajak' => $pajak,
            'biaya_layanan' => $biayaLayanan,
            'total' => (int) $totalAkhir,
            'status' => 'Menunggu Konfirmasi',
            'waktu' => new \Google\Cloud\Core\Timestamp(new \DateTime()),
            'sumber' => 'Web Pembeli'
        ]);
    });

    return $pesananRef->id();
}
?>