<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);

$errors = [];

if (!Validator::string($_POST['body'], 1, 500)) {
  $errors['body'] = 'The Description must be between 1 and 500 characters';
}

if (!empty($errors)) {
  return view('notes/create.view.php', ['heading' => 'Create Note', 'errors' => $errors]);
}


$userId = currentUserId();

authorize($userId > 0);

$db->query('INSERT INTO notes (body, user_id) VALUES (:body, :user_id)', [
  ':body' => $_POST['body'],
  ':user_id' => $userId,
]);

header('Location: /notes');

exit();

