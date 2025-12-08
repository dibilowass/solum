<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

require_once("./utils/header.php");
if (isset($_SESSION['usuID'])) {
    // Usuário logado
    require_once( "./utils/navbar_logado.php");
} else {
    // Usuário não logado
    require_once( "./utils/navbar_nao-logado.php");
}
?>


<?php require_once("handlerSelectProduto.php")?>
<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/model/Avaliacao.php';

$avaliacao = new Avaliacao($db);
$message = '';
// Flash message from redirects (delete etc.)
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
}

// Processa submissão de avaliação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_avaliacao'])) {
    $usuID = $_SESSION['usuID'] ?? null;
    if (!$usuID) {
        $message = 'Você precisa estar logado para avaliar.';
    } else {
        $nota = isset($_POST['avaNota']) ? intval($_POST['avaNota']) : null;
        $comentario = trim($_POST['avaComentario'] ?? '');

        // Garantir intervalo 0-5
        if ($nota === null || $nota < 0 || $nota > 5) {
            $message = 'Nota inválida. Escolha um valor entre 0 e 5.';
        } elseif ($avaliacao->hasUserReviewed($usuID, $proID)) {
            $message = 'Você já avaliou este produto.';
        } else {
            $avaliacao->avaComentario = $comentario;
            $avaliacao->avaNota = $nota;
            $avaliacao->avaUsuID = $usuID;
            $avaliacao->avaProdID = $proID;
            $avaliacao->avaLojID = $proLojaID ?? null;

            if ($avaliacao->create()) {
                $message = 'Avaliação cadastrada com sucesso.';
            } else {
                $message = 'Erro ao cadastrar avaliação. Verifique os dados e tente novamente.';
            }
        }
    }
}

// Busca média e avaliações para exibir
$media = $avaliacao->averageByProduct($proID);
$avaliacoesStmt = $avaliacao->readByProduct($proID);

?>



    

<div class="container-display-produto">
<div class="container-display-fotos-produto"> <img class="produto-foto-destaque" src="<?php echo $produto['proFoto']; ?>"  id="imagemPrincipal"> </img>
<div class="produto-foto-frame">
        <img  src="<?php echo $produto['proFoto2']; ?>"  alt="Imagem 2" onclick="trocarImagem(this)">
        <img  src="<?php echo $produto['proFoto3']; ?>"  alt="Imagem 3" onclick="trocarImagem(this)">
       
        
      </div>
</div>

<div class="container-display-infos-produto">
    
<spam class="produto-display-nome"><?= $proNome ?></spam><br>


<p class="produto-display-preco">R$ <?= $proPreco ?> 
 <!-- <php
 $lojNome = $produto->getLoja($proLojaID);
        echo "<p>Vendido por <a href='perfil-loja.php?lojID={$proLojaID}' style='text-decoration: none; color: #ff6b00;'> {$lojNome} </a></p>";
         ?> -->
            <br>
            <?php
            // Mostrar média como estrelas (arredondada)
            $mediaRounded = $media !== null ? (int) round($media) : 0;
            for ($i = 1; $i <= 5; $i++) {
                if ($i <= $mediaRounded) {
                    echo '<i class="bi bi-star-fill" style="color: #ffb400"></i>';
                } else {
                    echo '<i class="bi bi-star" style="color: #ffb400"></i>';
                }
            }
            echo ' <span style="font-weight:600;">' . ($media !== null ? number_format($media, 1) : '0.0') . ' (' . $mediaRounded . '/5)</span>';
            ?>
            <br>
            <?= $proDescricao ?>

      <br>

      <button style="background-color: whitesmoke; border: 0px ;" onclick="decrementar()">−</button>
  <span id="contador">0</span>
  <button style="background-color: whitesmoke; border: 0px ;" onclick="incrementar()">+</button>


  <script>
    let contador = 0;

    function atualizarDisplay() {
      document.getElementById('contador').textContent = contador;
    }

    function incrementar() {
      contador++;
      atualizarDisplay();
    }

    function decrementar() {
      if (contador > 0) {
        contador--;
        atualizarDisplay();
      }
    }
  </script>




  <br>
  
      <button class="btn btn-primary" id="addCarrinho">Adicionar ao carrinho <i class="bi bi-bag-plus-fill"></i></button>

      <!-- avaliações movidas para container específico (ver abaixo) -->

      <!-- <button class="display-produto-botao-favorito"> Adiconar aos favoritos <i class="bi bi-bookmark-heart-fill"></i></button> -->

      <!-- <form class="display-produto-botao-carrinho" action="add-carrinho.php" method="post">
         <input type="submit" value="Adiconar ao carrinho">  <i class="bi bi-bag-plus-fill"></i>
        </form> -->
