<?php

namespace Http\Forms;

use Core\Validator;
use Core\ValidationException;

class RegistrationForm {
  protected $errors = [];

  public function __construct(public array $attributes) {
    if (!Validator::email($attributes['email'])) {
      $this->errors['email'] = 'Please provide a valid email address';
    }

    if (!Validator::string($attributes['password'], 7, 255)) {
      $this->errors['password'] = 'Please provide a password with at least 7 characters';
    }
  }

  public static function validate(array $attributes) {
    $instance = new static($attributes);
    return $instance->failed() ? $instance->throw() : $instance;
  }

  public function throw(): void {
    ValidationException::throw($this->errors(), $this->attributes);
  }

  public function failed(): int {
    return count($this->errors);
  }

  public function errors(): array {
    return $this->errors;
  }

  public function error(string $field, string $message): static {
    $this->errors[$field] = $message;
    return $this;
  }
}
