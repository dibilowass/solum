<?php
// Página simples que informa que o usuário foi cadastrado com sucesso
require_once 'utils/header.php';
?>

<div class="container" style="min-height:60vh; display:flex; align-items:center; justify-content:center;">
    <div class="card" style="max-width:720px; width:100%; padding:30px; text-align:center; border-radius:12px; box-shadow:0 8px 30px rgba(0,0,0,0.08);">
        <img src="assets/imagens/logo-solum.png" alt="Solum" style="width:110px; margin-bottom:18px;">
        <h2 style="margin-bottom:8px;">Cadastro realizado com sucesso!</h2>
        <p style="color:#666; margin-bottom:20px;">Sua conta foi criada. Agora você pode entrar usando seu e-mail e senha.</p>

        <a href="login.php" class="btn btn-primary" style="padding:10px 22px; font-weight:600;">Ir para Login</a>

        <div style="margin-top:18px; color:#888; font-size:0.95rem;">
            <a href="index.php" style="color:#555;">Voltar à página inicial</a>
        </div>
    </div>
</div>

<?php
require_once 'utils/footer.php';
?>