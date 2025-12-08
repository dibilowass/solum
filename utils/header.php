<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solum</title>

    <link rel="stylesheet" href="sweetalert2.min.css">

 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
    crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- css -->
    <link rel="stylesheet" href="css/felly.css">
    <link rel="stylesheet" href="css/loja.css">
    <link rel="stylesheet" href="css/produto.css">
    <link rel="stylesheet" href="css/cadastro.css">
    <link rel="stylesheet" href="css/carrinho.css">
    <link rel="stylesheet" href="css/pagProduto.css">
     <link rel="stylesheet" href="css/sobre.css">
     <link rel="stylesheet" href="css/pag-vender.css">
    <link rel="stylesheet" href="css/cadastrar-pagamento.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- noto sans  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<!-- montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<!-- league spartan -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">

<!-- zain  -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Zain:ital,wght@0,200;0,300;0,400;0,700;0,800;0,900;1,300;1,400&display=swap" rel="stylesheet">

<!-- aref -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa+Ink:wght@400;700&family=Zain:ital,wght@0,200;0,300;0,400;0,700;0,800;0,900;1,300;1,400&display=swap" rel="stylesheet">


<!-- host grotesk -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

<!-- work sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<!-- mozilla -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mozilla+Headline:wght@200..700&display=swap" rel="stylesheet">

<!-- rubik -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

