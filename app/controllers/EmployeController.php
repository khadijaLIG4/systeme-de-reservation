<?php

require_once __DIR__ . '/../models/Salle.php';
require_once __DIR__ . '/../models/Creneau.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Session.php';

class EmployeController extends Controller {
    private $salleModel;
    private $creneauModel;
    private $reservationModel;

    public function __construct() {
        $this->requireRole('employe');
        $this->salleModel = new Salle();
        $this->creneauModel = new Creneau();
        $this->reservationModel = new Reservation();
    }

    public function dashboard() {
        $userId = Session::get('user_id');
        $reservations = $this->reservationModel->findByUser($userId);
        
        $upcoming = [];
        $past = [];
        
        foreach ($reservations as $reservation) {
            if ($reservation['date_reservation'] >= date('Y-m-d') && $reservation['statut'] === 'confirmee') {
                $upcoming[] = $reservation;
            } else {
                $past[] = $reservation;
            }
        }

        $this->render('employe/dashboard', [
            'upcoming' => $upcoming,
            'past' => $past
        ]);
    }

    public function addReservation() {
        $salles = $this->salleModel->findAll();
        $creneaux = $this->creneauModel->findAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $salle_id = intval($_POST['salle_id'] ?? 0);
            $date_reservation = $this->sanitize($_POST['date_reservation'] ?? '');
            $creneau_id = intval($_POST['creneau_id'] ?? 0);

            $errors = [];

            if ($salle_id <= 0) {
                $errors['salle_id'] = 'Veuillez sélectionner une salle';
            }

            if (empty($date_reservation)) {
                $errors['date_reservation'] = 'La date est requise';
            } elseif (!$this->validateDate($date_reservation)) {
                $errors['date_reservation'] = 'La date n\'est pas valide';
            } elseif (!$this->isFutureDate($date_reservation)) {
                $errors['date_reservation'] = 'La date doit être dans le futur';
            }

            if ($creneau_id <= 0) {
                $errors['creneau_id'] = 'Veuillez sélectionner un créneau';
            }

            if (empty($errors)) {
                if (!$this->creneauModel->isAvailable($salle_id, $date_reservation, $creneau_id)) {
                    $errors['general'] = 'Ce créneau est déjà réservé pour cette salle à cette date';
                }
            }

            if (empty($errors)) {
                $data = [
                    'salle_id' => $salle_id,
                    'utilisateur_id' => Session::get('user_id'),
                    'date_reservation' => $date_reservation,
                    'creneau_id' => $creneau_id
                ];

                if ($this->reservationModel->create($data)) {
                    Session::setFlash('success', 'Réservation créée avec succès');
                    $this->redirect('index.php?url=employe/dashboard');
                } else {
                    $errors['general'] = 'Une erreur est survenue lors de la création de la réservation';
                }
            }

            $this->render('employe/reservations/add', [
                'salles' => $salles,
                'creneaux' => $creneaux,
                'errors' => $errors,
                'old' => [
                    'salle_id' => $salle_id,
                    'date_reservation' => $date_reservation,
                    'creneau_id' => $creneau_id
                ]
            ]);
        } else {
            $this->render('employe/reservations/add', [
                'salles' => $salles,
                'creneaux' => $creneaux
            ]);
        }
    }

    public function cancelReservation($id) {
        $userId = Session::get('user_id');
        $reservation = $this->reservationModel->findById($id);

        if (!$reservation) {
            Session::setFlash('error', 'Réservation non trouvée');
            $this->redirect('index.php?url=employe/dashboard');
        }

        if (!$this->reservationModel->belongsToUser($id, $userId)) {
            Session::setFlash('error', 'Vous n\'êtes pas autorisé à annuler cette réservation');
            $this->redirect('index.php?url=employe/dashboard');
        }

        if (!$this->reservationModel->canCancel($id, $userId)) {
            Session::setFlash('error', 'Impossible d\'annuler cette réservation (moins de 24h avant)');
            $this->redirect('index.php?url=employe/dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            if ($this->reservationModel->cancel($id)) {
                Session::setFlash('success', 'Réservation annulée avec succès');
            } else {
                Session::setFlash('error', 'Une erreur est survenue lors de l\'annulation');
            }
            $this->redirect('index.php?url=employe/dashboard');
        } else {
            $this->render('employe/reservations/cancel', ['reservation' => $reservation]);
        }
    }

    public function getAvailableSlots() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $salle_id = intval($_GET['salle_id'] ?? 0);
            $date = $this->sanitize($_GET['date'] ?? '');

            if ($salle_id > 0 && !empty($date) && $this->validateDate($date)) {
                $availableSlots = $this->creneauModel->findAvailable($salle_id, $date);
                header('Content-Type: application/json');
                echo json_encode($availableSlots);
                exit;
            }
        }
    }
}
