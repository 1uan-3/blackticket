<?php
function money_fmt(int $value): string
{
    return number_format($value, 0, ',', '.') . 'đ';
}

function slugify(string $str): string
{
    $str = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
    $str = preg_replace('~[^\\pL\\d]+~u', '-', $str);
    $str = trim($str, '-');
    $str = strtolower($str);
    $str = preg_replace('~[^-a-z0-9]+~', '', $str);
    return $str ?: 'n-a';
}

function base_url(string $path = ''): string
{
    $config = require __DIR__ . '/config.php';
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

