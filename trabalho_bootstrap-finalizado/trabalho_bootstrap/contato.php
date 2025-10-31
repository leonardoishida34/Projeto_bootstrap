<?php 
include "header.php";
?>

<div class="banner-topo">
  <img src="imagens/banner-contato.jpg" class="img-fluid w-100" id="img-ct" alt="Banner de Anime">
</div>

  <div class="container py-5">
    <h2 class="text-center text-danger mb-4">Fale Conosco</h2>

    <form class="mx-auto" style="max-width: 500px;">
      <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome" placeholder="Digite seu nome" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" placeholder="Digite seu e-mail" required>
      </div>

      <div class="mb-3">
        <label for="mensagem" class="form-label">Mensagem</label>
        <textarea class="form-control" id="mensagem" rows="4" placeholder="Escreva sua mensagem" required></textarea>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-danger btn-lg">Enviar</button>
      </div>
    </form>
  </div>

<?php 
include "footer.php";
?>


<style>
  body {
  margin: 0;
  padding: 0;
}

.banner-topo img {
  height: 350px;     
  object-fit: cover; 
  width: 100%;
  display: block;
}

</style>