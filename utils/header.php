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




