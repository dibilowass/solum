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
    <a href="index.php"> <img src="assets\imagens\logo-solum.png"> </a>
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

    <div  class="icon-fav" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling"
      aria-controls="offcanvasScrolling">
      <span class="icone"> <i class="bi bi-suit-heart azul" style="font-size: 1.7rem;"></i> </span>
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
        <i class="bi bi-person-add"></i> 
      </span>
      <div style="display: flex; flex-direction: column; gap: 2px;">
        <h7 class="txt-welcome" style="margin: 0; font-size: 0.85rem;">Bem-vindo!</h7>
        <h7 class="txt-welcome" style="margin: 0; font-weight: 700;">Entre ou Cadastre-se</h7>
      </div>
    </div>

  </div>

</div>

<div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasScrolling" aria-labelledby="offcanvasScrollingLabel">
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

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header cinza">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Entrar na conta</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body cinza">
    <div>
      <form action="login.php" method="post">
        <label>E-mail</label><br>
        <input class="cadastro-caixa" type="email" name="email" required><br><br>
        <label>Senha</label><br>
        <input class="cadastro-caixa" type="password" name="senha" required><br><br>
        <h5> Não possui uma conta? <a href="cadastro.php">Crie uma aqui!</a></h5>
        <button type="submit" value="Entrar" class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Entrar </button>
      </form>
      <hr>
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
    <div class="dropbtn"> Categorias </div>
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
  <a href="vender.php"> Vender</a>
  </div>


</div>
  <?php
    $currentScript = basename($_SERVER['PHP_SELF']);
    if ($currentScript !== 'index.php' && file_exists(__DIR__ . '/caminhos.php')) {
        require_once __DIR__ . '/caminhos.php';
    }
    ?>

<div class="mobile-bottom-nav">
  <!-- Home -->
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

  <button class="mobile-nav-item" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" title="Entrar">
    <i class="bi bi-person-plus-fill"></i>
    <span>Entrar</span>
  </button>
</div>

<script>
  if (typeof syncCartCounter === 'function') {
    syncCartCounter();
  }
</script>