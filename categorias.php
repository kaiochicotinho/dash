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
              <h2> gestão de categorias</h2>
              <p>visualize e gerencie as categorias do blog.</p>
         </div>   

         <a href="cad-categoria.php" class="btn-add"><i class="fa-solid fa-plus"></i> Adicionar Categoria</a>
</div>
<div class="table-responsive">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>STATUS</th>
                <th></th>
                <th>AÇÕES</th>
                <th></th>
            </tr>
             <tfoot>
            <tr>
        </thead>
        <tbody>
            
            <tr>
                <td>01</td>
                <td>Tecnlogia</td>
                <td><span class= "Ativo" > Ativo </span></td>
                <td></td>
                <td>
                    <button class="btn-editar"></i>
                        <i class="fa-solid fa-pen"></i>
                    </button>
                     <button class="btn-editar">
                     <i class="fa-solid fa-trash"></i>
                    </button>
                <td></td>
                </td>
            </tr>

            <tr>
                <td>02</td>
                <td>Programação</td>
                <td><span class= "Ativo" > Ativo </span></td>
                <td></td>
                <td>
                    <button class="btn-editar">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                     <button class="btn-editar">
                     <i class="fa-solid fa-trash"></i>
                    </button>
                <td></td>
                </td>
            </tr>

            <tr>
                <td>03</td>
                <td>Automação</td>
                <td><span class= "Ativo" > Ativo </span></td>
                <td></td>
                <td>
                    <button class="btn-editar">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                     <button class="btn-editar">
                     <i class="fa-solid fa-trash"></i>
                    </button>
                <td></td>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
           <td colspan="6" align="right">Informção da quantidade de categorias...</td>
            </tr>
        </tfoot>
    </table>
</main>
</div>
<?php include 'footer.php'; ?>
</body>
</html>