<?php

class StudentController {

  public function dashboard() {
    Auth::check(); // middleware simple
    View::render('student/dashboard');
  }

}