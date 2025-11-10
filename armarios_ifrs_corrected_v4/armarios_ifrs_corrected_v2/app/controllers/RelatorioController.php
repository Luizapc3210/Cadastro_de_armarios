<?php
require_once __DIR__ . '/../models/Armario.php';
require_once __DIR__ . '/../../config/config.php';
define('FPDF_FONTPATH', __DIR__ . '/../../vendor/fpdf/font/');
require_once __DIR__ . '/../../vendor/fpdf/fpdf.php'; 


class RelatorioController {
    private $armarioModel;

    public function __construct() {
        $this->armarioModel = new Armario();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAuth();
    }

    private function checkAuth() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
            exit();
        }
    }

    public function gerar() {
        $armarios = $this->armarioModel->getAll();

        date_default_timezone_set('America/Sao_Paulo');
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, APP_NAME . utf8_decode(' - Relatório de Armários'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 5, 'Gerado em: ' . date('d/m/Y H:i:s'), 0, 1, 'C');
        $pdf->Ln(10);

        // Cabeçalho da Tabela
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(200, 220, 255);
        $pdf->Cell(20, 7, utf8_decode('Número'), 1, 0, 'C', true);
        $pdf->Cell(40, 7, utf8_decode('Localização'), 1, 0, 'C', true);
        $pdf->Cell(25, 7, utf8_decode('Status'), 1, 0, 'C', true);
        $pdf->Cell(50, 7, utf8_decode('Aluno Responsável'), 1, 0, 'C', true);
        $pdf->Cell(45, 7, utf8_decode('Matrícula'), 1, 1, 'C', true);

        // Dados da Tabela
        $pdf->SetFont('Arial', '', 10);
        foreach ($armarios as $armario) {
            $pdf->Cell(20, 6, $armario['numero'], 1, 0);
            $pdf->Cell(40, 6, $armario['localizacao'], 1, 0);
            $pdf->Cell(25, 6, $armario['status'], 1, 0);
            $pdf->Cell(50, 6, $armario['aluno_nome'] ?? 'N/A', 1, 0);
            $pdf->Cell(45, 6, $armario['aluno_matricula'] ?? 'N/A', 1, 1);
        }

        $pdf->Output('D', 'relatorio_armarios_' . date('Ymd') . '.pdf');
    }

    private function render($view, $data = []) {
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "Erro: View '$view' não encontrada.";
        }
    }
}
?>
