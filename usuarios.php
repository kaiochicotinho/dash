<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Usuários</title>

    <link rel="stylesheet" href="dash.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
       <div class= "dashboard-container">
        <?php include 'menu.php'; ?>
<main>
    <table class="tabela-usuarios">
    <div class="header-content">
         <div class="header-title">
              <h2> gestão de usuarios</h2>
              <p>visualize e gerencie as permissoes de usuario do sistema.</p>
         </div>   

         <a href="cad-usuarios.php" class="btn-add"><i class="fa-solid fa-plus"></i> Adicionar Usuário</a>
</div>
<div class="table-responsive">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>E-MAIL</th>
                <th>ACESSO</th>
                <th>STATUS</th>
                <th>AÇÕES</th>
            </tr>
             <tfoot>
            <tr>
        </thead>
        <tbody>
            <tr>
                <td>01</td>
                <td>Kaio Henrique</td>
                <td>kaio@unifev.edu.br</td>
                <td>Administrador</td>
                <td><span class= "Ativo" > Ativo </span></td>
                 <td>
                    <button class="btn-editar">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn-editar">
                     <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>

            <tr>
                <td>02</td>
                <td>Ana Souza</td>
                <td>ana.souza@email.com</td>
                <td>Editor</td>
                <td><span class= "Ativo" > Ativo </span></td>
                <td>
                    <button class="btn-editar">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn-editar">
                     <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>

            <tr>
                <td>03</td>
                <td>Carlos Lima</td>
                <td>carlos.lima@servidor.com</td>
                <td>Usuário</td>
                <td><span class= "Inativo" >  Inativo </span></td>
                 <td>
                    <button class="btn-editar">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="btn-editar">
                     <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
           <td colspan="6" align="right">Informção da quantidade de usuarios...</td>
            </tr>
        </tfoot>
    </table>
</main>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
