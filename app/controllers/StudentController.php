<?php

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/View.php';

class StudentController {

  public function dashboard() {
    Auth::check(); // middleware simple
    View::render('student/dashboard');
  }

}