<?php
require_once 'conexao.php';

/**
 * Script para popular o banco de dados com produtos fictícios de mercado.
 * Respeita as categorias e tipos definidos no projeto.
 */

// Dicionário de produtos por categoria para gerar dados realistas
$catalogo = [
    'MERCEARIA' => ['Arroz', 'Feijão', 'Macarrão', 'Açúcar', 'Sal', 'Óleo de Soja', 'Café Moído', 'Farinha de Trigo', 'Molho de Tomate', 'Biscoito Recheado'],
    'LIMPEZA' => ['Detergente', 'Desinfetante', 'Sabão em Pó', 'Amaciante', 'Água Sanitária', 'Esponja de Aço', 'Limpador Multiuso'],
    'BEBIDA' => ['Refrigerante Cola', 'Suco de Uva', 'Cerveja Pilsen', 'Vinho Tinto', 'Água Mineral', 'Energético', 'Chá Gelado'],
    'HIGIENE' => ['Sabonete', 'Creme Dental', 'Shampoo', 'Condicionador', 'Desodorante', 'Papel Higiênico', 'Fio Dental'],
    'HORTIFRUTI' => ['Banana', 'Maçã Argentina', 'Tomate Italiano', 'Cebola', 'Batata Inglesa', 'Alface Crespa', 'Laranja Pêra'],
    'PADARIA-CONFEITARIA' => ['Pão de Forma', 'Bolo de Fubá', 'Pão Francês', 'Rosca Doce', 'Croissant', 'Sonho de Creme'],
    'ACOUQUE' => ['Picanha', 'Frango Inteiro', 'Patinho Moído', 'Linguiça Tosca', 'Costela Suína', 'Bife de Alcatra'],
    'CONGELADOS' => ['Pizza Calabresa', 'Lasanha Bolonhesa', 'Pão de Queijo', 'Hambúrguer Bovino', 'Vegetais Seletos'],
    'PET-SHOP' => ['Ração Adulto', 'Sachê para Gatos', 'Petisco para Cães', 'Areia Sanitária', 'Shampoo Pet'],
    'PEIXARIA' => ['Filé de Tilápia', 'Salmão Fresco', 'Camarão Médio', 'Sardinha Inteira', 'Bacalhau Desfiado'],
    'LATICINIOS-FRIOS' => ['Leite Integral', 'Queijo Mussarela', 'Presunto Cozido', 'Iogurte Natural', 'Manteiga com Sal', 'Requeijão Cremoso']
];

$marcas = ['Qualitá', 'Nestlé', 'Ambev', 'Unilever', 'P&G', 'Sadia', 'Perdigão', 'Seara', 'Itambé', 'Danone', 'Ypê', 'Camil', 'Tio João'];
$tipos = ['UNIDADE', 'PACOTE', 'CAIXA', 'PESO', 'LITRO'];

$count = 0;
$errors = [];

// Prepara a query de inserção
$stmt = $conn->prepare("INSERT INTO produtos (codigo, nome, marca, tipo, preco, categoria) VALUES (?, ?, ?, ?, ?, ?)");

if ($stmt) {
    // Loop para gerar 200 produtos (os 100 originais + 100 adicionais)
    for ($i = 1; $i <= 200; $i++) {
        // Código numérico sequencial começando em 1000
        $codigo = (string)(1000 + $i);
        
        // Seleção aleatória de categoria e item correspondente
        $categoria = array_rand($catalogo);
        $produtoNome = $catalogo[$categoria][array_rand($catalogo[$categoria])];
        
        // Monta o nome final para não ficar repetido (ex: Arroz - Lote 1)
        $nome = strtoupper($produtoNome . " - LOTE " . $i);
        $marca = strtoupper($marcas[array_rand($marcas)]);
        $tipo = $tipos[array_rand($tipos)];
        
        // Preço aleatório entre 2.00 e 99.00
        $preco = rand(200, 9900) / 100;

        $stmt->bind_param("ssssds", $codigo, $nome, $marca, $tipo, $preco, $categoria);
        
        if ($stmt->execute()) {
            $count++;
        } else {
            $errors[] = "Erro no código $codigo: " . $stmt->error;
        }
    }
    $stmt->close();
} else {
    die("Erro na preparação: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Carga de Dados</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content centered">
        <div class="result-container">
            <h1>Status da Importação</h1>
            
            <?php if ($count > 0): ?>
                <div class="alert alert-success">
                    <strong>Sucesso!</strong> <?php echo $count; ?> produtos foram inseridos ficticiamente.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Atenção:</strong> Algumas falhas ocorreram (possivelmente códigos duplicados):<br>
                    <ul style="text-align: left; font-size: 0.8rem; margin-top: 10px;">
                        <?php foreach ($errors as $erro): ?>
                            <li><?php echo $erro; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="action-buttons">
                <a href="listar.php" class="btn-submit">Ver Produtos na Tabela</a>
                <a href="index.php" class="btn-nav">Voltar ao Início</a>
            </div>
        </div>
    </div>
</body>
</html>