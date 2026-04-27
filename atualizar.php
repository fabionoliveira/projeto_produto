<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Atualizar Produto</title>
</head>

<body>
    <nav class="sidebar">
        <h2>Painel Administrativo</h2>
        <a href="index.php" class="menu-btn">🏠 Início</a>
        <a href="incluir.php" class="menu-btn">➕ Incluir Produto</a>
        <a href="consultar.php" class="menu-btn">🔍 Consultar Produto</a>
        <a href="atualizar.php" class="menu-btn active">✏️ Atualizar Produto</a>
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
        // Limpeza extra para garantir a comparação nos SELECTS
        $tipo_comp = strtoupper(trim($tipo));
        $cat_comp = strtoupper(trim($categoria));
        ?>
        <form class="form-container" action="validar.php" method="get">
            <h1>Atualizar Produto</h1>
            <?php if ($erro): ?>
                <div class="alert alert-error"><?php echo $erro; ?></div>
            <?php elseif ($encontrado): ?>
                <div class="alert alert-success">Produto encontrado! Edite os dados abaixo e clique em Atualizar.</div>
            <?php endif; ?>
            <div class="form-grid">
                <div class="input-group">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="number" id="codigo" name="codigo" class="form-control" placeholder="Código" value="<?php echo $codigo; ?>" required min="0">
                </div>
                <div class="input-group">
                    <label for="preco" class="form-label">Preço (R$)</label>
                    <input type="number" step="0.01" id="preco" name="preco" class="form-control" placeholder="0.00" value="<?php echo $preco; ?>" <?php echo $encontrado ? 'required' : ''; ?>>
                </div>
                <div class="input-group full-width-field">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome do Produto" value="<?php echo $nome; ?>" <?php echo $encontrado ? 'required' : ''; ?>>
                </div>
                <div class="input-group full-width-field">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" id="marca" name="marca" class="form-control" placeholder="Marca" value="<?php echo $marca; ?>" <?php echo $encontrado ? 'required' : ''; ?>>
                </div>
                <div class="input-group">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select id="tipo" name="tipo" class="form-control"<?php echo $encontrado ? 'required' : ''; ?>>
                        <option value="">Tipo...</option>
                        <option value="UNIDADE" <?php echo ($tipo_comp == 'UNIDADE') ? 'selected' : ''; ?>>Unidade</option>
                        <option value="PACOTE" <?php echo ($tipo_comp == 'PACOTE') ? 'selected' : ''; ?>>Pacote</option>
                        <option value="CAIXA" <?php echo ($tipo_comp == 'CAIXA') ? 'selected' : ''; ?>>Caixa</option>
                        <option value="PESO" <?php echo ($tipo_comp == 'PESO') ? 'selected' : ''; ?>>Peso</option>
                        <option value="LITRO" <?php echo ($tipo_comp == 'LITRO') ? 'selected' : ''; ?>>Litro</option>
                        <option value="METRAGEM" <?php echo ($tipo_comp == 'METRAGEM') ? 'selected' : ''; ?>>Metragem</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="categoria" class="form-label">Categoria</label>
                    <select id="categoria" name="categoria" class="form-control"<?php echo $encontrado ? 'required' : ''; ?>>
                        <option value="">Categoria...</option>
                        <option value="LIMPEZA" <?php echo ($cat_comp == 'LIMPEZA') ? 'selected' : ''; ?>>Limpeza</option>
                        <option value="BEBIDA" <?php echo ($cat_comp == 'BEBIDA') ? 'selected' : ''; ?>>Bebida</option>
                        <option value="MERCEARIA" <?php echo ($cat_comp == 'MERCEARIA') ? 'selected' : ''; ?>>Mercearia</option>
                        <option value="HIGIENE" <?php echo ($cat_comp == 'HIGIENE') ? 'selected' : ''; ?>>Higiene</option>
                        <option value="HORTIFRUTI" <?php echo ($cat_comp == 'HORTIFRUTI') ? 'selected' : ''; ?>>Hortifrúti</option>
                        <option value="LATICINIOS-FRIOS" <?php echo ($cat_comp == 'LATICINIOS-FRIOS') ? 'selected' : ''; ?>>Frios</option>
                        <option value="PADARIA-CONFEITARIA" <?php echo ($cat_comp == 'PADARIA-CONFEITARIA') ? 'selected' : ''; ?>>Padaria</option>
                        <option value="CONGELADOS" <?php echo ($cat_comp == 'CONGELADOS') ? 'selected' : ''; ?>>Congelados</option>
                        <option value="PET-SHOP" <?php echo ($cat_comp == 'PET-SHOP') ? 'selected' : ''; ?>>Pet Shop</option>
                        <option value="ACOUQUE" <?php echo ($cat_comp == 'ACOUQUE') ? 'selected' : ''; ?>>Açougue</option>
                        <option value="PEIXARIA" <?php echo ($cat_comp == 'PEIXARIA') ? 'selected' : ''; ?>>Peixaria</option>
                    </select>
                </div>
            </div>
            <div class="action-buttons">
                <button type="submit" name="acao" value="buscar_atualizar" class="btn-buscar" formnovalidate>Buscar Produto</button>
                <button type="submit" name="acao" value="atualizar" class="btn-atualizar" <?php echo $encontrado ? '' : 'disabled'; ?>>Atualizar</button>
            </div>
        </form>
    </div>
</body>

</html>