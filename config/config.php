<?php

use JetBrains\PhpStorm\NoReturn;

const BASE_URL = '/~gvb23154';

function url($path = ''): string
{
    return BASE_URL . $path;
}

#[NoReturn]
function redirect($path): void
{
    header("Location: " . url($path));
    exit;
}