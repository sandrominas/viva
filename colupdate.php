<?php
include('verifica_login.php');
include('connect.php');
$id = $_GET['updateid'];
$sql = 'select * from colaborador where id =' . $id;
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$nome = $row['nome'];
$email = $row['email'];
$master= $row['master'];
echo 'ok';
if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $master = $_POST['master'];

    // Regras de validação
        // Gravando no banco
        $sql = 'update colaborador set nome ="' . $nome . 
               '", email= "' . $email . 
               '", master="' . $master . 
               '" where id =' . $id;
        
        $result = mysqli_query($con, $sql);
        if ($result) {
           header('Location: colselect.php');
        } else {
            die(mysqli_error($con));
        }
}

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
    width:80rem;margin-top:50px;padding:50px;border-radius:15px;">
        <div class="row">
            <div class="col">
                <img src="assets/img/logomarcavivatranspmenor.png" alt="">
            </div>
            <div class="col">
                <h1 style="color:yellow">Colaborador</h1>
            </div>
            <div class="col-6"></div>
        </div>
        <br>
        <form method="post">

            <div class="row">
                <label class="form-label mb-2" style="color:white; text-align: left;">Nome</label>
                <input type="text" class="form-control" name="nome" id="nome" style="width: 35rem;"
                  value="<?php echo $nome; ?>">

                <label class="form-label mb-2" style="color:white; text-align: left;">email</label>
                <input type="email" class="form-control" name="email" id="email" style="width: 35rem;"
                  value="<?php echo $email; ?>">

                <div class="form-field">
                    <label class="form-label" style="color:white;">Master</label>
                    <select class="form-control" name="master" style="width: 10rem;">
                        <option value="S" <?php if($master=='S') echo "selected"; ?>>Sim</option>
                        <option value="N" <?php if($master=='N') echo "selected"; ?>>Não</option>
                    </select>
                </div>
            </div>
            <br>
            <div class="row" style="text-align: left;">
                <div class="col">
                    <button type="submit" name="submit" class="btn-subtle theme-primary"
                        style="width: 10rem;">Cadastrar</button>
                </div>
                <div class="col">
                    <a href="colselect.php">
                        <button type="button" class="btn-subtle theme-primary" style="width: 10rem;">Voltar</button>
                    </a>
                </div>
                <div class="col-6"></div>
            </div>
        </form>
       
    </div>


</body>

</html>