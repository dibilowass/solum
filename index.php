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

// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

require_once("./utils/header.php");
if (isset($_SESSION['usuID'])) {
    
  require_once( "./utils/navbar_logado.php");
} else {
   
  require_once( "./utils/navbar_nao-logado.php");
}

?>
<?php require_once("handlerSelectProduto.php"); ?>
<?php require_once("handlerSelectProdutos.php"); ?>
<?php

if (!function_exists('formatPrice')) {
  function formatPrice($price)
  {
    return number_format((float)$price, 2, ',', '.');
  }
}
?>

<section class="banner-planeta">
  <div class="overlay"></div>

  <div class="conteudo-banner">
    <h1 id="mensagem">Produtos Sustentáveis para um Futuro Melhor </h1>
    <p>Transforme suas escolhas em impacto positivo. Juntos, cultivamos um planeta mais verde.</p>

    <div class="botoes">
      <a href="explorar-produtos.php"> <button id="explorarBtn" class="btn btn-primary"> Explorar Produtos</button></a>
      <button class="btn btn-secondary">Seja um Vendedor</button>
       <div class="painel-destaques">
        <div class="destaque-item">
          <i class="fa-solid fa-leaf"></i>
          <span>+50 produtos eco</span>
        </div>
        <div class="destaque-item">
          <i class="fa-solid fa-earth-americas"></i>
          <span>Impacto positivo global</span>
        </div>
        <div class="destaque-item">
          <i class="fa-solid fa-recycle"></i>
          <span>Materiais reciclados</span>
        </div>
      </div>
    </div>
  </div>

  <div class="planeta-container">
    <div class="featured-product-container">
      <?php if (!empty($produtos) && is_array($produtos)) : ?>
        <?php foreach ($produtos as $produto): ?>
          <div class="product-card featured-card">
            <div class="product-image">
              <img src="<?= $produto['proFoto']; ?>" alt="<?= htmlspecialchars($produto['proNome']); ?>" loading="lazy">
            </div>
            <div class="product-info">
              <h3 class="product-name"><?= htmlspecialchars($produto['proNome']); ?></h3>
              <div class="product-price"><?= formatPrice($produto['proPreco']); ?></div>
              <div class="product-actions">
                <a href="produto.php?proID=<?= $produto['proID']; ?>" class="btn-primary">Ver produto</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="muted" style="color:var(--medium-gray); padding:12px">Nenhum destaque disponível.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<style>

.banner-planeta {
  position: relative;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 3.5rem 6%;
 
  overflow: hidden;
  /* height: 100%; */
   background: #427A76;
  /* background: linear-gradient(180deg, rgba(66, 122, 118, 1) 41%, rgba(23, 65, 67, 1) 80%); */
  color: #fff;
  padding: 120px 0;
  isolation: isolate;

  mask-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' preserveAspectRatio='none'><path d='M0,85 C25,95 75,75 100,90 L100,0 L0,0 Z' fill='white'/></svg>");
  mask-repeat: no-repeat;
  mask-size: 100% 100%;
  mask-position: bottom;

  -webkit-mask-image: url('data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\" preserveAspectRatio=\"none\"><path d=\"M0,85 C25,95 75,75 100,90 L100,0 L0,0 Z\" fill=\"white\"/></svg>');
  -webkit-mask-repeat: no-repeat;
  -webkit-mask-size: 100% 100%;
  -webkit-mask-position: bottom;

  font-family: 'Zain';
    font-style: normal;
    font-weight: 400;
    min-height: 65vh;
    box-shadow: var(--shadow-medium);
    /* font-size: 2.8rem; */
}

@keyframes bgMove {
  0% { background-position: 0% 50%; }
  100% { background-position: 100% 50%; }
}

.overlay {
  position: absolute;
  inset: 0;
  background:linear-gradient(180deg, rgba(66, 122, 118, 1) 41%, rgba(23, 65, 67, 1) 80%); 
  z-index: 1;
}

