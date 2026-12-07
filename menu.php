<?php
  include('verifica_login.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <title>Experiência Viva</title>
</head>

<body style="background-color: rgb(7, 34, 70);">

    <div>
        <h3 style="color: yellow;">
            <?php
            echo 'Bem-vindo, ' . $_SESSION['nome'];
            ?>
        </h3>
    </div>

    <div class="container"
        style="background-color: rgb(16, 79, 162); text-align:center;
    width:80rem;margin-top:100px;padding:50px;border-radius:15px;">
        <img src="assets/img/logomarcavivatransp.png" alt="">
        <h1 style="color:yellow">Menu Principal</h1>
        <div class="container"
            style="background-color: white;border-radius:15px;">
            <div class="row">
                <div class="col">
                    <a href="colselect.php">
                    <img src="assets/img/colaborador.png" alt="">
                    </a>
                </div>
                <div class="col">
                    <img src="assets/img/local.png" alt="">
                </div>
                <div class="col">
                    <img src="assets/img/atividade.png" alt="">
                </div>
                <div class="col">
                    <img src="assets/img/participante.png" alt="">
                </div>
                <div class="col">
                    <img src="assets/img/inscricao.png" alt="">
                </div>
            </div>
        </div>
        <br>
        <a href="logout.php">
            <button type="button" name="sair" class="btn-subtle theme-primary">Logout</button>
        </a>
    </div>
</body>

</html>