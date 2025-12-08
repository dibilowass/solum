<?php 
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

// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

require_once("./utils/header.php");
if (isset($_SESSION['usuID'])) {
    
    require_once( "./utils/navbar_logado.php");
} else {
   
    require_once( "./utils/navbar_nao-logado.php");
}
?>

<?php require_once("handlerSelectLojas.php") ?> 


<?php


$lojID = $_GET['lojID'] ?? null;

if ($lojID) {
    $loja = $lojaModel->readById($lojID);

    if ($loja) {
        $lojNome = $loja['lojNome'];
        $lojDescricao = $loja['lojDescricao'];
        $lojLogo = $loja['lojLogo'];
    } else {
        $lojNome = "Loja não encontrada";
        $lojDescricao = "";
        $lojLogo = "";
    }
} else {
    $lojNome = "ID de loja não informado";
    $lojDescricao = "";
    $lojLogo = "";
}
?>

<?php
$require_db = false;
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/model/Avaliacao.php';

if (isset($conn) && $conn instanceof PDO) {
    $connection = $conn;
} else {
    $database = new Database();
    $connection = $database->getConnection();
}

$avaliacaoModel = new Avaliacao($connection);
$message = '';

if (isset($_SESSION['flash_message'])){
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_avaliacao_loja'])) {
    $usuID = $_SESSION['usuID'] ?? null;
    if (!$usuID) {
        $message = 'Você precisa estar logado para avaliar a loja.';
    } else {
        $nota = isset($_POST['avaNota']) ? intval($_POST['avaNota']) : null;
        $comentario = trim($_POST['avaComentario'] ?? '');

        if ($nota === null || $nota < 0 || $nota > 5) {
            $message = 'Nota inválida. Escolha um valor entre 0 e 5.';
        } elseif ($avaliacaoModel->hasUserReviewedLoja($usuID, $lojID)) {
            $message = 'Você já avaliou esta loja.';
        } else {
            $avaliacaoModel->avaComentario = $comentario;
            $avaliacaoModel->avaNota = $nota;
            $avaliacaoModel->avaUsuID = $usuID;
            $avaliacaoModel->avaProdID = null;
            $avaliacaoModel->avaLojID = $lojID;

            if ($avaliacaoModel->create()) {
                $_SESSION['flash_message'] = 'Avaliação cadastrada com sucesso.';
                header('Location: perfil-loja.php?lojID=' . $lojID);
                exit;
            } else {
                $message = 'Erro ao cadastrar avaliação. Verifique os dados e tente novamente.';
            }
        }
    }
}

$mediaLoja = $avaliacaoModel->averageByLoja($lojID);
$avaliacoesLojaStmt = $avaliacaoModel->readByLoja($lojID);

?>




