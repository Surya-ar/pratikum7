<?php
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

function rupiah($angka): string
{
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}
