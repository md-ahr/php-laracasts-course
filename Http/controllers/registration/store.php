<?php

use Core\App;
use Core\Authenticator;
use Core\Database;
use Http\Forms\RegistrationForm;

$form = RegistrationForm::validate($attributes = [
  'email' => $_POST['email'],
  'password' => $_POST['password'],
]);

$db = App::resolve(Database::class);

$user = $db->query('select * from users where email = :email', [
  ':email' => $attributes['email'],
])->find();

if ($user) {
  $form->error('email', 'This email is already in use')->throw();
}

$db->query('insert into users (email, password) values (:email, :password)', [
  ':email' => $attributes['email'],
  ':password' => password_hash($attributes['password'], PASSWORD_BCRYPT),
]);

$userId = (int) $db->connection->lastInsertId();

(new Authenticator)->login([
  'email' => $attributes['email'],
  'id' => $userId,
]);

redirect('/');
