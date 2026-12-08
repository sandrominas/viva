<?php
include('verifica_login.php');
include('connect.php');
$sql = 'select * from colaborador order by nome';
$pesqnome = '';
if (isset($_POST['submit'])) {
    $pesqnome = $_POST['pesqnome'];
    $sql = "select * from colaborador 
            where nome like '%$pesqnome%'
               or email like '%$pesqnome%' order by nome";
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
                <div class="col">
                    <input type="text" class="form-control" name="pesqnome"
                        placeholder="Pesquisa parcial" style="width: 300px;"
                        value="<?php echo $pesqnome; ?>">
                </div>
                <div class="col">
                    <button type="submit" name="submit" class="btn-subtle theme-primary"
                        style="width: 10rem;">Consultar</button>
                </div>
                <div class="col">
                    <a href="colselect.php">
                        <button type="button" class="btn-subtle theme-primary"
                            style="width: 10rem;">Limpar</button>
                    </a>
                </div>
                <div class="col">
                    <a href="colinsert.php">
                        <button type="button" class="btn-subtle theme-primary" style="width: 10rem;">Incluir</button>
                    </a>
                </div>
                <div class="col">
                    <a href="menu.php">
                        <button type="button" name="sair" class="btn-subtle theme-primary"
                            style="width: 10rem;">Sair</button>
                    </a>
                </div>
            </div>
        </form>
    </div>


    <div class="container" style="background-color: rgb(16, 79, 162); text-align:center;
    width:80rem;margin-top:50px;padding:10px;border-radius:15px;">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nome</th>
                    <th scope="col">email</th>
                    <th scope="col">Master</th>
                    <th scope="col">Operação</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($con, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                     <td>" . $row['id'] . "</td>
                     <td>" . $row['nome'] . "</td>
                     <td>" . $row['email'] . "</td>
                     <td>" . $row['master'] . "</td>
                     <td> 
                        <a href='colupdate.php?updateid={$row['id']}'>
                        <button type='button' class='btn btn-dark'>
                            Alterar</button></a>
                        <a href='coldelete.php?deleteid={$row['id']}'>
                        <button type='button' class='btn btn-dark'>
                            Excluir</button></a>                        
                     </td></tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>





</body>

</html>