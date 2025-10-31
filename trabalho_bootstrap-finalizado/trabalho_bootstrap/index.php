<?php 
include "header.php";
include "dados.php";
?>

<main> 

  <!-- Banner / Carrossel -->
  <div> 
    <div id="carouselExample" class="carousel slide carousel-size">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="imagens/banner-fullmetal.jpg" class="d-block w-100" alt="...">
        </div>

        <div class="carousel-item">
          <img src="imagens/banner-dosto.webp" class="d-block w-100" alt="...">
        </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>

      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>

  <!-- Primeira seção de livros -->
  <div class="container md-5">
    <h1 class="text-start my-4">Livros</h1>  
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-4 justify-content-center">
      <?php foreach ($livros as $itens) { ?>
        <div class="col-md mb-4">
         <a href="livro.php?tipo=livro&id=<?=$itens['id']?>">
            <img src="<?= $itens['imagem'] ?>" 
                 class="img-thumbnail zoom-hover" 
                  alt="<?= $itens['livro']?>">
          </a>
        </div>
      <?php } ?>
    </div>
  </div>

  <hr>

  <!-- Segunda seção de livros -->
  <div class="container">
    <h1 class="text-start my-4">Mangás</h1>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-4">
      <?php foreach ($mangas as $itens) { ?>
        <div class="col-md mb-4">
         <a href="livro.php?tipo=manga&id=<?=$itens['id']?>">
            <img src="<?= $itens['imagem'] ?>" 
                 class="img-thumbnail zoom-hover" 
                 alt="<?= $itens['livro']?>">
          </a>
        </div>
      <?php } ?>
    </div>
  </div>

</main>

<?php 
include "footer.php";
?>
