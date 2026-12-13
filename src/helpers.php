<?php

function formatRupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function sanitizeInput($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
}
?>