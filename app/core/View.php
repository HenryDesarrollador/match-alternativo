<?php

class View {

	public static function render($path, $data = []) {
		if (!empty($data) && is_array($data)) {
			extract($data);
		}

		$header = __DIR__ . '/../views/layouts/header.php';
		$footer = __DIR__ . '/../views/layouts/footer.php';
		$viewFile = __DIR__ . '/../views/' . $path . '.php';

		if (file_exists($header)) {
			require $header;
		}

		if (file_exists($viewFile)) {
			require $viewFile;
		} else {
			echo "View not found: " . htmlspecialchars($viewFile);
		}

		if (file_exists($footer)) {
			require $footer;
		}
	}

}

