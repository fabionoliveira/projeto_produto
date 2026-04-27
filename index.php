<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Painel de Produtos</title>
</head>
<body> 
    <div class="main-content centered">
        <div class="form-container">
            <h1>📦 Sistema de Cadastro de Produtos</h1>
            <p>Gerencie seus produtos de forma fácil e rápida</p>
        </div>
        <div class="cards-container">
            <div class="card card-incluir">
                <div class="card-icon">➕</div>
                <h3>Incluir Produto</h3>
                <p>Adicione novos produtos ao seu catálogo</p>
                <a href="incluir.php" class="card-btn btn-incluir">Incluir Produto</a>
            </div>
            <div class="card card-consultar">
                <div class="card-icon">🔍</div>
                <h3>Consultar Produto</h3>
                <p>Busque e visualize produtos do sistema</p>
                <a href="consultar.php" class="card-btn btn-consultar">Consultar Produto</a>
            </div>
            <div class="card card-atualizar">
                <div class="card-icon">✏️</div>
                <h3>Atualizar Produto</h3>
                <p>Edite informações dos seus produtos</p>
                <a href="atualizar.php" class="card-btn btn-atualizar">Atualizar Produto</a>
            </div>
            <div class="card card-excluir">
                <div class="card-icon">🗑️</div>
                <h3>Excluir Produto</h3>
                <p>Remova produtos do seu catálogo</p>
                <a href="excluir.php" class="card-btn btn-excluir">Excluir Produto</a>
            </div>
            
        </div>
    </div>
    <script src="js/theme.js"></script>
</body>
</html>