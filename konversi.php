<?php
function to_snake_case($input) {
    $pattern = '/([a-z0-9])([A-Z])/';
    $snake = preg_replace($pattern, '$1_$2', $input);
    return strtolower($snake);
}

$inputFile  = "script_mysql_final_fixed5.sql";   // file input (sudah bisa diimport)
$outputFile = "script_mysql_final_snake.sql";    // file output snake_case

$content = file_get_contents($inputFile);

// --- Ubah nama tabel di CREATE, INSERT, ALTER ---
preg_match_all('/(?:CREATE TABLE|INSERT INTO|ALTER TABLE)\s+(\w+)/i', $content, $matches);
$tables = array_unique($matches[1]);

foreach ($tables as $tbl) {
    $snake = to_snake_case($tbl);
    $content = preg_replace('/\b' . $tbl . '\b/', $snake, $content);
}

// --- Ubah kolom di CREATE TABLE ---
$content = preg_replace_callback(
    '/CREATE TABLE\s+(\w+)\s*\((.*?)\)\s*ENGINE/si',
    function ($matches) {
        $table = $matches[1];
        $cols  = $matches[2];
        $lines = explode("\n", $cols);
        foreach ($lines as &$line) {
            $trim = trim($line);
            // Ambil nama kolom sebelum spasi pertama
            if (preg_match('/^(\w+)\s+/', $trim, $m)) {
                $colOld = $m[1];
                // Jangan ubah kalau PRIMARY, FOREIGN, KEY, CONSTRAINT
                if (!in_array(strtoupper($colOld), ['PRIMARY','FOREIGN','KEY','CONSTRAINT'])) {
                    $colNew = to_snake_case($colOld);
                    // Ganti hanya di awal baris
                    $line = preg_replace('/^' . $colOld . '\b/', $colNew, $line);
                }
            }
        }
        return "CREATE TABLE $table (\n" . implode("\n", $lines) . ")\nENGINE";
    },
    $content
);

// --- Ubah kolom di INSERT INTO ---
$content = preg_replace_callback(
    '/INSERT INTO\s+(\w+)\s*\((.*?)\)\s*VALUES/si',
    function ($matches) {
        $table = $matches[1];
        $cols = array_map('trim', explode(",", $matches[2]));
        $cols = array_map('to_snake_case', $cols);
        return "INSERT INTO $table (" . implode(", ", $cols) . ") VALUES";
    },
    $content
);

// --- Ubah kolom di ALTER TABLE PRIMARY KEY ---
$content = preg_replace_callback(
    '/ALTER TABLE\s+(\w+)\s+ADD PRIMARY KEY\s*\((.*?)\);/si',
    function ($matches) {
        $table = $matches[1];
        $cols = array_map('trim', explode(",", $matches[2]));
        $cols = array_map(function($c){ return to_snake_case(preg_replace('/\s+/', '', $c)); }, $cols);
        return "ALTER TABLE $table ADD PRIMARY KEY (" . implode(", ", $cols) . ");";
    },
    $content
);

// Simpan hasil
file_put_contents($outputFile, $content);

echo "✅ Konversi ke snake_case selesai. Hasil: $outputFile\n";
