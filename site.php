<?php
session_start(); // Inicia a sessão para manter o histórico

// Função para texto → binário
function textoParaBinario($texto) {
    $binario = '';
    for ($i = 0; $i < strlen($texto); $i++) {
        $binario .= str_pad(decbin(ord($texto[$i])), 8, '0', STR_PAD_LEFT) . ' ';
    }
    return trim($binario);
}

// Função para binário → texto
function binarioParaTexto($binario) {
    $binarios = explode(' ', trim($binario));
    $texto = '';
    foreach ($binarios as $b) {
        if (preg_match('/^[01]{8}$/', $b)) {
            $texto .= chr(bindec($b));
        } else {
            return "Erro: binário inválido ($b)";
        }
    }
    return $texto;
}

// Função para binário → número decimal
function binarioParaDecimal($binario) {
    $binarios = explode(' ', trim($binario));
    $numeros = [];
    foreach ($binarios as $b) {
        if (preg_match('/^[01]+$/', $b)) {
            $numeros[] = bindec($b);
        } else {
            return "Erro: binário inválido ($b)";
        }
    }
    return implode(', ', $numeros);
}

// Função para decimal → binário (com bits ajustáveis)
function decimalParaBinario($numero, $bits = 8) {
    if (!is_numeric($numero)) {
        return "Erro: valor inválido ($numero)";
    }
    return str_pad(decbin((int)$numero), $bits, '0', STR_PAD_LEFT);
}

// Inicializa histórico
if (!isset($_SESSION['historico'])) {
    $_SESSION['historico'] = [];
}

// Limpa histórico
if (isset($_GET['limpar'])) {
    $_SESSION['historico'] = [];
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Variáveis de resultado
$resultado = '';
$tipoConversao = '';
$entrada = '';

// Processa o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['entrada']) && isset($_POST['tipo'])) {
    $entrada = trim($_POST['entrada']);
    $tipoConversao = $_POST['tipo'];

    switch ($tipoConversao) {
        case 'texto_binario':
            $resultado = textoParaBinario($entrada);
            break;
        case 'binario_texto':
            $resultado = binarioParaTexto($entrada);
            break;
        case 'binario_decimal':
            $resultado = binarioParaDecimal($entrada);
            break;
        case 'decimal_binario':
            // Suporte a múltiplos números separados por vírgula
            $numeros = explode(',', $entrada);
            $resultados = [];
            foreach ($numeros as $num) {
                $num = trim($num);
                $resultados[] = "$num → " .
                                "128b: " . decimalParaBinario($num, 128) .
                                " | 64b: " . decimalParaBinario($num, 64) .
                                " | 32b: " . decimalParaBinario($num, 32) .
                                " | 16b: " . decimalParaBinario($num, 16) .
                                " | 8b: " . decimalParaBinario($num, 8) .
                                " | 4b: " . decimalParaBinario($num, 4) .
                                " | 2b: " . decimalParaBinario($num, 2) .
                                " | 1b: " . decimalParaBinario($num, 1);
            }
            $resultado = implode("\n\n", $resultados);
            break;
        default:
            $resultado = "Tipo de conversão inválido.";
    }

    // Adiciona ao histórico
    $_SESSION['historico'][] = [
        'tipo' => $tipoConversao,
        'entrada' => $entrada,
        'resultado' => $resultado
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor Binário</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(45deg, #0d6efd, #0dcaf0);
            color: white;
            font-weight: 600;
            border-bottom: none;
        }
        .btn-primary {
            background: linear-gradient(45deg, #0d6efd, #0dcaf0);
            border: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        .btn-nav {
            background: linear-gradient(45deg, #198754, #20c997);
            color: white;
            border: none;
            transition: all 0.3s;
        }
        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        .resultado, .historico {
            background: #eef7ff;
            border-left: 4px solid #0dcaf0;
            border-radius: 5px;
            font-family: 'Fira Code', monospace;
            transition: all 0.3s ease;
            white-space: pre-wrap; /* preserva quebras de linha */
        }
        .historico .item {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .form-label {
            font-weight: 500;
            color: #5f6368;
        }
        .input-modern {
            border: 2px solid #e8eaed;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .input-modern:focus {
            border-color: #0dcaf0;
            box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.25);
        }
        .title-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        .nav-buttons {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .limpar-btn {
            color: #dc3545;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .limpar-btn:hover {
            color: #b02a37;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header py-3">
                    <h2 class="h5 mb-0"><i class="bi bi-arrow-left-right title-icon"></i> Conversor Binário & Texto</h2>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="mb-3">
                            <label for="entrada" class="form-label">Digite sua entrada:</label>
                            <textarea class="form-control input-modern" name="entrada" id="entrada" rows="3" required><?= htmlspecialchars($entrada) ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="tipo" class="form-label">Escolha o tipo de conversão:</label>
                            <select class="form-select input-modern py-2" name="tipo" id="tipo" required>
                                <option value="texto_binario" <?= $tipoConversao === 'texto_binario' ? 'selected' : '' ?>>Texto → Binário</option>
                                <option value="binario_texto" <?= $tipoConversao === 'binario_texto' ? 'selected' : '' ?>>Binário → Texto</option>
                                <option value="binario_decimal" <?= $tipoConversao === 'binario_decimal' ? 'selected' : '' ?>>Binário → Decimal</option>
                                <option value="decimal_binario" <?= $tipoConversao === 'decimal_binario' ? 'selected' : '' ?>>Decimal → Binário (1,2,4,8,16,32,64,128 bits)</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg py-2">
                                <i class="bi bi-arrow-repeat me-2"></i> Converter
                            </button>
                        </div>
                    </form>

                    <div class="nav-buttons">
                        <a href="/ip.php" class="btn btn-nav">
                            <i class="bi bi-hdd-network me-2"></i> Ir para o Conversor de IP
                        </a>
                        <a href="/img.php" class="btn btn-nav">
                            <i class="bi bi-image me-2"></i> Ir para o Editor de Imagem
                        </a>
                        <a href="/cripto.php" class="btn btn-nav">
                           <i class="bi bi-lock me-2"></i> Ir para o cripto. de texto

                        </a>
                    </div>

                    <?php if (!empty($resultado)): ?>
                        <div class="resultado p-3 mt-4">
                            <h5 class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i> Resultado:
                            </h5>
                            <div class="p-3 bg-white rounded mt-2">
                                <?= htmlspecialchars($resultado) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($_SESSION['historico'])): ?>
                        <div class="historico p-3 mt-4">
                            <h5 class="d-flex align-items-center">
                                <i class="bi bi-clock-history me-2"></i> Histórico de Conversões
                            </h5>
                            <?php foreach (array_reverse($_SESSION['historico']) as $item): ?>
                                <div class="item mt-3">
                                    <div class="fw-bold text-primary"><?= htmlspecialchars($item['tipo']) ?></div>
                                    <div class="mb-1"><span class="fw-medium">Entrada:</span> <?= htmlspecialchars($item['entrada']) ?></div>
                                    <div><span class="fw-medium">Resultado:</span> <?= nl2br(htmlspecialchars($item['resultado'])) ?></div>
                                </div>
                            <?php endforeach; ?>
                            <div class="mt-3">
                                <a href="?limpar=true" class="limpar-btn">
                                    <i class="bi bi-trash me-1"></i> Limpar histórico
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap & Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
