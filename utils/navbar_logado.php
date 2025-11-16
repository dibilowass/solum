<div class="mobile-search-bar">
  <div class="mobile-search-container">
    <a href="index.php" class="mobile-logo">
      <img src="assets/imagens/logo-solum.png" alt="Solum">
    </a>
    <form class="mobile-search-form" action="buscar-produtos.php" method="GET">
      <input type="text" name="q" placeholder="Buscar..." id="mobileSearchInput">
      <button type="submit"><i class="bi bi-search"></i></button>
    </form>
  </div>
</div>

<div class="nav">

  <!-- logoo -->
  <div class="navlogo">
    <a href="index.php"> <img src="assets/imagens/logo-solum.png"> </a>
  </div>

  <!-- barra de pesquisa -->
  <div class="navbar-pesquisa">
    <form class="form-pesquisa" action="buscar-produtos.php" method="GET">
      <input type="text" name="q" placeholder="Buscar produtos sustentáveis..." id="inputPesquisa">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>
  </div>
  <style>
    #buscar::placeholder {
      color: #ccc !important;
    }
  </style>


  <!-- icon favoritos -->
  <div class="navlink">

    <div class="icon-fav" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling"
      aria-controls="offcanvasScrolling">
      <span class="icone"> <i class="bi bi-suit-heart azul" style="font-size: 1.7rem;"></i> </span>
      
    </div>

    <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1"
      id="offcanvasScrolling" aria-labelledby="offcanvasScrollingLabel">

      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasScrollingLabel">Favoritos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>

      <div class="offcanvas-body">
        <div id="favoritosContainer">
          <p>Você ainda não adicionou produtos aos favoritos.</p>
        </div>
      </div>

    </div>

  </div>



  <!-- icon carrinho -->
   <div class="navlink">
    <a href="carrinho.php" style="text-decoration:none;"><i class="bi bi-bag azul" style="font-size: 1.7rem;"> </i> <span id="contadorCarrinho" class="badge-contador" style="position:relative; top:-12px; left:-6px; background:#ff6b00; color:white; padding:2px 6px; border-radius:0; font-size:12px; text-decoration:none;  font-family: 'Zain';
    font-style: normal;
    font-weight: 400;">0</span></a>
  </div>

  <!-- icon conta -->
  <div class="navlink">
    <div type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
      <span class="icone"> 
        <i class="bi bi-person-gear"></i> 
      </span>
      <?php if (isset($_SESSION['usuNome'])): ?>
        <h7 class="txt-welcome">Olá, <?php echo htmlspecialchars($_SESSION['usuNome']); ?>!</h7>
      <?php endif; ?>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
      <div class="offcanvas-header cinza">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Conta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body cinza">
        <div>
          <a href="alterar-dados.php" class="nav-off-botoes"> <i class="bi bi-gear-fill azul"></i> Alterar dados </a>
          <br>
          <a href="cadastrar-pagamento.php" class="nav-off-botoes"> <i class="bi bi-credit-card-2-front-fill azul"></i> Cadastrar métodos de pagamento </a> 
          <br>
          <a href="encerrar-sessao.php" class="nav-off-botoes"> <i class="bi bi-box-arrow-left azul"></i> Sair da conta</a>
          <hr>
        </div>
      </div>
    </div>
  </div>



</div>



<div class="navcategoria">

  <div class="navlinkcategoria">
    <a href="sobre-nos.php"> Sobre </a>
  </div>

  <div class="navlinkcategoria">
    <a href="explorar-produtos.php"> Produtos </a>
  </div>

  <div class="dropdown">
    <div class="dropbtn">Categorias</div>
    <div class="dropdown-content">

      <?php require_once("handlerSelectCategorias.php") ?>

      <?php
      if ($num > 0) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
          extract($row);
          echo "<a href='explorar-categorias.php?catID={$catID}'>{$catNome}</a> ";
        }
      } else {
        echo "<p>Nenhuma categoria foi encontrada</p>";
      }
      ?>

    </div>

  </div>

  


  <div class="navlinkcategoria">
    <a href="lojas.php"> Lojas </a>
  </div>

  

  <div class="navlinkcategoria">
    <?php
      // Verifica se usuário é vendedor
      if (isset($_SESSION['usuID'])) {
        try {
          require_once __DIR__ . "/../config/db.php";
          $database = new Database();
          $conn = $database->getConnection();
          
          $checkQuery = "SELECT vendID FROM vendedores WHERE vendUsuID = :usuID LIMIT 1";
          $checkStmt = $conn->prepare($checkQuery);
          $checkStmt->bindParam(':usuID', $_SESSION['usuID'], PDO::PARAM_INT);
          $checkStmt->execute();
          
          if ($checkStmt->rowCount() > 0) {
            $vend = $checkStmt->fetch(PDO::FETCH_ASSOC);
            $vendID = $vend['vendID'];
            $lojaExiste = false;
            try {
              $checkLojaQuery = "SELECT lojID FROM lojas WHERE lojVendedorID = :vendID LIMIT 1";
              $checkLojaStmt = $conn->prepare($checkLojaQuery);
              $checkLojaStmt->bindParam(':vendID', $vendID, PDO::PARAM_INT);
              $checkLojaStmt->execute();
              $lojaExiste = ($checkLojaStmt->rowCount() > 0);
            } catch (Exception $e) {
              $lojaExiste = false;
            }
            
            if ($lojaExiste) {
              echo '<a href="pag-vender.php" style="text-decoration: none; color: #ebebeb;"> Vender</a>';
            } else {
              echo '<a href="pag-cadastro-loja.php" style="text-decoration: none; color: #ebebeb;"> Vender</a>';
            }
          } else {
            echo '<a href="vender.php" style="text-decoration: none; color: #ebebeb;"> Vender</a>';
          }
        } catch (Exception $e) {
          echo '<a href="vender.php" style="text-decoration: none; color: #ebebeb;"> Vender</a>';
        }
      }
    ?>
  </div>

</div>

  <?php
    $currentScript = basename($_SERVER['PHP_SELF']);
    if ($currentScript !== 'index.php' && file_exists(__DIR__ . '/caminhos.php')) {
        require_once __DIR__ . '/caminhos.php';
    }
    ?>

<div class="mobile-bottom-nav">
  <a href="index.php" class="mobile-nav-item" title="Home">
    <i class="bi bi-house-fill"></i>
    <span>Home</span>
  </a>

  <button class="mobile-nav-item" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling" title="Favoritos">
    <i class="bi bi-suit-heart-fill"></i>
    <span>Favoritos</span>
  </button>

  <a href="explorar-produtos.php" class="mobile-nav-item" title="Categorias">
    <i class="bi bi-grid-3x3-gap-fill"></i>
    <span>Categorias</span>
  </a>

  <a href="carrinho.php" class="mobile-nav-item" title="Carrinho">
    <i class="bi bi-bag-fill"></i>
    <span id="mobile-cart-badge" class="mobile-cart-badge" style="display:none;">0</span>
  </a>

  <button class="mobile-nav-item" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" title="Perfil">
    <i class="bi bi-person-fill"></i>
    <span>Perfil</span>
  </button>
</div>

<script>
  if (typeof syncCartCounter === 'function') {
    syncCartCounter();
  }
</script>
