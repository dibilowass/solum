<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();
?>


<?php require_once("./utils/header.php"); ?>
<?php
if (isset($_SESSION['usuID'])) {

    require_once("./utils/navbar_logado.php");
} else {

    require_once("./utils/navbar_nao-logado.php");
}
?>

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

    <h1 class="titulo">Explore nossos produtos</h1>

    <p class="titulo-descricao">
        
    </p>

    <div class="container-filtro-produtos">
      <aside class="filtro-sidebar">
        <h3 class="filtro-titulo">Filtrar</h3>
        
        <form method="GET" action="explorar-produtos.php" class="form-filtros">
          
          <div class="filtro-group">
            <label for="catID">Categorias</label>
            <select name="catID" id="catID">
              <option value="">Todas as categorias</option>
              <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['catID'] ?>" <?= (isset($_GET['catID']) && $_GET['catID']==$cat['catID']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['catNome']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="filtro-group">
            <label for="lojID">Lojas</label>
            <select name="lojID" id="lojID">
              <option value="">Todas as lojas</option>
              <?php foreach ($lojas as $loj): ?>
                <option value="<?= $loj['lojID'] ?>" <?= (isset($_GET['lojID']) && $_GET['lojID']==$loj['lojID']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($loj['lojNome']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="filtro-group">
            <label for="minPrice">Preço mínimo</label>
            <input type="number" step="0.01" id="minPrice" name="minPrice" placeholder="0,00" value="<?= isset($_GET['minPrice']) ? htmlspecialchars($_GET['minPrice']) : '' ?>">
          </div>

          <div class="filtro-group">
            <label for="maxPrice">Preço máximo</label>
            <input type="number" step="0.01" id="maxPrice" name="maxPrice" placeholder="9.999,99" value="<?= isset($_GET['maxPrice']) ? htmlspecialchars($_GET['maxPrice']) : '' ?>">
          </div>

          <div class="filtro-group">
            <label for="sort">Ordenar</label>
            <select name="sort" id="sort">
              <option value="">Ordenar</option>
              <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort']=='price_asc') ? 'selected' : '' ?>>Preço: menor para maior</option>
              <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort']=='price_desc') ? 'selected' : '' ?>>Preço: maior para menor</option>
              <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort']=='newest') ? 'selected' : '' ?>>Novos</option>
              <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort']=='oldest') ? 'selected' : '' ?>>Antigos</option>
            </select>
          </div>

          <button type="submit" class="filtro-btn filtro-btn-primary">Filtrar</button>
          <a href="explorar-produtos.php" class="filtro-btn filtro-btn-secondary">Limpar</a>
        </form>
      </aside>

      <div class="produtos-container">
        <div class="produtos-grid-3">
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
    </div>

</div>


<?php require_once("./utils/footer.php") ?>

<style>

  .container-filtro-produtos {
    font-family: 'Zain', sans-serif;
    display: flex;
    gap: 30px;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 5%;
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
