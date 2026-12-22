<?php

// Путь к локальному файлу от корня сайта, например /css/style.css.
function siteAssetUrl(string $path): string
{
    $file = dirname(__DIR__).$path;
    $version = is_file($file) ? filemtime($file) : false;
    return $version === false ? $path : $path.'?v='.$version;
}
