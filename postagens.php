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
              <h2> gestão de postagens</h2>
              <p>visualize e gerencie as postagens do sistema.</p>
         </div>   

         <a href="cad-postagens.php" class="btn-add"><i class="fa-solid fa-plus"></i> Adicionar postagens</a>
</div>
<div class="table-responsive">
        <thead>
            <tr>
                <th>ID</th>
                <th>TITULOS</th>
                <th>CONTEUDO</th>
                <th>CATEGORIA</th>
                <th>STATUS</th>
                <th>AÇÕES</th>
            </tr>
             <tfoot>
            <tr>
        </thead>
        <tbody>
            <tr>
                <td>01</td>
                <td>As linguagens mais usadas</td>
                <td>Esse artigo irá abordar...</td>
                <td>Tecnologia</td>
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
                <td>Automatizando com o N8N</td>
                <td>Esse artigo irá abordar...</td>
                <td>Automação</td>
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

        </tbody>
        <tfoot>
            <tr>
           <td colspan="6" align="right">Informção da quantidade de postagens...</td>
            </tr>
        </tfoot>
    </table>
</main>
</div>

     <?php include 'footer.php'; ?>


</body>
</html>

       