<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Consultar Produto</title>
</head>

<body>
    <nav class="sidebar">
        <h2>Painel Administrativo</h2>
        <a href="index.php" class="menu-btn">🏠 Início</a>
        <a href="incluir.php" class="menu-btn">➕ Incluir Produto</a>
        <a href="consultar.php" class="menu-btn active">🔍 Consultar Produto</a>
        <a href="atualizar.php" class="menu-btn">✏️ Atualizar Produto</a>
        <a href="excluir.php" class="menu-btn">🗑️ Excluir Produto</a>
        <a href="listar.php" class="menu-btn">📋 Visualizar Produtos Cadastrados</a>
    </nav>
    <div class="main-content">
        <?php
        // Processar parâmetros GET para preencher o formulário
        $codigo = isset($_GET['codigo']) ? htmlspecialchars($_GET['codigo'], ENT_QUOTES, 'UTF-8') : '';
        $nome = isset($_GET['nome']) ? htmlspecialchars($_GET['nome'], ENT_QUOTES, 'UTF-8') : '';
        $marca = isset($_GET['marca']) ? htmlspecialchars($_GET['marca'], ENT_QUOTES, 'UTF-8') : '';
        $tipo = isset($_GET['tipo']) ? htmlspecialchars($_GET['tipo'], ENT_QUOTES, 'UTF-8') : '';
        $preco = isset($_GET['preco']) ? htmlspecialchars($_GET['preco'], ENT_QUOTES, 'UTF-8') : '';
        $categoria = isset($_GET['categoria']) ? htmlspecialchars($_GET['categoria'], ENT_QUOTES, 'UTF-8') : '';
        $encontrado = isset($_GET['encontrado']) && $_GET['encontrado'] == '1';
        $erro = isset($_GET['erro']) ? htmlspecialchars(urldecode($_GET['erro']), ENT_QUOTES, 'UTF-8') : '';
        ?>
        <form class="form-container" action="validar.php" method="get">
            <h1>Consultar Produto</h1>
            <?php if ($erro): ?>
                <div class="alert alert-error"><?php echo $erro; ?></div>
            <?php elseif ($encontrado): ?>
                <div class="alert alert-success">Produto encontrado! Dados preenchidos abaixo.</div>
            <?php endif; ?>
            <div class="form-grid">
                <div class="input-group">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="number" id="codigo" name="codigo" class="form-control" placeholder="Código" value="<?php echo $codigo; ?>" required min="0">
                </div>
                <div class="input-group">
                    <label for="preco" class="form-label">Preço (R$)</label>
                    <input type="text" id="preco" name="preco" class="form-control" placeholder="R$ 0,00" value="<?php echo $preco ? 'R$ ' . number_format((float)$preco, 2, ',', '.') : ''; ?>" readonly>
                </div>
                <div class="input-group full-width-field">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome do Produto" value="<?php echo $nome; ?>" readonly>
                </div>
                <div class="input-group full-width-field">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" id="marca" name="marca" class="form-control" placeholder="Marca" value="<?php echo $marca; ?>" readonly>
                </div>
                <div class="input-group">
                    <label for="tipo" class="form-label">Tipo</label>
                    <input type="text" id="tipo" name="tipo" class="form-control" placeholder="Tipo" value="<?php echo $tipo; ?>" readonly>
                </div>
                <div class="input-group">
                    <label for="categoria" class="form-label">Categoria</label>
                    <input type="text" id="categoria" name="categoria" class="form-control" placeholder="Categoria" value="<?php echo $categoria; ?>" readonly>
                </div>
            </div>
            <input type="hidden" name="acao" value="consultar">
            <div class="action-buttons">
                <button type="submit" id="btn-submit-consultar" class="btn-submit">Consultar</button>
            </div>
        </form>
    </div>
</body>

</html>