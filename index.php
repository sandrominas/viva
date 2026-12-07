<?php
  session_start();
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

    <div class="container"
        style="background-color: rgb(16, 79, 162); text-align:center;
    width:50rem;margin-top:100px;padding:50px;border-radius:15px;">
        <img src="assets/img/logomarcavivatransp.png" alt="">
        <h1 style="color:yellow">Experiência viva</h1>

       <?php 
           if (isset($_SESSION['nao_autenticado'])) {
       ?>
       <div class="alert">
        <p>ERRO: Usuário ou senha inválidos</p>
       </div>
       <?php 
           };
           unset($_SESSION['nao_autenticado']);
       ?>

        <form action="login.php" method="post">
            <label class="form-label mb-2" style="color:white">Seu email</label>
            <input type="email" class="form-control" name="email" id="email">

            <label class="form-label mb-2" style="color:white">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha">

            <br>
            <button type="submit" name="submit" class="btn-subtle theme-primary">Conectar</button>
        </form>
    </div>
</body>

</html>