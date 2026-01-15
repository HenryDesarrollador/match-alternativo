<?php

class Auth {

	public static function check() {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (empty($_SESSION['user'])) {
			header('Location: /');
			exit;
		}
	}

}

