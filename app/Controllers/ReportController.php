<?php
declare(strict_types=1);

final class ReportController
{
    private Report $reports;

    public function __construct(PDO $db) { $this->reports = new Report($db); }

    public function matters(): void
    {
        if (($_SESSION['rol'] ?? null) !== 'Admin') {
            http_response_code(403);
            echo 'No tienes permisos para acceder a este módulo.';
            return;
        }

        $today = new DateTimeImmutable('today', new DateTimeZone('America/Bogota'));
        $period = (string)($_GET['period'] ?? 'month');
        $validPeriods = ['all', 'week', 'fortnight', 'month', 'custom'];
        if (!in_array($period, $validPeriods, true)) { $period = 'month'; }

        $dateFrom = '';
        $dateTo = '';
        if ($period === 'week') {
            $dateFrom = $today->modify('monday this week')->format('Y-m-d');
            $dateTo = $today->format('Y-m-d');
        } elseif ($period === 'fortnight') {
            $day = (int)$today->format('j');
            $dateFrom = $today->setDate((int)$today->format('Y'), (int)$today->format('n'), $day <= 15 ? 1 : 16)->format('Y-m-d');
            $dateTo = $today->format('Y-m-d');
        } elseif ($period === 'month') {
            $dateFrom = $today->modify('first day of this month')->format('Y-m-d');
            $dateTo = $today->format('Y-m-d');
        } elseif ($period === 'custom') {
            $dateFrom = trim((string)($_GET['date_from'] ?? ''));
            $dateTo = trim((string)($_GET['date_to'] ?? ''));
            if (($dateFrom !== '' && !$this->validDate($dateFrom)) || ($dateTo !== '' && !$this->validDate($dateTo))) {
                $dateFrom = '';
                $dateTo = '';
                $error = 'El rango contiene una fecha no válida.';
            } elseif ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) {
                $error = 'La fecha inicial no puede ser posterior a la fecha final.';
            }
        }

        $filters = [
            'period' => $period,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'nombre' => trim((string)($_GET['nombre'] ?? '')),
            'procurador_id' => filter_var($_GET['procurador_id'] ?? 0, FILTER_VALIDATE_INT) ?: 0,
            'estado' => (string)($_GET['estado'] ?? ''),
            'top10' => isset($_GET['top10']) && $_GET['top10'] === '1',
        ];
        if (!in_array($filters['estado'], ['', 'En Trámite', 'Archivado'], true)) { $filters['estado'] = ''; }

        $rows = $this->reports->matters($filters);
        $procurators = $this->reports->procurators();
        $pageTitle = 'Informe de expedientes';
        $periodLabels = ['all' => 'Todo el periodo', 'week' => 'Esta semana', 'fortnight' => 'Esta quincena', 'month' => 'Este mes', 'custom' => 'Rango personalizado'];
        require dirname(__DIR__) . '/Views/reports/matters.php';
    }

    private function validDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
