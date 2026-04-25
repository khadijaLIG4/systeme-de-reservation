<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Salle.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Session.php';

class AdminController extends Controller {
    private $userModel;
    private $salleModel;
    private $reservationModel;

    public function __construct() {
        $this->requireRole('administrateur');
        $this->userModel = new User();
        $this->salleModel = new Salle();
        $this->reservationModel = new Reservation();
    }

    public function dashboard() {
        $stats = [
            'total_salles' => count($this->salleModel->findAll()),
            'total_employes' => count($this->userModel->getEmployees()),
            'total_reservations' => count($this->reservationModel->findAll()),
            'reservations_today' => count($this->reservationModel->findAll(['date' => date('Y-m-d')]))
        ];

        $recentReservations = array_slice($this->reservationModel->findAll(), 0, 5);

        $this->render('admin/dashboard', [
            'stats' => $stats,
            'recentReservations' => $recentReservations
        ]);
    }

    // Salles management
    public function salles() {
        $filters = [];
        
        if (!empty($_GET['search'])) {
            $filters['search'] = $this->sanitize($_GET['search']);
        }
        
        if (!empty($_GET['type'])) {
            $filters['type'] = $this->sanitize($_GET['type']);
        }

        $salles = $this->salleModel->findAll($filters);
        $types = $this->salleModel->getTypes();

        foreach ($salles as &$salle) {
            $salle['reservation_count'] = $this->salleModel->countReservations($salle['id']);
        }

        $this->render('admin/salles/list', [
            'salles' => $salles,
            'types' => $types,
            'filters' => $filters
        ]);
    }

    public function addSalle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $nom = $this->sanitize($_POST['nom'] ?? '');
            $description = $this->sanitize($_POST['description'] ?? '');
            $capacite = intval($_POST['capacite'] ?? 0);
            $type_salle = $this->sanitize($_POST['type_salle'] ?? '');
            $equipements = $this->sanitize($_POST['equipements'] ?? '');

            $errors = [];

            if (empty($nom)) {
                $errors['nom'] = 'Le nom est requis';
            } elseif (strlen($nom) < 3) {
                $errors['nom'] = 'Le nom doit contenir au moins 3 caractères';
            } elseif ($this->salleModel->existsByName($nom)) {
                $errors['nom'] = 'Ce nom de salle existe déjà';
            }

            if (!empty($description) && strlen($description) < 20) {
                $errors['description'] = 'La description doit contenir au moins 20 caractères si elle est fournie';
            }

            if ($capacite < 1 || $capacite > 500) {
                $errors['capacite'] = 'La capacité doit être entre 1 et 500';
            }

            if (empty($type_salle)) {
                $errors['type_salle'] = 'Le type de salle est requis';
            }

            if (empty($errors)) {
                $data = [
                    'nom' => $nom,
                    'description' => $description,
                    'capacite' => $capacite,
                    'type_salle' => $type_salle,
                    'equipements' => $equipements
                ];

                if ($this->salleModel->create($data)) {
                    Session::setFlash('success', 'Salle ajoutée avec succès');
                    $this->redirect('index.php?url=admin/salles');
                } else {
                    $errors['general'] = 'Une erreur est survenue lors de l\'ajout';
                }
            }

