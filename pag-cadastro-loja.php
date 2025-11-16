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

require_once("./utils/header.php");
echo '<link rel="stylesheet" href="css/cadastro.css">';

if (isset($_SESSION['usuID'])) {
    require_once( "./utils/navbar_logado.php");
} else {
   require_once( "./utils/navbar_nao-logado.php");
}

// Verifica se usuário está logado
if (!isset($_SESSION['usuID'])) {
    echo "<script>
        alert('Você precisa estar logado para criar uma loja.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// Verifica se usuário é vendedor
require_once "config/db.php";
$database = new Database();
$conn = $database->getConnection();

$checkQuery = "SELECT vendID FROM vendedores WHERE vendUsuID = :usuID";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bindParam(':usuID', $_SESSION['usuID'], PDO::PARAM_INT);
$checkStmt->execute();

if ($checkStmt->rowCount() === 0) {
    echo "<script>
        alert('Você não é um vendedor registrado. Por favor, complete o cadastro de vendedor primeiro.');
        window.location.href = 'vender.php';
    </script>";
    exit;
}

// Obtém o vendID do usuário
$vendedor = $checkStmt->fetch(PDO::FETCH_ASSOC);
$_SESSION['vendID'] = $vendedor['vendID'];

?>

<h1 class="titulo">Criar Sua Loja</h1>

<p class="titulo-descricao">
    Insira os dados da sua loja para começar a vender no Solum.<br>
</p>

<div style="background: #e7f3ff; border-left: 4px solid #2196F3; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
    <strong style="color: #1565c0;">ℹ️ Informação Importante:</strong><br>
    <span style="color: #333; font-size: 14px;">Sua loja será submetida para aprovação. Nosso time de moderação analisará e você receberá uma resposta em breve via email.</span>
</div>

<div class="corpo-cadastro">
<form class="row m-2 form-cadastro" method="POST" action="handlerInsertLoja.php" enctype="multipart/form-data">

    <div class="col-md-12">
        <label for="nomeLojaInput" class="form-label">Nome da Loja</label>
        <input type="text" class="form-control" id="nomeLojaInput" name="loj-nome" placeholder="Ex: Solum Eco" required>
    </div>

    <div class="col-md-12">
        <label for="descricaoLojaInput" class="form-label">Descrição da Loja</label>
        <textarea class="form-control" id="descricaoLojaInput" name="loj-descricao" rows="4" placeholder="Descreva sua loja, produtos e valores..." required></textarea>
    </div>

    <div class="col-md-12">
        <label for="fotoLojaInput" class="form-label">Foto da Loja</label>
        <input type="file" class="form-control" id="fotoLojaInput" name="loj-foto" accept="image/*" required>
        <small class="form-text text-muted">Formatos aceitos: JPG, PNG, GIF (máximo 5MB)</small>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Criar Loja</button>
        <a href="minhas-solicitacoes.php" class="btn btn-secondary" style="margin-left: 10px;">📋 Ver Minhas Solicitações</a>
    </div>

</form>
</div>

<?php require_once("./utils/footer.php"); ?>
