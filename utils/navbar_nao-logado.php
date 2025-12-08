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


<!-- icon sobre nós -->
  <div class="navlink">
    <a href="sobre-nos.php" style="text-decoration:none; display: flex; align-items: center; justify-content: center;">
      <span class="icone" title="Sobre Nós" style="display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-question-circle azul" style="font-size: 1.7rem;"></i>
      </span>
    </a>
  </div>

  <!-- icon conta -->
  <div class="navlink">
    <div class="login-menu-trigger" style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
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

<!-- Login Modal -->
<div class="login-modal" id="loginModal">
  <div class="login-modal-content">
    <button class="login-modal-close" type="button">&times;</button>
    
    <h2 class="login-modal-title">Entrar na Conta</h2>
    <div class="login-modal-divider"></div>

    <form action="login.php" method="post" class="login-modal-form">
      <div class="login-form-group">
        <label for="email" class="login-form-label">E-mail</label>
        <input type="email" id="email" name="email" class="login-form-input" required>
      </div>

      <div class="login-form-group">
        <label for="senha" class="login-form-label">Senha</label>
        <div class="login-password-wrapper">
          <input type="password" id="senha" name="senha" class="login-form-input" required>
          <button type="button" class="login-password-toggle" data-toggle="false">
            <i class="bi bi-eye-fill"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="login-submit-btn">
        <i class="bi bi-box-arrow-in-right"></i> Entrar
      </button>
    </form>

    <div class="login-modal-divider"></div>

    <div class="login-modal-footer">
      <span>Ainda não tem conta?</span>
      <a href="cadastro.php" class="login-register-link">Cadastre-se aqui</a>
    </div>
  </div>
</div>

<!-- Login Modal Backdrop -->
<div class="login-modal-backdrop" id="loginModalBackdrop"></div>

<!-- Register Modal -->
<div class="register-modal" id="registerModal">
  <div class="register-modal-content">
    <button class="register-modal-close" type="button">&times;</button>
    
    <h2 class="register-modal-title">Criar Conta</h2>
    <div class="register-modal-divider"></div>

    <form action="handlerInsertUsuario.php" method="POST" class="register-modal-form">
      <div class="register-form-row">
        <div class="register-form-group">
          <label for="reg-nome" class="register-form-label">Nome</label>
          <input type="text" id="reg-nome" name="nome" class="register-form-input" required>
        </div>

        <div class="register-form-group">
          <label for="reg-email" class="register-form-label">E-mail</label>
          <input type="email" id="reg-email" name="email" class="register-form-input" required>
        </div>
      </div>

      <div class="register-form-row">
        <div class="register-form-group">
          <label for="reg-senha" class="register-form-label">Senha</label>
          <div class="register-password-wrapper">
            <input type="password" id="reg-senha" name="senha" class="register-form-input" required>
            <button type="button" class="register-password-toggle" data-toggle="false">
              <i class="bi bi-eye-fill"></i>
            </button>
          </div>
          <small class="register-form-hint">Sua senha deve ter entre 8 e 20 caracteres.</small>
        </div>

        <div class="register-form-group">
          <label for="reg-cidade" class="register-form-label">Cidade</label>
          <select name="cidade" id="reg-cidade" class="register-form-select" required>
            <option selected>Escolha...</option>
            <?php require_once("handlerSelectCidade.php"); ?>
            <?php
            if($num > 0){
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    extract($row);
                    echo "<option>{$cidNome}</option>";
                }
            }
            else{
                echo "<option>Nenhuma opção foi encontrada</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <div class="register-form-row">
        <div class="register-form-group">
          <label for="reg-cep" class="register-form-label">CEP</label>
          <input type="text" id="reg-cep" name="cep" class="register-form-input" required>
        </div>

        <div class="register-form-group">
          <label for="reg-telefone" class="register-form-label">Telefone</label>
          <input type="number" id="reg-telefone" name="telefone" class="register-form-input" required>
        </div>
      </div>

      <div class="register-form-group register-form-checkbox">
        <label class="register-checkbox-label">
          <input type="checkbox" name="privacidade" required>
          <span>Ao utilizar este site, você concorda com a Política de Privacidade.</span>
        </label>
        <small class="register-form-hint">Não utilize seus dados reais.</small>
      </div>

      <button type="submit" class="register-submit-btn">Criar conta</button>
    </form>

    <div class="register-modal-divider"></div>

    <div class="register-modal-footer">
      <span>Já possui conta?</span>
      <a href="#" class="register-login-link" data-action="switch-to-login">Entrar aqui</a>
    </div>
  </div>
</div>

<!-- Register Modal Backdrop -->
<div class="register-modal-backdrop" id="registerModalBackdrop"></div>

<!-- Success Modal -->
<div class="success-modal" id="successModal">
  <div class="success-modal-content">
    <div class="success-modal-icon">
      <i class="bi bi-check-circle"></i>
    </div>
    
    <h2 class="success-modal-title">Cadastro concluído</h2>
    
    <p class="success-modal-message">Seu cadastro foi realizado com sucesso!</p>
    
    <button class="success-modal-btn" id="successModalBtn">Quero vender</button>
  </div>
</div>

<!-- Success Modal Backdrop -->
<div class="success-modal-backdrop" id="successModalBackdrop"></div>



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

  <!-- Categorias -->
  <a href="explorar-produtos.php" class="mobile-nav-item" title="Categorias">
    <i class="bi bi-grid-3x3-gap-fill"></i>
    <span>Categorias</span>
  </a>

  <!-- Lojas -->
  <a href="lojas.php" class="mobile-nav-item" title="Lojas">
    <i class="bi bi-shop"></i>
    <span>Lojas</span>
  </a>

  <!-- Vender -->
  <a href="vender.php" class="mobile-nav-item" title="Vender">
    <i class="bi bi-tag"></i>
    <span>Vender</span>
  </a>

  <!-- Entrar/Cadastrar -->
  <button class="mobile-nav-item login-menu-trigger" title="Entrar">
    <i class="bi bi-person-plus-fill"></i>
    <span>Entrar</span>
  </button>
</div>

<!-- Mobile-only Login Modal (bottom sheet) -->
<div id="mobileLoginModal" class="mobile-login-modal" aria-hidden="true">
  <div class="mobile-login-modal-backdrop" id="mobileLoginModalBackdrop"></div>
  <div class="mobile-login-sheet" role="dialog" aria-modal="true" aria-labelledby="mobileLoginTitle">
    <div class="mobile-login-header">
      <div class="mobile-login-title" id="mobileLoginTitle">Entrar</div>
      <button class="mobile-login-close" aria-label="Fechar">&times;</button>
    </div>

    <form action="login.php" method="post" class="mobile-login-form">
      <div class="form-group">
        <label for="mobile-email">E-mail</label>
        <input id="mobile-email" name="email" type="email" required>
      </div>

      <div class="form-group">
        <label for="mobile-senha">Senha</label>
        <div style="display:flex; gap:8px; align-items:center;">
          <input id="mobile-senha" name="senha" type="password" required style="flex:1;">
          <button type="button" class="mobile-password-toggle" aria-pressed="false" style="background:transparent;border:none;font-size:1.1rem;">👁️</button>
        </div>
      </div>

      <button type="submit" class="mobile-login-submit">Entrar</button>
    </form>

    <div class="mobile-login-alt">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></div>
  </div>
</div>

<script>
  if (typeof syncCartCounter === 'function') {
    syncCartCounter();
  }
</script>

<link rel="stylesheet" href="css/mobile-login-modal.css">
<script src="js/mobile-login-modal.js" defer></script>