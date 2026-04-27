<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Incluir Produto</title>
</head>

<body>
    <nav class="sidebar">
        <h2>Painel Administrativo</h2>
        <a href="index.php" class="menu-btn">🏠 Início</a>
        <a href="incluir.php" class="menu-btn active">➕ Incluir Produto</a>
        <a href="consultar.php" class="menu-btn">🔍 Consultar Produto</a>
        <a href="atualizar.php" class="menu-btn">✏️ Atualizar Produto</a>
        <a href="excluir.php" class="menu-btn">🗑️ Excluir Produto</a>
        <a href="listar.php" class="menu-btn">📋 Visualizar Produtos Cadastrados</a>
    </nav>
    <div class="main-content">
        <form class="form-container" id="form-incluir" action="validar.php" method="get">
            <h1>Incluir Produto</h1>
            <div class="form-grid">
                <div class="input-group">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="number" id="codigo" name="codigo" class="form-control" placeholder="Código do Produto" min="0">
                </div>
                <div class="input-group">
                    <label for="preco" class="form-label">Preço (R$)</label>
                    <input type="text" id="preco" name="preco" class="form-control" placeholder="0.00">
                </div>
                <div class="input-group full-width-field">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome do Produto">
                </div>
                <div class="input-group full-width-field">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" id="marca" name="marca" class="form-control" placeholder="Marca">
                </div>
                <div class="input-group">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select id="tipo" name="tipo" class="form-control">
                        <option value="">Tipo...</option>
                        <option value="CAIXA">Caixa</option>
                        <option value="LITRO">Litro</option>
                        <option value="METRAGEM">Metragem</option>
                        <option value="PACOTE">Pacote</option>
                        <option value="PESO">Peso</option>
                        <option value="UNIDADE">Unidade</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="categoria" class="form-label">Categoria</label>
                    <select id="categoria" name="categoria" class="form-control">
                        <option value="">Categoria...</option>
                        <option value="ACOUQUE">Açougue</option>
                        <option value="BEBIDA">Bebida</option>
                        <option value="CONGELADOS">Congelados</option>
                        <option value="HIGIENE">Higiene</option>
                        <option value="HORTIFRUTI">Hortifrúti</option>
                        <option value="LATICINIOS-FRIOS">Frios</option>
                        <option value="LIMPEZA">Limpeza</option>
                        <option value="MERCEARIA">Mercearia</option>
                        <option value="PADARIA-CONFEITARIA">Padaria</option>
                        <option value="PEIXARIA">Peixaria</option>
                        <option value="PET-SHOP">Pet</option>
                    </select>
                </div>
            </div>
            <input type="hidden" name="acao" value="incluir">
            <div class="action-buttons">
                <button type="submit" id="btn-submit-incluir" class="btn-submit">Salvar Produto</button>
            </div>
        </form>
    </div>
</body>

</html>