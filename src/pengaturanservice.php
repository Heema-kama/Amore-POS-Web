<?php

function getPengaturanToko()
{
    $firestore = getFirestore();
    $docRef = $firestore->collection('pengaturan')->document('toko');
    $snapshot = $docRef->snapshot();

    if ($snapshot->exists()) {
        return $snapshot->data();
    }

    return [
        'nama_toko' => 'Mie Ayam & Bakso Amore',
        'alamat' => 'Jl. Contoh No. 123',
        'no_telp' => '08123456789',
        'pajak' => 0,
        'biaya_layanan' => 0,
        'status_buka' => true,
    ];
}
?>