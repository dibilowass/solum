<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

require_once("./utils/header.php");

if (isset($_SESSION['usuID'])) {
    require_once("./utils/navbar_logado.php");
} else {
    require_once("./utils/navbar_nao-logado.php");
}
?>
<?php if (!empty($_SESSION['erroCadastro'])): ?>
    <div class="container" style="margin-top:18px;">
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($_SESSION['erroCadastro']); ?>
        </div>
    </div>
    <?php unset($_SESSION['erroCadastro']); ?>
<?php endif; ?>
<br>
<br>


<div class="corpo-cadastro" style=" font-family: 'Zain';
    font-style: normal;
    font-weight: 400;">
<form class="row m-2 form-cadastro" method="POST"  action="handlerInsertUsuario.php">
    
    <h1 class="title"> Cadastro </h1>

    <div class="col-md-4">
        <label for="inputAddress" class="form-label">Nome</label>
        <input type="text" class="form-control" name="nome" required>
    </div>

    <div class="col-md-4" >
        <label for="inputEmail4" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>

    <div class="col-md-3">
        <label for="inputPassword4" class="form-label">Senha</label>
        <input type="password" class="form-control" name="senha" aria-describedby="passwordHelpBlock" required>
        <small id="passwordHelpBlock" class="form-text text-muted">
            Sua senha deve ter entre 8 e 20 caracteres.
        </small>
    </div>
<!-- 
    <div class="col-md-5">
        <label for="inputCity" class="form-label">Endereço</label>
        <input type="text" class="form-control" name="endereco" required>
    </div> -->

    <div class="col-md-2">
        <label for="inputState" class="form-label">Cidade</label>
        <select name="cidade" class="form-select" required>
            <option selected>Escolha...</option>
           
    <?php

    require_once("handlerSelectCidade.php");
        if($num > 0){
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

                extract($row);

                echo "<option>{$cidNome}</option> ";

            }
   
        }
        else{
            echo "<p>Nenhuma opção foi encontrada</p>";
        }

    ?>
    
        </select>
    </div> 

    <div class="col-md-2">
        <label for="inputCep" class="form-label">Cep</label>
        <input type="text" class="form-control" name="cep" required>
    </div>

    
    <div class="col-md-2">
        <label for="inputTel" class="form-label">Telefone</label>
        <input type="number" class="form-control" name="telefone" required>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="gridCheck" required>
            <label class="form-check-label" for="gridCheck">
                Ao utilizar este site, você concorda com a nossa Política de Privacidade.
            </label>
        </div>

        <label>
               Não utilize seus dados reais.
            </label>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Criar conta</button>
    </div>

</form>
</div>



<?php require_once("./utils/footer.php") ?>