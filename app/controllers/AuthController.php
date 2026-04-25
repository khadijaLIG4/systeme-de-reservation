<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Session.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        if (Session::isLogged()) {
            $this->redirectBasedOnRole();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $login = $this->sanitize($_POST['login'] ?? '');
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';

            $errors = [];

            if (empty($login)) {
                $errors['login'] = 'Le login est requis';
            }

            if (empty($mot_de_passe)) {
                $errors['mot_de_passe'] = 'Le mot de passe est requis';
            }

            if (empty($errors)) {
                $user = $this->userModel->findByLogin($login);

                if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
                    Session::set('user_id', $user['id']);
                    Session::set('user_role', $user['role']);
                    Session::set('user_nom', $user['nom']);
                    Session::setFlash('success', 'Connexion réussie');
                    $this->redirectBasedOnRole();
                } else {
                    $errors['login'] = 'Login ou mot de passe incorrect';
                }
            }

            $this->render('auth/login', [
                'errors' => $errors,
                'old' => ['login' => $login]
            ]);
        } else {
            $this->render('auth/login');
        }
    }

    public function register() {
        if (Session::isLogged()) {
            $this->redirectBasedOnRole();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $nom = $this->sanitize($_POST['nom'] ?? '');
            $email = $this->sanitize($_POST['email'] ?? '');
            $login = $this->sanitize($_POST['login'] ?? '');
            $mot_de_passe = $_POST['mot_de_passe'] ?? '';
            $mot_de_passe_confirm = $_POST['mot_de_passe_confirm'] ?? '';

            $errors = [];

            if (empty($nom)) {
                $errors['nom'] = 'Le nom est requis';
            } elseif (strlen($nom) < 3) {
                $errors['nom'] = 'Le nom doit contenir au moins 3 caractères';
            }

            if (empty($email)) {
                $errors['email'] = 'L\'email est requis';
            } elseif (!$this->validateEmail($email)) {
                $errors['email'] = 'L\'email n\'est pas valide';
            } elseif ($this->userModel->findByEmail($email)) {
                $errors['email'] = 'Cet email est déjà utilisé';
            }

            if (empty($login)) {
                $errors['login'] = 'Le login est requis';
            } elseif (strlen($login) < 3) {
                $errors['login'] = 'Le login doit contenir au moins 3 caractères';
            } elseif ($this->userModel->findByLogin($login)) {
                $errors['login'] = 'Ce login est déjà utilisé';
            }

            if (empty($mot_de_passe)) {
                $errors['mot_de_passe'] = 'Le mot de passe est requis';
            } elseif (strlen($mot_de_passe) < 6) {
                $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères';
            }

            if ($mot_de_passe !== $mot_de_passe_confirm) {
                $errors['mot_de_passe_confirm'] = 'Les mots de passe ne correspondent pas';
            }

            if (empty($errors)) {
                $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                $userData = [
                    'nom' => $nom,
                    'email' => $email,
                    'login' => $login,
                    'mot_de_passe' => $hashed_password,
                    'role' => 'membre'
                ];

                if ($this->userModel->create($userData)) {
                    Session::setFlash('success', 'Inscription réussie. Vous pouvez maintenant vous connecter.');
                    $this->redirect('index.php?url=auth/login');
                } else {
                    $errors['general'] = 'Une erreur est survenue lors de l\'inscription';
                }
            }

            $this->render('auth/register', [
                'errors' => $errors,
                'old' => [
                    'nom' => $nom,
                    'email' => $email,
                    'login' => $login
                ]
            ]);
        } else {
            $this->render('auth/register');
        }
    }

    public function logout() {
        Session::destroy();
        Session::setFlash('success', 'Déconnexion réussie');
        $this->redirect('index.php?url=auth/login');
    }

    private function redirectBasedOnRole() {
        $role = Session::get('user_role');
        
        switch ($role) {
            case 'administrateur':
                $this->redirect('index.php?url=admin/dashboard');
                break;
            case 'employe':
                $this->redirect('index.php?url=employe/dashboard');
                break;
            case 'membre':
                $this->redirect('index.php?url=membre/salles');
                break;
            default:
                $this->redirect('index.php?url=auth/login');
        }
    }
}
