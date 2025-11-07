<?php

const BASE_URL = '/~gvb23154';
const BASE_PATH = __DIR__ . '/..';

function url($path = '') {
    return BASE_URL . $path;
}

function redirect($path) {
    header("Location: " . url($path));
    exit;
}