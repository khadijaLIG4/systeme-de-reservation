<?php

abstract class Controller {
    protected function render($view, $data = []) {
        extract($data);
        
        $viewPath = __DIR__ . '/../app/views/' . $view . '.php';
        
        if (!file_exists($viewPath)) {
            throw new Exception("View not found: $view");
        }

        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        include __DIR__ . '/../app/views/shared/header.php';
        echo $content;
        include __DIR__ . '/../app/views/shared/footer.php';
    }

    protected function redirect($url) {
        header("Location: $url");
        exit;
    }

    protected function requireRole($role) {
        if (!Session::isLogged()) {
            $this->redirect('index.php?url=auth/login');
        }

        if (!Session::hasRole($role)) {
            Session::setFlash('error', 'Accès non autorisé');
            $this->redirect('index.php?url=auth/login');
        }
    }

    protected function requireLogin() {
        if (!Session::isLogged()) {
            $this->redirect('index.php?url=auth/login');
        }
    }

    protected function validateCSRF() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Session::verifyCSRFToken($token)) {
                Session::setFlash('error', 'Token de sécurité invalide');
                $this->redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
            }
        }
    }

    protected function sanitize($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    protected function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    protected function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    protected function isFutureDate($date) {
        return strtotime($date) >= strtotime(date('Y-m-d'));
    }

    protected function isMoreThan24Hours($date) {
        $reservationTime = strtotime($date);
        $currentTime = time();
        $hoursDifference = ($reservationTime - $currentTime) / 3600;
        return $hoursDifference >= 24;
    }
}