</head>
<body>
  

    <script>
        // Quick badge initializer: set badges from localStorage early so they are visible
            (function(){
                function updateBadgesOnce() {
                    try {
                        var cart = JSON.parse(localStorage.getItem('carrinho')) || [];
                        var favs = JSON.parse(localStorage.getItem('favoritos')) || [];
                        var cEl = document.getElementById('contadorCarrinho');
                        var fEl = document.getElementById('contadorFavoritos');
                        if (cEl) cEl.textContent = cart.length;
                        if (fEl) fEl.textContent = favs.length;
                    } catch (e) {
                        console && console.error && console.error('badge init error', e);
                    }
                }

                function scheduleUpdate() {
                    // small delay to allow navbars to be inserted into the DOM
                    setTimeout(function(){
                        // prefer calling the global refresh function if present
                        if (window.refreshBadges && typeof window.refreshBadges === 'function') {
                            try { window.refreshBadges(); return; } catch(e) {}
                        }
                        updateBadgesOnce();
                    }, 50);
                }

                // initial quick attempt
                scheduleUpdate();

                // ensure badges refresh on common navigation events
                document.addEventListener('DOMContentLoaded', scheduleUpdate);
                window.addEventListener('pageshow', scheduleUpdate);
                document.addEventListener('visibilitychange', function(){ if (!document.hidden) scheduleUpdate(); });

                // ensure a global refreshBadges exists as fallback
                if (!window.refreshBadges) {
                    window.refreshBadges = function(){
                        try { updateBadgesOnce(); } catch (e) { console && console.error && console.error('refreshBadges fallback error', e); }
                    };
                }
            })();
    </script>

    <!-- Mobile Navigation Script -->
    <script src="js/mobile-nav.js"></script>

    <!-- Account Dropdown Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const accountTrigger = document.querySelector('.account-menu-trigger');
            const accountDropdown = document.querySelector('.account-dropdown');

            if (accountTrigger && accountDropdown) {
                // Toggle dropdown ao clicar
                accountTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    accountDropdown.classList.toggle('active');
                });

                // Fechar dropdown ao clicar fora
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.account-menu-trigger') && !e.target.closest('.account-dropdown')) {
                        accountDropdown.classList.remove('active');
                    }
                });

                // Fechar dropdown ao clicar em um item
                const dropdownItems = accountDropdown.querySelectorAll('.account-dropdown-item');
                dropdownItems.forEach(item => {
                    item.addEventListener('click', function() {
                        accountDropdown.classList.remove('active');
                    });
                });
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginTrigger = document.querySelector('.login-menu-trigger');
            const loginModal = document.getElementById('loginModal');
            const loginModalBackdrop = document.getElementById('loginModalBackdrop');
            const loginModalClose = document.querySelector('.login-modal-close');
            const passwordToggle = document.querySelector('.login-password-toggle');
            const passwordInput = document.getElementById('senha');
            const registerModal = document.getElementById('registerModal');
            const registerModalBackdrop = document.getElementById('registerModalBackdrop');
            const registerModalClose = document.querySelector('.register-modal-close');
            const registerPasswordToggle = document.querySelector('.register-password-toggle');
            const registerPasswordInput = document.getElementById('reg-senha');
            const registerLoginLink = document.querySelector('.register-login-link');
            const loginRegisterLink = document.querySelector('.login-register-link');

            function openLoginModal() {
                loginModal.classList.add('active');
                loginModalBackdrop.classList.add('active');
                registerModal.classList.remove('active');
                registerModalBackdrop.classList.remove('active');
                document.body.style.overflow = 'hidden';
            }

            function openRegisterModal() {
                registerModal.classList.add('active');
                registerModalBackdrop.classList.add('active');
                loginModal.classList.remove('active');
                loginModalBackdrop.classList.remove('active');
                document.body.style.overflow = 'hidden';
            }

            function closeAllModals() {
                loginModal.classList.remove('active');
                loginModalBackdrop.classList.remove('active');
                registerModal.classList.remove('active');
                registerModalBackdrop.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            // Abrir login modal ao clicar no ícone
            if (loginTrigger) {
                loginTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    openLoginModal();
                });
            }

            // Fechar login modal ao clicar no X
            if (loginModalClose) {
                loginModalClose.addEventListener('click', closeAllModals);
            }

            // Fechar ao clicar no backdrop de login
            if (loginModalBackdrop) {
                loginModalBackdrop.addEventListener('click', function(e) {
                    if (e.target === loginModalBackdrop) {
                        closeAllModals();
                    }
                });
            }

            // Switch para registro ao clicar em "Cadastre-se aqui"
            if (loginRegisterLink) {
                loginRegisterLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    openRegisterModal();
                });
            }

            // Fechar registro modal ao clicar no X
            if (registerModalClose) {
                registerModalClose.addEventListener('click', closeAllModals);
            }

            // Fechar ao clicar no backdrop de registro
            if (registerModalBackdrop) {
                registerModalBackdrop.addEventListener('click', function(e) {
                    if (e.target === registerModalBackdrop) {
                        closeAllModals();
                    }
                });
            }

            // Switch para login ao clicar em "Entrar aqui"
            if (registerLoginLink) {
                registerLoginLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    openLoginModal();
                });
            }

            // Toggle visibilidade da senha de login
            if (passwordToggle && passwordInput) {
                passwordToggle.addEventListener('click', function() {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    const icon = passwordToggle.querySelector('i');
                    icon.classList.toggle('bi-eye-fill');
                    icon.classList.toggle('bi-eye-slash-fill');
                });
            }

            // Toggle visibilidade da senha de registro
            if (registerPasswordToggle && registerPasswordInput) {
                registerPasswordToggle.addEventListener('click', function() {
                    const isPassword = registerPasswordInput.type === 'password';
                    registerPasswordInput.type = isPassword ? 'text' : 'password';
                    const icon = registerPasswordToggle.querySelector('i');
                    icon.classList.toggle('bi-eye-fill');
                    icon.classList.toggle('bi-eye-slash-fill');
                });
            }

            // Fechar modais ao pressionar ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAllModals();
                }
            });

            // Verificar se há sucesso de cadastro
            if (document.cookie.includes('cadastroSucesso=true')) {
                // Remove a flag de sucesso do cookie
                document.cookie = 'cadastroSucesso=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                
                // Abre o modal de sucesso
                const successModal = document.getElementById('successModal');
                const successModalBackdrop = document.getElementById('successModalBackdrop');
                const successModalBtn = document.getElementById('successModalBtn');
                
                function closeSuccessModal() {
                    if (successModal && successModalBackdrop) {
                        successModal.classList.remove('active');
                        successModalBackdrop.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                }
                
                if (successModal && successModalBackdrop) {
                    setTimeout(function() {
                        successModal.classList.add('active');
                        successModalBackdrop.classList.add('active');
                        document.body.style.overflow = 'hidden';
                        
                        // Botão "Quero vender" redireciona para vender.php
                        if (successModalBtn) {
                            successModalBtn.addEventListener('click', function() {
                                window.location.href = 'pag-vender.php';
                            });
                        }
                        
                        // Fechar ao clicar no backdrop
                        successModalBackdrop.addEventListener('click', closeSuccessModal);
                        
                        // Fechar ao pressionar ESC
                        const handleEsc = function(e) {
                            if (e.key === 'Escape') {
                                closeSuccessModal();
                                document.removeEventListener('keydown', handleEsc);
                            }
                        };
                        document.addEventListener('keydown', handleEsc);
                    }, 300);
                }
            }
        });
    </script>
</head>
<body>