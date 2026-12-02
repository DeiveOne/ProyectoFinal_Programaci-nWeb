<?php
declare(strict_types=1);

final class MatterController
{
    private Matter $matters;
    public function __construct(PDO $db) { $this->matters = new Matter($db); }

    public function index(): void
    {
        $role = $_SESSION['rol'] ?? '';
        if (!in_array($role, ['Admin', 'Procurador'], true)) { header('Location: index.php?route=login'); exit; }
        if ($role === 'Procurador' && empty($_SESSION['id_usuario'])) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php?route=login');
            exit;
        }

        $error = '';
        $formData = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['num_expediente'] ?? null, FILTER_VALIDATE_INT) ?: null;
            $formData = [
                'fecha_inicio' => trim((string)($_POST['fecha_inicio'] ?? '')),
                'fecha_archivo' => trim((string)($_POST['fecha_archivo'] ?? '')),
                'estado' => trim((string)($_POST['estado'] ?? '')),
                'id_cliente' => filter_var($_POST['id_cliente'] ?? null, FILTER_VALIDATE_INT) ?: 0,
                'procuradores' => $role === 'Admin'
                    ? array_values(array_unique(array_filter(array_map('intval', (array)($_POST['procuradores'] ?? [])))))
                    : [],
            ];
            if ($id) { $formData['num_expediente'] = $id; }

            if ($role === 'Procurador') {
                if ($id) {
                    $currentMatter = $this->matters->find($id, (int)$_SESSION['id_usuario']);
                    if (!$currentMatter) {
                        $error = 'No se encontró el expediente que intentas editar.';
                    } else {
                        $formData['procuradores'] = $currentMatter['procuradores'];
                    }
                } else {
                    $formData['procuradores'] = [(int)$_SESSION['id_usuario']];
                }
            }

            $clientIds = array_map('intval', array_column($this->matters->clients(), 'id_cliente'));
            $validStart = preg_match('/^\d{4}-\d{2}-\d{2}$/', $formData['fecha_inicio']) === 1;
            $validEnd = $formData['fecha_archivo'] === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $formData['fecha_archivo']) === 1;
            if ($error === '' && (!$validStart || !$validEnd || !in_array($formData['estado'], ['En Trámite', 'Archivado'], true) || !in_array((int)$formData['id_cliente'], $clientIds, true))) {
                $error = 'Revisa las fechas, el estado y el cliente seleccionado.';
            } elseif ($error === '' && $role === 'Admin' && (!$formData['procuradores'] || !$this->matters->procuratorIdsExist($formData['procuradores']))) {
                $error = 'Asigna al menos un procurador con una cuenta activa.';
            } elseif ($error === '' && $role === 'Procurador' && !$id && !$this->matters->procuratorIdsExist($formData['procuradores'])) {
                $error = 'No se pudo asignar el expediente a tu cuenta. Vuelve a iniciar sesión.';
            }

            if ($error === '') {
                $data = [
                    'fecha_inicio' => $formData['fecha_inicio'],
                    'fecha_archivo' => $formData['fecha_archivo'] === '' ? null : $formData['fecha_archivo'],
                    'estado' => $formData['estado'],
                    'id_cliente' => (int)$formData['id_cliente'],
                ];
                try {
                    $savedId = $this->matters->save($id, $data, $formData['procuradores'], $role === 'Admin');
                    $_SESSION['flash'] = ['type' => 'success', 'message' => $id ? 'Expediente actualizado.' : "Expediente #$savedId registrado."];
                    header('Location: index.php?route=matters'); exit;
                } catch (PDOException $e) { $error = 'No se pudo guardar el expediente.'; }
            }
        }

        $editing = null;
        $filters = [
            'q' => trim((string)($_GET['q'] ?? '')),
            'estado' => (string)($_GET['estado'] ?? ''),
            'date_from' => trim((string)($_GET['date_from'] ?? '')),
            'date_to' => trim((string)($_GET['date_to'] ?? '')),
            'procurador_id' => $role === 'Admin' ? (filter_var($_GET['procurador_id'] ?? 0, FILTER_VALIDATE_INT) ?: 0) : 0,
        ];
        if (!in_array($filters['estado'], ['', 'En Trámite', 'Archivado'], true)) { $filters['estado'] = ''; }
        foreach (['date_from', 'date_to'] as $dateKey) {
            if ($filters[$dateKey] !== '' && !$this->validDate($filters[$dateKey])) {
                $filters[$dateKey] = '';
                $error = 'El filtro contiene una fecha no válida.';
            }
        }
        if ($filters['date_from'] !== '' && $filters['date_to'] !== '' && $filters['date_from'] > $filters['date_to']) {
            $filters['date_from'] = '';
            $filters['date_to'] = '';
            $error = 'La fecha inicial no puede ser posterior a la fecha final.';
        }

        $editId = filter_var($_GET['edit'] ?? $formData['num_expediente'] ?? null, FILTER_VALIDATE_INT);
        if ($editId) {
            $editing = $this->matters->find((int)$editId, $role === 'Procurador' ? (int)$_SESSION['id_usuario'] : null);
            if (!$editing) { http_response_code(404); $error = 'No se encontró el expediente solicitado.'; }
        }
        $clients = $this->matters->clients();
        $procurators = $this->matters->procurators();
        $matters = $this->matters->all($filters, $role === 'Procurador' ? (int)$_SESSION['id_usuario'] : null);
        $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
        require dirname(__DIR__) . '/Views/matters/index.php';
    }

    private function validDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