            $this->render('admin/salles/add', [
                'errors' => $errors,
                'old' => [
                    'nom' => $nom,
                    'description' => $description,
                    'capacite' => $capacite,
                    'type_salle' => $type_salle,
                    'equipements' => $equipements
                ]
            ]);
        } else {
            $this->render('admin/salles/add');
        }
    }

    public function editSalle($id) {
        $salle = $this->salleModel->findById($id);
        if (!$salle) {
            Session::setFlash('error', 'Salle non trouvée');
            $this->redirect('index.php?url=admin/salles');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $nom = $this->sanitize($_POST['nom'] ?? '');
            $description = $this->sanitize($_POST['description'] ?? '');
            $capacite = intval($_POST['capacite'] ?? 0);
            $type_salle = $this->sanitize($_POST['type_salle'] ?? '');
            $equipements = $this->sanitize($_POST['equipements'] ?? '');

            $errors = [];

            if (empty($nom)) {
                $errors['nom'] = 'Le nom est requis';
            } elseif (strlen($nom) < 3) {
                $errors['nom'] = 'Le nom doit contenir au moins 3 caractères';
            } elseif ($this->salleModel->existsByName($nom, $id)) {
                $errors['nom'] = 'Ce nom de salle existe déjà';
            }

            if (!empty($description) && strlen($description) < 20) {
                $errors['description'] = 'La description doit contenir au moins 20 caractères si elle est fournie';
            }

            if ($capacite < 1 || $capacite > 500) {
                $errors['capacite'] = 'La capacité doit être entre 1 et 500';
            }

            if (empty($type_salle)) {
                $errors['type_salle'] = 'Le type de salle est requis';
            }

            if (empty($errors)) {
                $data = [
                    'nom' => $nom,
                    'description' => $description,
                    'capacite' => $capacite,
                    'type_salle' => $type_salle,
                    'equipements' => $equipements
                ];

                if ($this->salleModel->update($id, $data)) {
                    Session::setFlash('success', 'Salle modifiée avec succès');
                    $this->redirect('index.php?url=admin/salles');
                } else {
                    $errors['general'] = 'Une erreur est survenue lors de la modification';
                }
            }

            $this->render('admin/salles/edit', [
                'salle' => $salle,
                'errors' => $errors,
                'old' => [
                    'nom' => $nom,
                    'description' => $description,
                    'capacite' => $capacite,
                    'type_salle' => $type_salle,
                    'equipements' => $equipements
                ]
            ]);
        } else {
            $this->render('admin/salles/edit', ['salle' => $salle]);
        }
    }

    public function deleteSalle($id) {
        $salle = $this->salleModel->findById($id);
        if (!$salle) {
            Session::setFlash('error', 'Salle non trouvée');
            $this->redirect('index.php?url=admin/salles');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            if ($this->salleModel->delete($id)) {
                Session::setFlash('success', 'Salle supprimée avec succès');
            } else {
                Session::setFlash('error', 'Une erreur est survenue lors de la suppression');
            }
            $this->redirect('index.php?url=admin/salles');
        } else {
            $this->render('admin/salles/delete', ['salle' => $salle]);
        }
    }

    // Employés management
    public function employes() {
        $employes = $this->userModel->getEmployees();
        $this->render('admin/employes/list', ['employes' => $employes]);
    }

    public function addEmploye() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $nom = $this->sanitize($_POST['nom'] ?? '');
            $email = $this->sanitize($_POST['email'] ?? '');
            $departement = $this->sanitize($_POST['departement'] ?? '');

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

            if (empty($errors)) {
                $parts = explode(' ', $nom);
                $login = strtolower(substr($parts[0], 0, 1) . (isset($parts[1]) ? $parts[1] : ''));
                if (strlen($login) < 3) {
                    $login = strtolower(substr($nom, 0, 3));
                }
                
                $originalLogin = $login;
                $counter = 1;
                while ($this->userModel->findByLogin($login)) {
                    $login = $originalLogin . $counter;
                    $counter++;
                }

                $mot_de_passe = 'password123';
                $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                $userData = [
                    'nom' => $nom,
                    'email' => $email,
                    'login' => $login,
                    'mot_de_passe' => $hashed_password,
                    'role' => 'employe'
                ];
                
                if ($this->userModel->create($userData)) {
                    $user = $this->userModel->findByLogin($login);

                    if ($user && $this->userModel->saveEmployeeDetails($user['id'], $departement)) {
                        Session::setFlash('success', "Employé ajouté avec succès. Login: $login, Mot de passe: $mot_de_passe");
                        $this->redirect('index.php?url=admin/employes');
                        return;
                    }
                } else {
                    $errors['general'] = 'Une erreur est survenue lors de l\'ajout';
                }
            }

            $this->render('admin/employes/add', [
                'errors' => $errors,
                'old' => [
                    'nom' => $nom,
                    'email' => $email,
                    'departement' => $departement
                ]
            ]);
        } else {
            $this->render('admin/employes/add');
        }
    }

    public function editEmploye($id) {
        $employe = $this->userModel->getEmployeeDetails($id);
        if (!$employe) {
            Session::setFlash('error', 'Employé non trouvé');
            $this->redirect('index.php?url=admin/employes');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $nom = $this->sanitize($_POST['nom'] ?? '');
            $email = $this->sanitize($_POST['email'] ?? '');
            $departement = $this->sanitize($_POST['departement'] ?? '');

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
            } else {
                $existingUser = $this->userModel->findByEmail($email);
                if ($existingUser && $existingUser['id'] != $id) {
                    $errors['email'] = 'Cet email est déjà utilisé';
                }
            }

            if (empty($errors)) {
                $userData = ['nom' => $nom, 'email' => $email];
                
                 if ($this->userModel->update($id, $userData)) {
                    if ($this->userModel->updateEmployeeDetails($id, $departement)) {
                        Session::setFlash('success', 'Employé modifié avec succès');
                        $this->redirect('index.php?url=admin/employes');
                        return;
                    }

                    $errors['general'] = 'Une erreur est survenue lors de la modification';
                } else {
                    $errors['general'] = 'Une erreur est survenue lors de la modification';
                }
            }

            $this->render('admin/employes/edit', [
                'employe' => $employe,
                'errors' => $errors,
                'old' => [
                    'nom' => $nom,
                    'email' => $email,
                    'departement' => $departement
                ]
            ]);
        } else {
            $this->render('admin/employes/edit', ['employe' => $employe]);
        }
    }

    public function deleteEmploye($id) {
        $employe = $this->userModel->getEmployeeDetails($id);
        if (!$employe) {
            Session::setFlash('error', 'Employé non trouvé');
            $this->redirect('index.php?url=admin/employes');
        }

        if ($this->reservationModel->hasFutureReservations($id)) {
            Session::setFlash('error', 'Impossible de supprimer cet employé car il a des réservations futures');
            $this->redirect('index.php?url=admin/employes');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $stmt = $this->pdo->prepare("DELETE FROM employes WHERE utilisateur_id = ?");
            $stmt->execute([$id]);
            
             $this->userModel->deleteEmployeeDetails($id);

            if ($this->userModel->delete($id)) {
                Session::setFlash('success', 'Employé supprimé avec succès');
            } else {
                Session::setFlash('error', 'Une erreur est survenue lors de la suppression');
            }
            $this->redirect('index.php?url=admin/employes');
        } else {
            $this->render('admin/employes/delete', ['employe' => $employe]);
        }
    }

    public function detailEmploye($id) {
        $employe = $this->userModel->getEmployeeDetails($id);
        if (!$employe) {
            Session::setFlash('error', 'Employé non trouvé');
            $this->redirect('index.php?url=admin/employes');
        }

        $reservations = $this->reservationModel->getEmployeeReservations($id);

        $this->render('admin/employes/detail', [
            'employe' => $employe,
            'reservations' => $reservations
        ]);
    }

    // Réservations management
    public function reservations() {
        $filters = [];
        
        if (!empty($_GET['salle_id'])) {
            $filters['salle_id'] = intval($_GET['salle_id']);
        }
        
        if (!empty($_GET['utilisateur_id'])) {
            $filters['utilisateur_id'] = intval($_GET['utilisateur_id']);
        }
        
        if (!empty($_GET['date'])) {
            $filters['date'] = $this->sanitize($_GET['date']);
        }
        
        if (!empty($_GET['statut'])) {
            $filters['statut'] = $this->sanitize($_GET['statut']);
        }

        $filters['order'] = strtoupper($_GET['order'] ?? 'DESC');
        if ($filters['order'] !== 'ASC' && $filters['order'] !== 'DESC') {
            $filters['order'] = 'DESC';
        }

        $reservations = $this->reservationModel->findAll($filters);
        $salles = $this->salleModel->findAll();
        $users = $this->userModel->findAll();

        // Marquer les réservations passées comme "fini" et en cours comme "encour"
        $today = date('Y-m-d');
        $now = date('H:i:s');
        foreach ($reservations as &$reservation) {
            if ($reservation['statut'] === 'confirmee') {
                if ($reservation['date_reservation'] < $today || ($reservation['date_reservation'] == $today && $reservation['heure_fin'] < $now)) {
                    $this->reservationModel->updateStatus($reservation['id'], 'fini');
                    $reservation['statut'] = 'fini';
                } elseif ($reservation['date_reservation'] == $today && $reservation['heure_debut'] <= $now && $reservation['heure_fin'] >= $now) {
                    $this->reservationModel->updateStatus($reservation['id'], 'encour');
                    $reservation['statut'] = 'encour';
                }
            }
        }

        $this->render('admin/reservations/list', [
            'reservations' => $reservations,
            'salles' => $salles,
            'users' => $users,
            'filters' => $filters
        ]);
    }

    public function cancelReservation($id) {
        $reservation = $this->reservationModel->findById($id);
        if (!$reservation) {
            Session::setFlash('error', 'Réservation non trouvée');
            $this->redirect('index.php?url=admin/reservations');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            if ($this->reservationModel->cancel($id)) {
                Session::setFlash('success', 'Réservation annulée avec succès');
            } else {
                Session::setFlash('error', 'Une erreur est survenue lors de l\'annulation');
            }
            $this->redirect('index.php?url=admin/reservations');
        } else {
            $this->render('admin/reservations/cancel', ['reservation' => $reservation]);
        }
    }
}
