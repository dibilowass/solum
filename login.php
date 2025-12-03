<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

require_once './config/db.php';

$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuEmail = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['usuSenha'])) {
        $_SESSION['usuID'] = $usuario['usuID'];
        $_SESSION['usuNome'] = $usuario['usuNome'];

        if (isset($usuario['usuTipo'])) {
            $_SESSION['usuTipo'] = $usuario['usuTipo'];
        }

        header("Location: index.php");
        exit;
    } else {
        $_SESSION['erroLogin'] = "E-mail ou senha inválidos.";
        header("Location: login.php");
        exit;
    }
}

// Se chegou aqui, renderiza a página de login (GET)
require_once 'utils/header.php';
?>

<div class="container" style="min-height:65vh; display:flex; align-items:center; justify-content:center;">
    <div class="card p-4" style="max-width:480px; width:100%; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.06);">
        <div style="text-align:center; margin-bottom:10px;">
            <img src="assets/imagens/logo-solum.png" alt="Solum" style="width:96px;">
        </div>

        <?php if (!empty($_SESSION['erroLogin'])): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($_SESSION['erroLogin']); ?>
            </div>
            <?php unset($_SESSION['erroLogin']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['sucessoCadastro'])): ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars($_SESSION['sucessoCadastro']); ?>
            </div>
            <?php unset($_SESSION['sucessoCadastro']); ?>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control" required>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
                <a href="cadastro.php">Não possui conta? Cadastre-se</a>
                <button type="submit" class="btn btn-primary">Entrar</button>
            </div>
        </form>
    </div>
</div>

<?php
require_once 'utils/footer.php';
?>