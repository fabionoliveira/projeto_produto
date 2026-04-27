<?php
require_once 'conexao.php';
$acao = filter_input(INPUT_GET, 'acao', FILTER_SANITIZE_SPECIAL_CHARS);
$codigo = strtoupper(trim((string) filter_input(INPUT_GET, 'codigo', FILTER_SANITIZE_SPECIAL_CHARS)));
$nome = strtoupper(trim((string) filter_input(INPUT_GET, 'nome', FILTER_SANITIZE_SPECIAL_CHARS)));
$marca = strtoupper(trim((string) filter_input(INPUT_GET, 'marca', FILTER_SANITIZE_SPECIAL_CHARS)));
$tipo = strtoupper(trim((string) filter_input(INPUT_GET, 'tipo', FILTER_SANITIZE_SPECIAL_CHARS)));
$preco = trim((string) filter_input(INPUT_GET, 'preco', FILTER_SANITIZE_SPECIAL_CHARS));
$categoria = strtoupper(trim((string) filter_input(INPUT_GET, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS)));
if ($preco !== '') {
    $preco = str_replace(',', '.', $preco);
    $preco = preg_replace('/[^0-9.\-]/', '', $preco);
}
$message = '';
$result = null;
if ($acao) {
    if (in_array($acao, ['consultar', 'atualizar', 'excluir'], true) && $codigo === '') {
        $message = 'Informe o código do produto para realizar esta operação.';
    } else {
        switch ($acao) {
            case 'incluir':
                if ($codigo === '' || $nome === '') {
                    $message = 'Código e nome são obrigatórios para incluir um produto.';
                } else {
                    $stmt = $conn->prepare('INSERT INTO produtos (codigo, nome, marca, tipo, preco, categoria) VALUES (?, ?, ?, ?, ?, ?)');
                    if ($stmt) {
                        $stmt->bind_param('ssssds', $codigo, $nome, $marca, $tipo, $preco, $categoria);
                        if ($stmt->execute()) {
                            $message = 'Produto incluído com sucesso.';
                        } else {
                            $message = 'Erro ao incluir produto: ' . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $message = 'Erro na preparação da query: ' . $conn->error;
                    }
                }
                break;
            case 'consultar':
                $stmt = $conn->prepare('SELECT codigo, nome, marca, tipo, preco, categoria FROM produtos WHERE codigo = ?');
                if ($stmt) {
                    $stmt->bind_param('s', $codigo);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result && $result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        // Redirecionar para consultar.php com os dados preenchidos
                        header('Location: consultar.php?codigo=' . urlencode($row['codigo']) .
                            '&nome=' . urlencode($row['nome']) .
                            '&marca=' . urlencode($row['marca']) .
                            '&tipo=' . urlencode($row['tipo']) .
                            '&preco=' . urlencode($row['preco']) .
                            '&categoria=' . urlencode($row['categoria']) .
                            '&encontrado=1');
                        exit;
                    } else {
                        // Redirecionar para consultar.php com mensagem de erro
                        header('Location: consultar.php?codigo=' . urlencode($codigo) . '&erro=Produto+n%C3%A3o+encontrado');
                        exit;
                    }
                    $stmt->close();
                } else {
                    $message = 'Erro na consulta: ' . $conn->error;
                }
                break;
            case 'atualizar':
                if ($nome === '' || $marca === '' || $tipo === '' || $preco === '' || $categoria === '') {
                    $message = 'Todos os campos são obrigatórios para atualizar um produto.';
                } else {
                    $stmt = $conn->prepare('UPDATE produtos SET nome = ?, marca = ?, tipo = ?, preco = ?, categoria = ? WHERE codigo = ?');
                    if ($stmt) {
                        $stmt->bind_param('sssdss', $nome, $marca, $tipo, $preco, $categoria, $codigo);
                        $stmt->execute();
                        if ($stmt->affected_rows > 0) {
                            $message = 'Produto atualizado com sucesso.';
                        } else {
                            $message = 'Nenhum produto atualizado. Verifique se o código existe e se houve alterações.';
                        }
                        $stmt->close();
                    } else {
                        $message = 'Erro ao atualizar produto: ' . $conn->error;
                    }
                }
                break;
            case 'buscar_atualizar':
                $stmt = $conn->prepare('SELECT codigo, nome, marca, tipo, preco, categoria FROM produtos WHERE codigo = ?');
                if ($stmt) {
                    $stmt->bind_param('s', $codigo);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result && $result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        // Redirecionar para atualizar.php com os dados preenchidos
                        header('Location: atualizar.php?codigo=' . urlencode($row['codigo']) .
                            '&nome=' . urlencode($row['nome']) .
                            '&marca=' . urlencode($row['marca']) .
                            '&tipo=' . urlencode($row['tipo']) .
                            '&preco=' . urlencode($row['preco']) .
                            '&categoria=' . urlencode($row['categoria']) .
                            '&encontrado=1');
                        exit;
                    } else {
                        // Redirecionar para atualizar.php com mensagem de erro
                        header('Location: atualizar.php?codigo=' . urlencode($codigo) . '&erro=Produto+n%C3%A3o+encontrado');
                        exit;
                    }
                    $stmt->close();
                } else {
                    $message = 'Erro na busca: ' . $conn->error;
                }
                break;
            case 'excluir':
                $stmt = $conn->prepare('DELETE FROM produtos WHERE codigo = ?');
                if ($stmt) {
                    $stmt->bind_param('s', $codigo);
                    $stmt->execute();
                    if ($stmt->affected_rows > 0) {
                        $message = 'Produto excluído com sucesso.';
                    } else {
                        $message = 'Produto não encontrado para exclusão.';
                    }
                    $stmt->close();
                } else {
                    $message = 'Erro ao excluir produto: ' . $conn->error;
                }
                break;
            case 'buscar_excluir':
                $stmt = $conn->prepare('SELECT codigo, nome, marca, tipo, preco, categoria FROM produtos WHERE codigo = ?');
                if ($stmt) {
                    $stmt->bind_param('s', $codigo);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result && $result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        // Redirecionar para excluir.php com os dados preenchidos
                        header('Location: excluir.php?codigo=' . urlencode($row['codigo']) .
                            '&nome=' . urlencode($row['nome']) .
                            '&marca=' . urlencode($row['marca']) .
                            '&tipo=' . urlencode($row['tipo']) .
                            '&preco=' . urlencode($row['preco']) .
                            '&categoria=' . urlencode($row['categoria']) .
                            '&encontrado=1');
                        exit;
                    } else {
                        // Redirecionar para excluir.php com mensagem de erro
                        header('Location: excluir.php?codigo=' . urlencode($codigo) . '&erro=Produto+n%C3%A3o+encontrado');
                        exit;
                    }
                    $stmt->close();
                } else {
                    $message = 'Erro na busca: ' . $conn->error;
                }
                break;
            default:
                $message = 'Ação inválida.';
                break;
        }
    }
}
function formatValue($value)
{
    return ($value !== null && $value !== '') ? $value : 'Não informado';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto Validado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
            color: #333;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
            max-width: 500px;
            margin: auto;
        }

        h1 {
            margin-top: 0;
        }

        dt {
            font-weight: bold;
        }

        dd {
            margin: 0 0 12px 0;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #0066cc;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Resultado da Operação</h1>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <?php if ($result): ?>
            <dl>
                <dt>Código</dt>
                <dd><?php echo formatValue($result['codigo']); ?></dd>
                <dt>Nome</dt>
                <dd><?php echo formatValue($result['nome']); ?></dd>
                <dt>Marca</dt>
                <dd><?php echo formatValue($result['marca']); ?></dd>
                <dt>Tipo</dt>
                <dd><?php echo formatValue($result['tipo']); ?></dd>
                <dt>Preço</dt>
                <dd><?php echo formatValue($result['preco']); ?></dd>
                <dt>Categoria</dt>
                <dd><?php echo formatValue($result['categoria']); ?></dd>
            </dl>
        <?php endif; ?>
        <a class="back-link" href="index.php">Voltar</a>
    </div>
</body>

</html>