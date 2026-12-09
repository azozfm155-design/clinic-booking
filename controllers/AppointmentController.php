<?php
require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Doctor.php';

class AppointmentController
{
    private Appointment $appt;
    private Doctor $doctors;
    private array $user;

    public function __construct(PDO $pdo)
    {
        $this->user    = (new AuthController($pdo))->requireLogin();
        $this->appt    = new Appointment($pdo);
        $this->doctors = new Doctor($pdo);
    }

    private function isAdmin(): bool
    {
        return $this->user['role'] === 'admin';
    }

    private function redirect(string $to = 'appointments.php'): void
    {
        header('Location: ' . $to);
        exit;
    }

    // ---------- READ (list) ----------
    public function index(): void
    {
        $isAdmin = $this->isAdmin();
        $appointments = $isAdmin
            ? $this->appt->all()
            : $this->appt->forUser((int)$this->user['id']);
        $flash = get_flash();
        include __DIR__ . '/../views/appointments/list.php';
    }

    // ---------- CREATE ----------
    public function book(): void
    {
        if ($this->isAdmin()) {
            $this->redirect();
        }
        $mode = 'book';
        $errors = [];
        $old = ['doctor_id' => '', 'date' => '', 'time' => '', 'notes' => ''];
        $doctors = $this->doctors->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            [$errors, $old] = $this->validate($_POST);
            if (!$errors) {
                try {
                    $this->appt->create((int)$this->user['id'], $old['doctor_id'], $old['date'], $old['time'], $old['notes']);
                    flash('Appointment booked. Waiting for confirmation.');
                    $this->redirect();
                } catch (PDOException $ex) {
                    if ($ex->getCode() === '23000') {
                        $errors[] = 'This time slot was just taken. Please choose another.';
                    } else {
                        throw $ex;
                    }
                }
            }
        }
        include __DIR__ . '/../views/appointments/form.php';
    }

    // ---------- UPDATE ----------
    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $row = $this->appt->find($id);

        if (!$row || (int)$row['user_id'] !== (int)$this->user['id']) {
            flash('Appointment not found.', 'error');
            $this->redirect();
        }
        if ($row['status'] !== 'pending') {
            flash('Only pending appointments can be edited.', 'error');
            $this->redirect();
        }

        $mode = 'edit';
        $errors = [];
        $doctors = $this->doctors->all();
        $old = [
            'doctor_id' => $row['doctor_id'],
            'date'      => $row['date'],
            'time'      => substr($row['time'], 0, 5),
            'notes'     => $row['notes'] ?? '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            [$errors, $old] = $this->validate($_POST, $id);
            if (!$errors) {
                try {
                    $this->appt->update($id, $old['doctor_id'], $old['date'], $old['time'], $old['notes']);
                    flash('Appointment updated.');
                    $this->redirect();
                } catch (PDOException $ex) {
                    if ($ex->getCode() === '23000') {
                        $errors[] = 'This time slot was just taken. Please choose another.';
                    } else {
                        throw $ex;
                    }
                }
            }
        }
        include __DIR__ . '/../views/appointments/form.php';
    }

    // ---------- DELETE ----------
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $row = $this->appt->find($id);

        if ($row && ($this->isAdmin() || (int)$row['user_id'] === (int)$this->user['id'])) {
            $this->appt->delete($id);
            flash('Appointment deleted.');
        } else {
            flash('Appointment not found.', 'error');
        }
        $this->redirect();
    }

    // ---------- Admin: confirm / reject ----------
    public function updateStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->isAdmin()) {
            $this->redirect();
        }
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if ($this->appt->find($id) && in_array($status, ['confirmed', 'rejected'], true)) {
            $this->appt->setStatus($id, $status);
            flash('Appointment ' . $status . '.');
        }
        $this->redirect();
    }

    // ---------- Shared validation ----------
    private function validate(array $in, int $excludeId = 0): array
    {
        $errors = [];
        $clean = [
            'doctor_id' => (int)($in['doctor_id'] ?? 0),
            'date'      => trim($in['date'] ?? ''),
            'time'      => trim($in['time'] ?? ''),
            'notes'     => trim($in['notes'] ?? ''),
        ];

        if (!$this->doctors->exists($clean['doctor_id'])) {
            $errors[] = 'Please choose a doctor.';
        }

        $d = DateTime::createFromFormat('Y-m-d', $clean['date']);
        if (!$d || $d->format('Y-m-d') !== $clean['date']) {
            $errors[] = 'Please choose a valid date.';
        } elseif ($clean['date'] < date('Y-m-d')) {
            $errors[] = 'Date cannot be in the past.';
        }

        if (!in_array($clean['time'], time_slots(), true)) {
            $errors[] = 'Please choose a valid time.';
        }
        if (mb_strlen($clean['notes']) > 255) {
            $errors[] = 'Notes must be 255 characters or fewer.';
        }
        if (!$errors && $this->appt->slotTaken($clean['doctor_id'], $clean['date'], $clean['time'], $excludeId)) {
            $errors[] = 'This doctor is already booked at that time.';
        }
        return [$errors, $clean];
    }
}
