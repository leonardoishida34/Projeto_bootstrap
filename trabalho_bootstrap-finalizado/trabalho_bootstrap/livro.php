<?php 
include "header.php";
include "dados.php";


$tipo = $_GET['tipo'] ?? 'livro'; // default livro

if($tipo === 'manga') {
    $colecao = $mangas;
} else {
    $colecao = $livros;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if(!isset($colecao[$id])){
    echo "Item não encontrado!";
    exit;
}

$item = $colecao[$id];

?>

 
<main>
    <div class="container text-center">
  <div class="row align-items-start row-cols-1 row-cols-lg-2 g-4 justify-content-center">
    <div class="col my-5">
   <img class="img-livro" src="<?= $item['imagem'] ?>" alt="imagem">
    </div>
    <div class="col my-5 text-start">
     <h1 class="text-center"><?= $item['livro'] ?></h1>
    <p><?= $item['descricao'] ?></p>
    <p class="fw-bold"><?= $item['autor'] ?></p>
    <a href="" class="btn btn-success">Download Arquivo</a>
    </div>
  </div>
</main>



<?php 
include "footer.php";
?>