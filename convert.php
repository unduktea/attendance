<?php
function to_snake_case($input) {
    $pattern = '/([a-z0-9])([A-Z])/';
    $snake = preg_replace($pattern, '$1_$2', $input);
    return strtolower($snake);
}

$inputFile  = "script_mysql_clean.sql";
$outputFile = "script_mysql_final.sql";

$content = file_get_contents($inputFile);

// Cari semua nama tabel
preg_match_all('/(?:CREATE TABLE|INSERT INTO)\s+(\w+)/i', $content, $matches);

$tables = array_unique($matches[1]);

// Mapping nama lama -> snake_case
foreach ($tables as $tbl) {
    $snake = to_snake_case($tbl);
    $content = preg_replace('/\b' . $tbl . '\b/', $snake, $content);
}

// Tambahkan ENGINE + CHARSET ke setiap CREATE TABLE
$content = preg_replace(
    "/\);\s*/",
    ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\n",
    $content
);

file_put_contents($outputFile, $content);

echo "Konversi selesai! Hasil tersimpan di $outputFile\n";