.conteudo-banner {
  position: relative;
  z-index: 3;
  max-width: 50%;
  animation: fadeIn 1.2s ease;
  padding-left: 15%;
 
  
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.conteudo-banner h1 {
  font-size:  3.2rem;
  font-weight: 700;
  color: #fffcfaff;
  /* text-shadow: 1px 1px 2px rgba(0,0,0,0.1); */
      text-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

.conteudo-banner p {
  font-size: 1.25rem;
  margin-top: 1rem;
  line-height: 1.6;
  color: #fffcfaff;
}


.botoes {
  margin-top: 2rem;
}



.planeta-container {
  width: 38%;
  position: relative;
  z-index: 2;
  animation: float 6s ease-in-out infinite;
  display: flex;
  justify-content: center;
  align-items: center;
  padding-right: 15%;
}

.featured-product-container {
  width: 100%;
  max-width: 320px;
  position: relative;
  display: flex;
  justify-content: center;
  height: 400px;
}

.featured-card {
  opacity: 0;
  position: absolute;
  transition: opacity 0.6s ease-in-out;
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.featured-card.active {
  opacity: 1;
  pointer-events: auto;
  animation: slideInCard 0.6s ease-in-out;
}

@keyframes slideInCard {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.planeta {
  width: 70%;
  border-radius: 50%;
  animation: girar 30s linear infinite;
  box-shadow: 0 0 60px rgba(150, 90, 0, 0.4);
}

@keyframes girar {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-15px); }
}



@media (max-width: 1024px) {
  .banner-planeta {
    padding: 4rem 6%;
  }

  .conteudo-banner {
    max-width: 55%;
  }

  .planeta-container {
    width: 40%;
  }
}

@media (max-width: 768px) {
  .banner-planeta {
    flex-direction: column-reverse;
    align-items: center;
    padding: 3rem 5%;
    text-align: center;

     flex-direction: column-reverse;
    align-items: center;
    padding: 3rem 5%;
    text-align: center;

  mask-image: none;
  mask-repeat: no-repeat;
  mask-size: 100% 100%;
  mask-position: bottom;

  -webkit-mask-image:none;
  -webkit-mask-repeat: no-repeat;
  -webkit-mask-size: 100% 100%;
  -webkit-mask-position: bottom;
  }

  .conteudo-banner {
    max-width: 100%;
    z-index: 3;
    margin-top: 1rem;
      padding-left: 0%;
  }

  .painel-destaques {
    display: none;
  }

  .conteudo-banner h1 {
    font-size: 2.4rem;
  }

  .conteudo-banner p {
    font-size: 1.4rem;
  }

  .botoes {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    align-items: center;
  }

  .botoes button {
    width: 100%;
    max-width: 320px;
  }

  .planeta-container {
    width: 60%;
    margin-bottom: 1.5rem;
     padding-right: 0%;
  }

  .planeta {
    width: 80%;
    box-shadow: 0 0 40px rgba(150, 90, 0, 0.25);
  }
}

@media (max-width: 480px) {
  .banner-planeta {
    padding: 2rem 4%;
  }

  .conteudo-banner h1 {
    font-size: 1.8rem;
  }

  .conteudo-banner p {
    font-size: 1.1rem;
  }

  .planeta-container {
    width: 70%;
  }

  .planeta {
    width: 100%;
    box-shadow: 0 0 20px rgba(150, 90, 0, 0.18);
  }
}

</style>

<br>

    <!--  -->
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const cards = document.querySelectorAll('.featured-card');
      let currentIndex = 0;

      if (cards.length === 0) return;

      // Mostra o primeiro card
      cards[currentIndex].classList.add('active');

      // Alterna entre cards a cada 5 segundos
      setInterval(() => {
        cards[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % cards.length;
        cards[currentIndex].classList.add('active');
      }, 5000);
    });
  </script>
</section>
<div class="cardIndexContainer">
    <div class="cardIndex">
      <i class="bi bi-hand-thumbs-up cardIndexIcon"></i>
      <div class="cardIndexContent">
        <h3 class="cardIndexTitle">Nossa Missão</h3>
        <p class="cardIndexDescription">Promovemos um consumo mais consciente e acessível. 
          Nosso objetivo é conectar pessoas a produtos sustentáveis que respeitam o meio ambiente e valorizam pequenos produtores.</p>
      </div>
    </div>

    <div class="cardIndex">
<i class="bi bi-recycle cardIndexIcon"></i>
      <div class="cardIndexContent">
        <h3 class="cardIndexTitle">Produtos Sustentáveis e Éticos</h3>
        <p class="cardIndexDescription">Oferecemos uma seleção de itens ecológicos, 
          reutilizáveis e veganos - de cuidados pessoais a utensílios para o dia a dia. </p>
      </div>
    </div>

    <div class="cardIndex">
      <i class="bi bi-star cardIndexIcon"></i>
      <div class="cardIndexContent">
        <h3 class="cardIndexTitle">Juntos pelo Futuro</h3>
        <p class="cardIndexDescription">Ao escolher nossos produtos, você apoia práticas responsáveis, 
          reduz seu impacto ambiental e contribui para um futuro mais limpo e justo para todos.</p>
      </div>
    </div>
  </div>

  <br>
<br>
<br>
<br>

<section class="secao-destaque">
  

 <h2 class="titulo">Produtos em destaque</h2>
    <p class="titulo-descricao">
      Conheça os produtos que estão conquistando nossos clientes - qualidade, sustentabilidade e design em um só lugar.
    </p>
  <div class="conteudo-destaque">

    <div class="carrossel-container">

      <button class="carrossel-btn prev"><i class="fa-solid fa-chevron-left"></i></button>

      <div class="carrossel">
        <?php if (!empty($produtos) && is_array($produtos)) : ?>
          <?php foreach ($produtos as $produto): ?>
            <div class="product-card" data-product-id="<?= $produto['proID']; ?>" data-category="<?= $produto['proCatID']; ?>">
              <div class="product-image">
                <img src="<?= $produto['proFoto']; ?>" alt="<?= htmlspecialchars($produto['proNome']); ?>" loading="lazy">
              </div>
              <div class="product-info">
                <h3 class="product-name"><?= htmlspecialchars($produto['proNome']); ?></h3>
                <div class="product-price"><?= formatPrice($produto['proPreco']); ?></div>
                <div class="product-actions">
                  <a href="produto.php?proID=<?= $produto['proID']; ?>" class="btn-primary">Ver produto</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="muted" style="color:var(--medium-gray); padding:12px">Nenhum destaque disponível.</p>
        <?php endif; ?>
      </div>

      <button class="carrossel-btn next"><i class="fa-solid fa-chevron-right"></i></button>

    </div>
  </div>
</section>
  <div class="onda-verde">
    <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path d="M0,40 C150,80 350,0 600,30 C850,60 1050,20 1200,40 L1200,120 L0,120 Z" fill="#427A76"></path>
    </svg>
  </div>
<?php require_once("./utils/footer.php") ?>


<script>
  document.addEventListener("DOMContentLoaded", () => {
    const carrossel = document.querySelector(".carrossel");
    const next = document.querySelector(".carrossel-btn.next");
    const prev = document.querySelector(".carrossel-btn.prev");

    const cardWidth = carrossel.querySelector(".product-card").offsetWidth + 30; // largura + gap
    const visibleCards = Math.floor(carrossel.clientWidth / cardWidth);
    const scrollStep = cardWidth * visibleCards;

    next.addEventListener("click", () => {
      const maxScroll = carrossel.scrollWidth - carrossel.clientWidth;
      let newScroll = carrossel.scrollLeft + scrollStep;
      if (newScroll > maxScroll) newScroll = 0;
      carrossel.scrollTo({
        left: newScroll,
        behavior: "smooth"
      });
    });

    prev.addEventListener("click", () => {
      let newScroll = carrossel.scrollLeft - scrollStep;
      if (newScroll < 0) newScroll = carrossel.scrollWidth - carrossel.clientWidth;
      carrossel.scrollTo({
        left: newScroll,
        behavior: "smooth"
      });
    });

    setInterval(() => {
      next.click(); // simula clique no botão "next"
    }, 4000);
  });
</script>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const cadastroStatus = urlParams.get("cadastro");

    if (cadastroStatus === "sucesso") {
      new bootstrap.Modal(document.getElementById('modalSucesso')).show();
    } else if (cadastroStatus === "duplicado") {
      new bootstrap.Modal(document.getElementById('modalDuplicado')).show();
    } else if (cadastroStatus === "erro") {
      new bootstrap.Modal(document.getElementById('modalErro')).show();
    }
  });
</script>

</style>
```