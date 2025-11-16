<?php
ob_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => 'solum.hubsapiens.com.br',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once "config/db.php";
require_once "utils/header.php";

if (!isset($_SESSION['usuID'])) {
    ob_end_clean();
    header('Location: index.php');
    exit;
}

$database = new Database();
$conn = $database->getConnection();
$getVendQuery = "SELECT vendID FROM vendedores WHERE vendUsuID = :usuID";
$getVendStmt = $conn->prepare($getVendQuery);
$getVendStmt->bindParam(':usuID', $_SESSION['usuID'], PDO::PARAM_INT);
$getVendStmt->execute();
$vendResult = $getVendStmt->fetch(PDO::FETCH_ASSOC);

if (!$vendResult) {
    ob_end_clean();
    header('Location: pag-vender.php');
    exit;
}

$vendID = $vendResult['vendID'];
$query = "SELECT * FROM approval_requests WHERE vendID = :vendID ORDER BY id DESC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':vendID', $vendID, PDO::PARAM_INT);
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
$isNovo = isset($_GET['novo']) && $_GET['novo'] === '1';
$tipoNovo = isset($_GET['tipo']) ? $_GET['tipo'] : 'loja';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Solicitações - Solum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/felly.css">
    <style>
        .request-card {
            border-left: 4px solid #007bff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #f8f9fa;
        }
        .request-card.pending {
            border-left-color: #ffc107;
            background: #fffbf0;
        }
        .request-card.approved {
            border-left-color: #28a745;
            background: #f0f8f4;
        }
        .request-card.rejected {
            border-left-color: #dc3545;
            background: #faf0f0;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending {
            background: #ffc107;
            color: #000;
        }
        .status-approved {
            background: #28a745;
            color: #fff;
        }
        .status-rejected {
            background: #dc3545;
            color: #fff;
        }
        .type-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            margin-right: 10px;
        }
        .type-store {
            background: #e3f2fd;
            color: #1976d2;
        }
        .type-product {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        .container-main {
            padding: 20px;
            margin-bottom: 100px;
        }
        .no-requests {
            text-align: center;
            padding: 50px 20px;
            color: #666;
        }
        .no-requests-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        .admin-note {
            margin-top: 10px;
            padding: 10px;
            background: #fff3cd;
            border-left: 3px solid #ffc107;
            border-radius: 3px;
            font-size: 13px;
            color: #333;
        }
        @media (max-width: 768px) {
            .container-main {
                padding: 15px;
                margin-bottom: 100px;
            }
        }
    </style>
</head>
<body>
    <?php include "utils/navbar_logado.php"; ?>
    
    <?php if ($isNovo): ?>
    <script>
        alert('✓ Solicitação enviada com sucesso!\n\nSua ' + (<?php echo json_encode($tipoNovo === 'product' ? 'produto' : 'loja'); ?>) + ' foi encaminhada para análise. Você receberá um email com a resposta assim que for avaliada. Obrigado!');
    </script>
    <?php endif; ?>
    
    <div class="container-main">
        <h2 class="mb-4">📋 Minhas Solicitações</h2>

        <?php if (count($requests) === 0): ?>
            <div class="no-requests">
                <div class="no-requests-icon">📭</div>
                <p>Você não tem nenhuma solicitação ainda.</p>
                <p><small>Quando você criar uma loja ou produto, as solicitações aparecerão aqui.</small></p>
            </div>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <?php $data = json_decode($request['data_json'], true); ?>
                <div class="request-card <?php echo $request['status']; ?>">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="type-badge type-<?php echo $request['type'] === 'store' ? 'store' : 'product'; ?>">
                                <?php echo $request['type'] === 'store' ? '🏪 Loja' : '📦 Produto'; ?>
                            </span>
                            <span class="status-badge status-<?php echo $request['status']; ?>">
                                <?php 
                                    echo match($request['status']) {
                                        'pending' => '⏳ Aguardando',
                                        'approved' => '✓ Aprovado',
                                        'rejected' => '✗ Rejeitado',
                                        default => ucfirst($request['status'])
                                    };
                                ?>
                            </span>
                        </div>
                        <small class="text-muted">ID: #<?php echo $request['id']; ?></small>
                    </div>

                    <h5 class="mt-3 mb-2">
                        <?php echo htmlspecialchars($data[$request['type'] === 'store' ? 'lojNome' : 'proNome']); ?>
                    </h5>

                    <?php if ($request['type'] === 'store'): ?>
                        <p class="mb-1"><strong>Descrição:</strong> <?php echo htmlspecialchars($data['lojDescricao']); ?></p>
                    <?php else: ?>
                        <p class="mb-1"><strong>Loja:</strong> <?php echo htmlspecialchars($data['catNome']); ?></p>
                        <p class="mb-1"><strong>Preço:</strong> R$ <?php echo number_format($data['proPreco'], 2, ',', '.'); ?></p>
                        <p class="mb-1"><strong>Descrição:</strong> <?php echo htmlspecialchars($data['proDescricao']); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($request['admin_note'])): ?>
                        <div class="admin-note">
                            <strong>📝 Observação do admin:</strong><br>
                            <?php echo htmlspecialchars($request['admin_note']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php include "utils/footer.php"; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/mobile-nav.js"></script>
</body>
</html>
