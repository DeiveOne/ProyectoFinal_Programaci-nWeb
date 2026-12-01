<?php
declare(strict_types=1);

final class DashboardController
{
    private Dashboard $dashboard;
    public function __construct(PDO $db) { $this->dashboard = new Dashboard($db); }

    public function admin(): void
    {
        if (($_SESSION['rol'] ?? null) !== 'Admin') { header('Location: index.php?route=login'); exit; }
        $metrics = $this->dashboard->metrics();
        extract($metrics, EXTR_SKIP);
        $usuarios = $this->dashboard->users();
        require dirname(__DIR__) . '/Views/dashboard/admin.php';
    }

    public function procurador(): void
    {
        if (($_SESSION['rol'] ?? null) !== 'Procurador') { header('Location: index.php?route=login'); exit; }
        $metrics = $this->dashboard->metrics();
        extract($metrics, EXTR_SKIP);
        require dirname(__DIR__) . '/Views/dashboard/procurador.php';
    }
}