<?php

use Core\App;
use Core\Database;
use Core\Response;

function dd($value) {
  echo "<pre>";
  var_dump($value);
  echo "</pre>";

  die();
}

function urlIs($value) {
  return $_SERVER['REQUEST_URI'] === $value;
}

function abort($code = 404): void {
  http_response_code($code);
  require_once basePath("views/{$code}.php");
  die();
}

function authorize($condition, $status = Response::FORBIDDEN) {
  if (!$condition) {
    abort($status);
  }
}

function basePath($path) {
  return BASE_PATH . $path;
}

function view($path, $attributes = []) {
  extract($attributes);
  require_once basePath('views/' . $path);
}

function redirect($path) {
  header("Location: {$path}");
  exit();
}

function old($key, $default = '') {
  return Core\Session::get('old')[$key] ?? $default;
}

function currentUserId(): int {
  $sessionUser = $_SESSION['user'] ?? null;
  if (!is_array($sessionUser) || ($sessionUser['email'] ?? '') === '') {
    return 0;
  }

  if (!empty($sessionUser['id'])) {
    return (int) $sessionUser['id'];
  }

  $user = App::resolve(Database::class)->query(
    'select id from users where email = :email',
    [':email' => $sessionUser['email']],
  )->find();

  if (!$user) {
    return 0;
  }

  $_SESSION['user']['id'] = (int) $user['id'];

  return (int) $_SESSION['user']['id'];
}