<div class="container-perfil-loja">

  <!-- HEADER -->
  <div class="header-loja">
    <img src="<?= $loja['lojLogo'] ? htmlspecialchars($loja['lojLogo']) : 'assets/imagens/placeholder-loja.png' ?>" alt="<?= htmlspecialchars($lojNome) ?>">
    <div class="info-loja">
        <h1><?= htmlspecialchars($lojNome) ?></h1>
        <p><?= htmlspecialchars($loja['lojDescricao']) ?></p>
        <div class="buttons">
            <!-- <button class="btn-primary">+ Seguir</button> -->
           
        </div>
        <div class="stats">
            <?php
            require_once 'model/Produto.php';
            $produtoModel = new Produto($db->getConnection());
            $totalProdutos = 0;
            $latestProdutos = [];
            $allProdutos = [];
            if ($lojID) {
                $totalProdutos = $produtoModel->countByLoja($lojID);
                $latestProdutos = $produtoModel->latestByLoja($lojID, 3);
                $allProdutos = $produtoModel->allByLoja($lojID);
            }
            ?>
            <div>Produtos: <b><?= (int)$totalProdutos ?></b></div>
            <div style="margin-top:8px;">
                <?php
                $mediaRounded = $mediaLoja !== null ? (int) round($mediaLoja) : 0;
                for ($i=1;$i<=5;$i++){
                    if ($i <= $mediaRounded) echo '<i class="bi bi-star-fill" style="color:#ffb400"></i>'; else echo '<i class="bi bi-star" style="color:#ffb400"></i>';
                }
                echo ' <span style="font-weight:600;">' . ($mediaLoja !== null ? number_format($mediaLoja,1) : '0.0') . '</span>';
                ?>
            </div>
        </div>
    </div>
  </div>

  <!-- MENU -->
    <div class="menu">
        <a href="#" class="active tab-link" data-tab="destaques">Página principal</a>
        <a href="#" class="tab-link" data-tab="todos">Todos os produtos</a>
    </div>

    <!-- <div class="cupom">
        <b>R$0,50 OFF</b> nas compras acima de R$50  
        <button style="float:right; background:#ff5722; color:white; border:none; padding:5px 12px; border-radius:0;">Ativar</button>
    </div> -->

    <!-- PRODUTOS -->
    <h3 id="section-title">Destaques</h3>

    <div id="destaques" class="produtos tab-content" style="display:flex; flex-wrap:wrap; gap:12px;">
    <?php if (!empty($latestProdutos)): ?>
        <?php foreach ($latestProdutos as $p): ?>
            <a href="produto.php?proID=<?= urlencode($p['proID']) ?>" class="produto-link" aria-label="Ver <?= htmlspecialchars($p['proNome']) ?>">
              <div class="produto">
                <img src="<?= htmlspecialchars($p['proFoto'] ?: 'https://via.placeholder.com/150') ?>" alt="<?= htmlspecialchars($p['proNome']) ?>">
                <p><?= htmlspecialchars($p['proNome']) ?></p>
              </div>
            </a>
        <?php endforeach; ?>
        <?php else: ?>
                <p>Não há produtos em destaque.</p>
        <?php endif; ?>
    </div>

    <div id="todos" class="produtos tab-content" style="display:none; flex-wrap:wrap; gap:12px;">
    <?php if (!empty($allProdutos)): ?>
        <?php foreach ($allProdutos as $p): ?>
            <a href="produto.php?proID=<?= urlencode($p['proID']) ?>" class="produto-link" aria-label="Ver <?= htmlspecialchars($p['proNome']) ?>">
              <div class="produto">
                <img src="<?= htmlspecialchars($p['proFoto'] ?: 'https://via.placeholder.com/150') ?>" alt="<?= htmlspecialchars($p['proNome']) ?>">
                <p><?= htmlspecialchars($p['proNome']) ?></p>
              </div>
            </a>
        <?php endforeach; ?>
        <?php else: ?>
                <p>Esta loja ainda não possui produtos.</p>
        <?php endif; ?>
    </div>

    <script>
        // Simple tab switching
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.tab-link');
            const contents = document.querySelectorAll('.tab-content');
            const title = document.getElementById('section-title');

            function setActive(tab) {
                links.forEach(l => l.classList.toggle('active', l.dataset.tab === tab));
                contents.forEach(c => c.style.display = (c.id === tab) ? 'flex' : 'none');
                title.textContent = (tab === 'destaques') ? 'Destaques' : 'Todos os produtos';
            }

            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    setActive(this.dataset.tab);
                });
            });

            // initial
            setActive('destaques');
        });
    </script>

    </div>

    <!-- Container de avaliações da loja -->
    <div class="container-avaliacoes" style="margin-top:24px;">
      <div class="avaliacoes">
        <h4>Avaliações da loja</h4>
        <?php if (!empty($message)): ?>
            <div class="avaliacao-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuID'])): ?>
            <?php if ($avaliacaoModel->hasUserReviewedLoja($_SESSION['usuID'], $lojID)): ?>
                <p class="avaliacao-message">Você já avaliou esta loja.</p>
            <?php else: ?>
                <form method="post" class="avaliacao-form">
                    <div class="form-row">
                        <label for="avaNota">Nota</label>
                        <select name="avaNota" id="avaNota" required>
                            <?php for ($s=0;$s<=5;$s++): ?>
                                <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="avaComentario">Comentário</label>
                        <textarea name="avaComentario" id="avaComentario" rows="3"></textarea>
                    </div>
                    <div class="form-row">
                        <button type="submit" name="submit_avaliacao_loja" class="btn btn-success">Enviar avaliação</button>
                    </div>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <p><a href="login.php">Faça login</a> para enviar uma avaliação.</p>
        <?php endif; ?>

        <div class="avaliacao-list">
            <?php
            $avaliacoesLoja = $avaliacoesLojaStmt->fetchAll(PDO::FETCH_ASSOC);
            if (!$avaliacoesLoja) {
                echo '<p>Nenhuma avaliação ainda.</p>';
            } else {
                foreach ($avaliacoesLoja as $av) {
                    $nota = intval($av['avaNota']);
                    echo '<div class="avaliacao-item">';
                    echo '<div class="avaliacao-usuario">' . htmlspecialchars($av['usuarioNome'] ?? 'Usuário') . '<span class="avaliacao-stars"> ';
                    for ($i=1;$i<=5;$i++) {
                        if ($i <= $nota) echo '<i class="bi bi-star-fill"></i>'; else echo '<i class="bi bi-star"></i>';
                    }
                    echo '</span>';

                    // Se a avaliação estiver vinculada a um produto, mostra o nome com link para o produto
                    if (!empty($av['produtoID'])) {
                        $prodId = intval($av['produtoID']);
                        $prodNome = htmlspecialchars($av['produtoNome'] ?? 'Produto');
                        echo ' <div class="avaliacao-produto" style="display:inline-block; margin-left:8px;"><a href="produto.php?proID=' . $prodId . '">' . $prodNome . '</a></div>';
                    }

                    if (isset($_SESSION['usuID']) && (int)$_SESSION['usuID'] === (int)$av['avaUsuID']) {
                        echo ' <form method="post" action="handlerDeleteAvaliacao.php" style="display:inline; margin-left:12px;" onsubmit="return confirm(\'Excluir avaliação?\');">';
                        echo '<input type="hidden" name="avaID" value="' . intval($av['avaID']) . '">';
                        echo '<input type="hidden" name="lojID" value="' . intval($lojID) . '">';
                        echo '<button type="submit" class="btn-delete">Excluir</button>';
                        echo '</form>';
                    }

                    echo '</div>';
                    if (!empty($av['avaComentario'])) {
                        echo '<div class="avaliacao-text">' . nl2br(htmlspecialchars($av['avaComentario'])) . '</div>';
                    }
                    if (!empty($av['avaDataAvaliacao'])) {
                        echo '<div class="avaliacao-data">' . htmlspecialchars($av['avaDataAvaliacao']) . '</div>';
                    }
                    echo '</div>';
                }
            }
            ?>
        </div>

      </div>
    </div>

<?php require_once("./utils/footer.php") ?>
