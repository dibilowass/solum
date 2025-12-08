<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

?>
<?php require_once("./utils/header.php");

if (isset($_SESSION['usuID'])) {

  require_once("./utils/navbar_logado.php");
} else {

  require_once("./utils/navbar_nao-logado.php");
}
?>

<?php
function generateStars($rating)
{
  $stars = '';
  $rounded = $rating !== null ? (int) round($rating) : 0;
  for ($i = 1; $i <= 5; $i++) {
    if ($i <= $rounded) $stars .= '<i class="bi bi-star-fill" style="color:#ffb400"></i>'; else $stars .= '<i class="bi bi-star" style="color:#ffb400"></i>';
  }
  return $stars;
}
?>
<?php require_once("handlerSelectLojas.php") ?>
<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/model/Avaliacao.php';
$database = new Database();
$db = $database->getConnection();
$avaliacaoModel = new Avaliacao($db);
?>


<div class="containerLojas">

  <h1 class="titulo">Nossas Lojas Parceiras</h1>

  <p class="titulo-descricao">
    Conheça as lojas que compartilham nossa missão de sustentabilidade
  </p>

  <div class="container-filtro-produtos">
    <aside class="filtro-sidebar">
      <h3 class="filtro-titulo">Filtrar</h3>
      
      <form method="GET" action="lojas.php" class="form-filtros">
        
        <div class="filtro-group">
          <label for="q">Buscar por nome</label>
          <input type="text" id="q" name="q" placeholder="Digite o nome..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
        </div>

        <div class="filtro-group">
          <label for="minProducts">Mínimo de produtos</label>
          <input type="number" id="minProducts" name="minProducts" placeholder="0" value="<?= isset($_GET['minProducts']) ? (int)$_GET['minProducts'] : '' ?>">
        </div>

        <div class="filtro-group">
          <label for="sort">Ordenar</label>
          <select name="sort" id="sort">
            <option value="">Ordenar</option>
            <option value="name_asc" <?= (isset($_GET['sort']) && $_GET['sort']=='name_asc') ? 'selected' : '' ?>>Nome A-Z</option>
            <option value="name_desc" <?= (isset($_GET['sort']) && $_GET['sort']=='name_desc') ? 'selected' : '' ?>>Nome Z-A</option>
            <option value="products_desc" <?= (isset($_GET['sort']) && $_GET['sort']=='products_desc') ? 'selected' : '' ?>>Mais produtos</option>
            <option value="products_asc" <?= (isset($_GET['sort']) && $_GET['sort']=='products_asc') ? 'selected' : '' ?>>Menos produtos</option>
          </select>
        </div>

        <button type="submit" class="filtro-btn filtro-btn-primary">Filtrar</button>
        <a href="lojas.php" class="filtro-btn filtro-btn-secondary">Limpar</a>
      </form>
    </aside>

    
    <div class="produtos-container">
      <div class="produtos-grid-3">
        <?php foreach ($lojas as $loja): ?>
          <div class="store-card" data-store-id="<?= $loja['lojID'] ?>">

            <div class="store-header">
              <img src="<?= $loja['lojLogo'] ? htmlspecialchars($loja['lojLogo']) : 'assets/imagens/placeholder-loja.png' ?>" alt="<?= htmlspecialchars($loja['lojNome']) ?>" loading="lazy">
            </div>

            <div class="store-info">

              <h3 class="store-name"><?= htmlspecialchars($loja['lojNome']) ?></h3>

              
              <div class="store-rating">
                <div class="stars">
                  <?php $avg = $avaliacaoModel->averageByLoja($loja['lojID']); echo generateStars($avg); ?>
                </div>
                <span class="rating-text"><?php echo $avg !== null ? number_format($avg,1) : '0.0'; ?>/5</span>
              </div>

              <div class="store-stats">
                <i class="fas fa-box"></i>
                <?= isset($loja['product_count']) ? (int)$loja['product_count'] . ' produtos' : '0 produtos' ?>
              </div>

              <p class="store-description"><?= htmlspecialchars($loja['lojDescricao']) ?></p>

              <a href="perfil-loja.php?lojID=<?php echo $loja['lojID']; ?>" class="btn btn-secondary" target="_blank">
                <i class="fas fa-store"></i> Visitar Loja
              </a>

            </div>

          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>




<?php require_once("./utils/footer.php") ?>

<style>
  .container-filtro-produtos {
    display: flex;
    gap: 30px;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 5%;
       font-family: 'Zain', sans-serif;
  }


  .filtro-sidebar {
    width: 250px;
    flex-shrink: 0;
    background: #F5F5F5;
    padding: 20px;
    border-radius: 8px;
    height: fit-content;
    position: sticky;
    top: 20px;
  }

  .filtro-titulo {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--primary-blue);
    margin-bottom: 20px;
    /* text-transform: uppercase; */
  }

  .filtro-group {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
  }

  .filtro-group label {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--dark-gray);
    margin-bottom: 6px;
    /* text-transform: uppercase; */
  }

  .filtro-group select,
  .filtro-group input {
    padding: 10px;
    border: 1px solid #DDD;
    border-radius: 4px;
    font-size: 0.95rem;
    font-family: inherit;
    background: white;
    color: var(--dark-gray);
  }

  .filtro-group select:focus,
  .filtro-group input:focus {
    outline: none;
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 2px rgba(66, 122, 118, 0.1);
  }

  .filtro-btn {
    width: 100%;
    padding: 12px;
    margin-bottom: 10px;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    /* text-transform: uppercase; */
  }

  .filtro-btn-primary {
    background: var(--primary-blue);
    color: white;
        border-radius: var(--border-radius);
      border: 2px solid var(--primary-orange);
  }

  .filtro-btn-primary:hover {
   background: #FFF7ED;
    border-color: var(--primary-orange);
    color: var(--primary-orange);
    transform: translateY(-1px);
  }

  .filtro-btn-secondary {
   margin-top: 5px;
    background: var(--primary-blue);
    color: var(--white);
    border: 2px solid var(--primary-orange);
    border-radius: var(--border-radius);
    font-weight: 700;
  }

  .filtro-btn-secondary:hover {
     background: var(--primary-orange);
    border-color: var(--primary-orange);
    color: #174143;
  }

  
  .produtos-container {
    flex: 1;
    min-width: 0;
  }

  
  .produtos-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-bottom: 40px;
  }

  
  @media (max-width: 1200px) {
    .produtos-grid-3 {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }

    .container-filtro-produtos {
      gap: 20px;
      padding: 0 3%;
    }

    .filtro-sidebar {
      width: 200px;
      padding: 15px;
    }
  }

  @media (max-width: 768px) {
    .container-filtro-produtos {
      flex-direction: column;
      gap: 20px;
      padding: 0 4%;
    }

    .filtro-sidebar {
      width: 100%;
      position: relative;
      top: auto;
      background: transparent;
      border-bottom: 2px solid #EEE;
      padding-bottom: 20px;
      margin-bottom: 20px;
    }

    .produtos-grid-3 {
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
    }

    .filtro-titulo {
      display: none;
    }

    .form-filtros {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
    }

    .filtro-btn {
      grid-column: 1 / -1;
      margin-bottom: 0;
    }
  }

  @media (max-width: 480px) {
    .produtos-grid-3 {
      grid-template-columns: 1fr;
      gap: 15px;
    }

    .form-filtros {
      grid-template-columns: 1fr;
      gap: 12px;
    }

    .filtro-sidebar {
      padding: 12px 0;
    }
  }
</style>

<?php require_once("./utils/footer.php") ?>