</div>

</div>

 <!-- <div class="container-display-produto-loja">Vendido por 
 
</div>  -->

<!-- Container específico para avaliações (abaixo do produto) -->
<div class="container-avaliacoes">
  <div class="avaliacoes">
    <h4>Avaliações</h4>
    <?php if (!empty($message)): ?>
        <div class="avaliacao-message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['usuID'])): ?>
        <?php if ($avaliacao->hasUserReviewed($_SESSION['usuID'], $proID)): ?>
            <p class="avaliacao-message">Você já avaliou este produto.</p>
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
                    <button type="submit" name="submit_avaliacao" class="btn btn-success">Enviar avaliação</button>
                </div>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <p><a href="login.php">Faça login</a> para enviar uma avaliação.</p>
    <?php endif; ?>

    <div class="avaliacao-list">
        <?php
        $avaliacoes = $avaliacoesStmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$avaliacoes) {
            echo '<p>Nenhuma avaliação ainda.</p>';
        } else {
            // Mostrar apenas as últimas 3 avaliações
            $avaliacoes_limitadas = array_slice($avaliacoes, 0, 3);
            foreach ($avaliacoes_limitadas as $av) {
                $nota = intval($av['avaNota']);
                echo '<div class="avaliacao-item">';
                echo '<div class="avaliacao-usuario">' . htmlspecialchars($av['usuarioNome'] ?? 'Usuário') . '<span class="avaliacao-stars"> ';
                for ($i=1;$i<=5;$i++) {
                    if ($i <= $nota) echo '<i class="bi bi-star-fill"></i>'; else echo '<i class="bi bi-star"></i>';
                }
                echo '</span>';

                // botão de excluir para o autor
                if (isset($_SESSION['usuID']) && (int)$_SESSION['usuID'] === (int)$av['avaUsuID']) {
                    echo ' <form method="post" action="handlerDeleteAvaliacao.php" style="display:inline; margin-left:12px;" onsubmit="return confirm(\'Excluir avaliação?\');">';
                    echo '<input type="hidden" name="avaID" value="' . intval($av['avaID']) . '">';
                    echo '<input type="hidden" name="proID" value="' . intval($proID) . '">';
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
            
            // Mostrar botão "Ver todas as avaliações" se houver mais de 3
            if (count($avaliacoes) > 3) {
                echo '<button class="btn-ver-todas-avaliacoes" onclick="abrirModalAvaliacoes()">Ver todas as avaliações (' . count($avaliacoes) . ')</button>';
            }
        }
        ?>
    </div>
    
    <!-- Modal para todas as avaliações com filtro -->
    <div id="modalAvaliacoes" class="modal-avaliacoes">
        <div class="modal-avaliacoes-conteudo">
            <div class="modal-avaliacoes-header">
                <h3>Todas as avaliações</h3>
                <button class="modal-avaliacoes-fechar" onclick="fecharModalAvaliacoes()">&times;</button>
            </div>
            
            <div class="modal-avaliacoes-filtro">
                <label>Filtrar por estrelas:</label>
                <div class="filtro-estrelas">
                    <button class="filtro-btn filtro-ativo" onclick="filtrarAvaliacoes(0)">Todas</button>
                    <button class="filtro-btn" onclick="filtrarAvaliacoes(5)">★★★★★ (5)</button>
                    <button class="filtro-btn" onclick="filtrarAvaliacoes(4)">★★★★☆ (4)</button>
                    <button class="filtro-btn" onclick="filtrarAvaliacoes(3)">★★★☆☆ (3)</button>
                    <button class="filtro-btn" onclick="filtrarAvaliacoes(2)">★★☆☆☆ (2)</button>
                    <button class="filtro-btn" onclick="filtrarAvaliacoes(1)">★☆☆☆☆ (1)</button>
                </div>
            </div>
            
            <div class="modal-avaliacoes-lista">
                <?php
                foreach ($avaliacoes as $av) {
                    $nota = intval($av['avaNota']);
                    echo '<div class="avaliacao-item-modal" data-nota="' . $nota . '">';
                    echo '<div class="avaliacao-usuario">' . htmlspecialchars($av['usuarioNome'] ?? 'Usuário') . '<span class="avaliacao-stars"> ';
                    for ($i=1;$i<=5;$i++) {
                        if ($i <= $nota) echo '<i class="bi bi-star-fill"></i>'; else echo '<i class="bi bi-star"></i>';
                    }
                    echo '</span>';

                    // botão de excluir para o autor
                    if (isset($_SESSION['usuID']) && (int)$_SESSION['usuID'] === (int)$av['avaUsuID']) {
                        echo ' <form method="post" action="handlerDeleteAvaliacao.php" style="display:inline; margin-left:12px;" onsubmit="return confirm(\'Excluir avaliação?\');">';
                        echo '<input type="hidden" name="avaID" value="' . intval($av['avaID']) . '">';
                        echo '<input type="hidden" name="proID" value="' . intval($proID) . '">';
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
                ?>
            </div>
        </div>
    </div>
  </div>
</div>


<script>
document.getElementById('addCarrinho').addEventListener('click', function () {
    const nome = <?= json_encode($proNome) ?>;
    const preco = parseFloat(<?= json_encode($proPreco) ?>);
    const descricao = <?= json_encode($proDescricao) ?>;
    const imagem = document.getElementById('imagemPrincipal').src;
    const quantidade = parseInt(document.getElementById('contador').textContent);
    const loja = "Solum"; 
    
    if (quantidade < 1) {
        alert("Escolha ao menos 1 unidade do produto.");
        return;
    }

    const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

    
    const itemExistente = carrinho.find(item => item.nome === nome && item.preco === preco);

    if (itemExistente) {
        itemExistente.quantidade += quantidade;
    } else {
        carrinho.push({
            id: Date.now(), 
            nome: nome,
            preco: preco,
            precoOriginal: null, 
            imagem: imagem,
            loja: loja,
            quantidade: quantidade
        });
    }

    localStorage.setItem('carrinho', JSON.stringify(carrinho));

    alert('Produto adicionado ao carrinho!');
    // Atualiza badges (se a função estiver definida em carrinho.js)
    if (typeof window.refreshBadges === 'function') {
        window.refreshBadges();
    }
});

// Funções para o modal de avaliações
function abrirModalAvaliacoes() {
    document.getElementById('modalAvaliacoes').style.display = 'flex';
}

function fecharModalAvaliacoes() {
    document.getElementById('modalAvaliacoes').style.display = 'none';
}

let filtroAtual = 0;

function filtrarAvaliacoes(nota) {
    filtroAtual = nota;
    
    // Atualizar botões de filtro
    const botoesFiltro = document.querySelectorAll('.filtro-btn');
    botoesFiltro.forEach(btn => btn.classList.remove('filtro-ativo'));
    event.target.classList.add('filtro-ativo');
    
    // Mostrar/ocultar avaliações
    const avaliacoesItems = document.querySelectorAll('.avaliacao-item-modal');
    avaliacoesItems.forEach(item => {
        if (nota === 0 || parseInt(item.getAttribute('data-nota')) === nota) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Fechar modal ao clicar fora dele
window.addEventListener('click', function(event) {
    const modal = document.getElementById('modalAvaliacoes');
    if (event.target === modal) {
        fecharModalAvaliacoes();
    }
});
</script>



<?php 
    function isInFavorites($productId) {
    return isset($_SESSION['favorites']) && in_array($productId, $_SESSION['favorites']);
}


function formatPrice($price) {
    return 'R$ ' . number_format($price, 2, ',', '.');
}
?>


<?php require_once("handlerSelectProdutos.php") ?>
<div class="containerProdutos">

    <h1 class="titulo">Explore outros produtos</h1>

    <p class="titulo-descricao">
        
    </p>

    <div class="products-grid">
        <?php foreach ($produtos as $produto): ?>
            <div class="product-card" data-product-id="<?php echo $produto['proID']; ?>" data-category="<?php echo $produto['proCatID']; ?>">
                <div class="product-image">
                    <img src="<?php echo $produto['proFoto']; ?>"
                        alt="<?php echo htmlspecialchars($produto['proNome']); ?>"
                        loading="lazy">

                    <button class="favorite-btn <?php echo isInFavorites($produto['proID']) ? 'active' : ''; ?>"
                        data-product-id="<?php echo $produto['proID']; ?>">
                        <i class="bi bi-bookmarks"></i>
                    </button>
                </div>

                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($produto['proNome']); ?></h3>
                    <div class="product-price"><?php echo formatPrice($produto['proPreco']); ?></div>
                    

                    <div class="product-actions">
                     
                        <a href="produto.php?proID=<?php echo $produto['proID']; ?>" class="btn-primary">
    Ver Detalhes
</a>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>















<?php require_once("./utils/footer.php") ?>