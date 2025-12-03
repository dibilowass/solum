<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/model/Avaliacao.php';

$database = new Database();
$db = $database->getConnection();
$avaliacao = new Avaliacao($db);

$redirect = 'produto.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['avaID'])) {
    $_SESSION['flash_message'] = 'Requisição inválida.';
    header('Location: produto.php');
    exit;
}

$avaID = intval($_POST['avaID']);
$proID = isset($_POST['proID']) ? intval($_POST['proID']) : null;
$lojID = isset($_POST['lojID']) ? intval($_POST['lojID']) : null;

// definir redirect apropriado
if ($proID) $redirect = 'produto.php?proID=' . $proID;
elseif ($lojID) $redirect = 'perfil-loja.php?lojID=' . $lojID;
$usuID = $_SESSION['usuID'] ?? null;

if (!$usuID) {
    $_SESSION['flash_message'] = 'Você precisa estar logado para excluir avaliações.';
    header('Location: ' . $redirect);
    exit;
}

$avaliacaoRow = $avaliacao->getById($avaID);
if (!$avaliacaoRow) {
    $_SESSION['flash_message'] = 'Avaliação não encontrada.';
    header('Location: ' . $redirect);
    exit;
}

// Permitir exclusão apenas pelo autor da avaliação
if ((int)$avaliacaoRow['avaUsuID'] !== (int)$usuID) {
    $_SESSION['flash_message'] = 'Você não tem permissão para excluir esta avaliação.';
    header('Location: ' . $redirect);
    exit;
}

if ($avaliacao->delete($avaID)) {
    $_SESSION['flash_message'] = 'Avaliação excluída.';
} else {
    $_SESSION['flash_message'] = 'Erro ao excluir avaliação.';
}

header('Location: ' . $redirect);
exit;
