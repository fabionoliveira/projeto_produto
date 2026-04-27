<?php
// Conecta ao banco de dados
require_once 'conexao.php';

// Captura os filtros da barra lateral, se existirem
$search_nome = isset($_GET['search_nome']) ? htmlspecialchars($_GET['search_nome'], ENT_QUOTES, 'UTF-8') : '';
$search_marca = isset($_GET['search_marca']) ? htmlspecialchars($_GET['search_marca'], ENT_QUOTES, 'UTF-8') : '';
$search_tipo = isset($_GET['search_tipo']) ? htmlspecialchars($_GET['search_tipo'], ENT_QUOTES, 'UTF-8') : '';
$search_categoria = isset($_GET['search_categoria']) ? htmlspecialchars($_GET['search_categoria'], ENT_QUOTES, 'UTF-8') : '';

// Inicia a query SQL. O "WHERE 1=1" é um truque para facilitar a adição de vários "AND" dinâmicos
$sql = "SELECT * FROM produtos WHERE 1=1"; 
$params = [];
$types = "";

// Se o usuário preencheu o nome, adiciona o filtro "LIKE" (busca parcial)
if (!empty($search_nome)) {
    $sql .= " AND nome LIKE ?";
    $params[] = '%' . $search_nome . '%';
    $types .= "s";
}
// Filtro para Marca exata
if (!empty($search_marca)) {
    $sql .= " AND marca LIKE ?";
    $params[] = '%' . $search_marca . '%';
    $types .= "s";
}
// Filtro exato para Tipo
if (!empty($search_tipo)) {
    $sql .= " AND tipo = ?";
    $params[] = $search_tipo;
    $types .= "s";
}
// Filtro exato para Categoria
if (!empty($search_categoria)) {
    $sql .= " AND categoria = ?";
    $params[] = $search_categoria;
    $types .= "s";
}
// Ordena pelos mais recentes
$sql .= " ORDER BY criado_em DESC";

// Executa a query de forma segura
$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = false; // Indicate no results due to error
    echo "<div class='alert alert-error'>Erro na preparação da consulta: " . $conn->error . "</div>";
}
// Listas para preencher os seletores da busca lateral
$tipos_produto = ['CAIXA', 'LITRO', 'METRAGEM', 'PACOTE', 'PESO', 'UNIDADE'];
$categorias_produto = ['ACOUQUE', 'BEBIDA', 'CONGELADOS', 'HIGIENE', 'HORTIFRUTI', 'LATICINIOS-FRIOS', 'LIMPEZA', 'MERCEARIA', 'PADARIA-CONFEITARIA', 'PEIXARIA', 'PET-SHOP'];
$marcas_produto = ['AMBEV', 'CAMIL', 'DANONE', 'ITAMBÉ', 'NESTLÉ', 'P&G', 'PERDIGÃO', 'QUALITÁ', 'SADIA', 'SEARA', 'TIO JOÃO', 'UNILEVER', 'YPÊ'];

// Lógica para saber qual aba da sidebar deixar aberta (Menu ou Filtros)
$aba_ativa = isset($_GET['tab']) ? $_GET['tab'] : ((!empty($search_nome) || !empty($search_marca) || !empty($search_tipo) || !empty($search_categoria)) ? 'filtros' : 'menu');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos Cadastrados</title>
    <link rel="stylesheet" href="css/style.css"> 
    
</head>
<body>
    <nav class="sidebar">
        <h2>Painel Administrativo</h2>

        <!-- Triggers invisíveis para a alternância -->
        <input type="radio" id="tab-menu-trigger" name="sidebar-toggle" hidden <?php echo ($aba_ativa === 'menu') ? 'checked' : ''; ?>>
        <input type="radio" id="tab-filtros-trigger" name="sidebar-toggle" hidden <?php echo ($aba_ativa === 'filtros') ? 'checked' : ''; ?>>

        <!-- Labels que funcionam como botões -->
        <div class="sidebar-tabs">
            <label for="tab-menu-trigger" class="tab-label">Menu</label>
            <label for="tab-filtros-trigger" class="tab-label">Filtros</label>
        </div>

        <!-- Painel de Navegação Principal -->
        <div id="panel-menu">
            <a href="index.php" class="menu-btn">🏠 Início</a>
            <a href="incluir.php" class="menu-btn">➕ Incluir Produto</a>
            <a href="consultar.php" class="menu-btn">🔍 Consultar Produto</a>
            <a href="atualizar.php" class="menu-btn">✏️ Atualizar Produto</a>
            <a href="excluir.php" class="menu-btn">🗑️ Excluir Produto</a>
            <a href="listar.php" class="menu-btn active">📋 Listar Produtos</a>
        </div>

        <!-- Painel de Filtros de Pesquisa -->
        <div id="panel-filtros">
            <form class="search-form" method="get" action="listar.php">
                <h3 style="font-size: 0.9rem; margin-bottom: 1rem; color: var(--primary-color);">Filtrar Busca</h3>
                <div class="form-grid" style="grid-template-columns: 1fr;">
                    <div class="input-group">
                        <label class="form-label">Nome</label>
                        <input type="text" name="search_nome" class="form-control" placeholder="Nome..." value="<?php echo $search_nome; ?>">
                    </div>
                    <div class="input-group">
                        <label class="form-label">Marca</label>
                        <select name="search_marca" class="form-control">
                            <option value="">Todas</option>
                            <?php foreach ($marcas_produto as $marca_opt): ?>
                                <option value="<?php echo $marca_opt; ?>" <?php echo ($search_marca == $marca_opt) ? 'selected' : ''; ?>><?php echo $marca_opt; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label class="form-label">Tipo</label>
                        <select name="search_tipo" class="form-control">
                            <option value="">Todos</option>
                            <?php foreach ($tipos_produto as $tipo_opt): ?>
                                <option value="<?php echo $tipo_opt; ?>" <?php echo ($search_tipo == $tipo_opt) ? 'selected' : ''; ?>><?php echo $tipo_opt; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label class="form-label">Categoria</label>
                        <select name="search_categoria" class="form-control">
                            <option value="">Todas</option>
                            <?php foreach ($categorias_produto as $cat_opt): ?>
                                <option value="<?php echo $cat_opt; ?>" <?php echo ($search_categoria == $cat_opt) ? 'selected' : ''; ?>><?php echo $cat_opt; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="action-buttons" style="flex-direction: column; gap: 10px; margin-bottom: 30px;">
                    <button type="submit" class="btn-buscar" style="width: 100%;">Filtrar Agora</button>
                    <a href="listar.php?tab=filtros" class="btn-nav" style="width: 100%; font-size: 0.8rem;">Limpar Filtros</a>
                </div>
            </form>
        </div>
    </nav>

    <div class="main-content">
        <h2>Lista de Produtos</h2>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>Marca</th>
                        <th>Tipo</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td><?php echo $row['codigo']; ?></td>
                                <td><?php echo $row['nome']; ?></td>
                                <td><?php echo $row['marca']; ?></td>
                                <td><?php echo $row['tipo']; ?></td>
                                <td>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                                <td><?php echo $row['categoria']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['criado_em'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Nenhum produto encontrado com os filtros aplicados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
