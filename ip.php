<?php
function gerarIPv4Aleatorio() {
    return rand(1, 223) . '.' . rand(0, 255) . '.' . rand(0, 255) . '.' . rand(1, 254);
}

function ipv4ParaBinario($ip) {
    $partes = explode('.', $ip);
    if (count($partes) !== 4) return "IPv4 inválido";
    $binarios = array_map(function($parte) {
        return str_pad(decbin($parte), 8, '0', STR_PAD_LEFT);
    }, $partes);
    return implode('.', $binarios);
}

function binarioParaIPv6($bin) {
    $bin = preg_replace('/[^01]/', '', $bin);
    if (strlen($bin) < 128) {
        $bin = str_pad($bin, 128, '0', STR_PAD_RIGHT);
    }
    $ipv6 = [];
    for ($i = 0; $i < 128; $i += 16) {
        $segmento = substr($bin, $i, 16);
        $ipv6[] = dechex(bindec($segmento));
    }
    return implode(':', $ipv6);
}

function ipv6ParaBinario($ipv6) {
    $expandido = inet_pton($ipv6);
    if ($expandido === false) return "IPv6 inválido.";
    $binario = '';
    for ($i = 0; $i < strlen($expandido); $i++) {
        $binario .= str_pad(decbin(ord($expandido[$i])), 8, '0', STR_PAD_LEFT);
    }
    return $binario;
}

function ipv6ParaHex($ipv6) {
    $bin = ipv6ParaBinario($ipv6);
    if (strpos($bin, 'IPv6 inválido') !== false) return $bin;
    $hex = '';
    for ($i = 0; $i < strlen($bin); $i += 4) {
        $nibble = substr($bin, $i, 4);
        $hex .= dechex(bindec($nibble));
    }
    return strtoupper($hex);
}

function hexParaIPv6($hex) {
    $hex = preg_replace('/[^a-fA-F0-9]/', '', $hex);
    if (strlen($hex) < 32) {
        $hex = str_pad($hex, 32, '0', STR_PAD_RIGHT);
    } elseif (strlen($hex) > 32) {
        return "Hex inválido (mais de 128 bits)";
    }

    $grupos = [];
    for ($i = 0; $i < 32; $i += 4) {
        $grupos[] = substr($hex, $i, 4);
    }
    return implode(':', $grupos);
}

// Variáveis principais
$resultado = '';
$tipo = '';
$entrada = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';
    $entrada = isset($_POST['entrada']) ? trim($_POST['entrada']) : '';

    switch ($tipo) {
        case 'gerar_ipv4':
            $ipv4 = gerarIPv4Aleatorio();
            $resultado = "IP Gerado: $ipv4<br>Gateway (exemplo): " . substr($ipv4, 0, strrpos($ipv4, '.') + 1) . "1";
            break;
        case 'ipv4_binario':
            $resultado = ipv4ParaBinario($entrada);
            break;
        case 'binario_ipv6':
            $resultado = binarioParaIPv6($entrada);
            break;
        case 'ipv6_binario':
            $resultado = ipv6ParaBinario($entrada);
            break;
        case 'ipv6_hexa':
            $resultado = ipv6ParaHex($entrada);
            break;
        case 'hexa_ipv6':
            $resultado = hexParaIPv6($entrada);
            break;
        default:
            $resultado = "Ação inválida.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor e Gerador de IPs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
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
            background: linear-gradient(45deg, #1a73e8, #4285f4);
            color: white;
            font-weight: 600;
            border-bottom: none;
        }
        .btn-primary {
            background: linear-gradient(45deg, #1a73e8, #4285f4);
            border: none;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #1967d2, #357ae8);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        .resultado {
            background: #eef7ff;
            border-left: 4px solid #4285f4;
            border-radius: 5px;
            font-family: 'Fira Code', monospace;
            transition: all 0.3s ease;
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
            border-color: #4285f4;
            box-shadow: 0 0 0 0.25rem rgba(66, 133, 244, 0.25);
        }
        .title-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header py-3">
                    <h2 class="h5 mb-0"><i class="bi bi-hdd-network title-icon"></i> Conversor de IPs (IPv4/IPv6/Hexa/Binário)</h2>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Escolha a função:</label>
                            <select class="form-select input-modern py-2" name="tipo" id="tipo" required>
                                <option value="">-- Selecione --</option>
                                <option value="gerar_ipv4" <?= $tipo === 'gerar_ipv4' ? 'selected' : '' ?>>Gerar IPv4 e Gateway</option>
                                <option value="ipv4_binario" <?= $tipo === 'ipv4_binario' ? 'selected' : '' ?>>IPv4 → Binário</option>
                                <option value="binario_ipv6" <?= $tipo === 'binario_ipv6' ? 'selected' : '' ?>>Binário (128 bits) → IPv6</option>
                                <option value="ipv6_binario" <?= $tipo === 'ipv6_binario' ? 'selected' : '' ?>>IPv6 → Binário</option>
                                <option value="ipv6_hexa" <?= $tipo === 'ipv6_hexa' ? 'selected' : '' ?>>IPv6 → Hexadecimal</option>
                                <option value="hexa_ipv6" <?= $tipo === 'hexa_ipv6' ? 'selected' : '' ?>>Hexadecimal (32 dígitos) → IPv6</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="entrada" class="form-label">Entrada (se necessário):</label>
                            <input type="text" class="form-control input-modern py-2" name="entrada" id="entrada" placeholder="Digite o valor de entrada" value="<?= htmlspecialchars($entrada) ?>">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg py-2">
                                <i class="bi bi-arrow-repeat me-2"></i> Converter
                            </button>
                        </div>
                    </form>

                    <?php if (!empty($resultado)): ?>
                        <div class="resultado p-4 mt-4">
                            <h5 class="d-flex align-items-center mb-3">
                                <i class="bi bi-check-circle-fill text-success me-2"></i> Resultado:
                            </h5>
                            <div class="p-3 bg-white rounded">
                                <?= $resultado ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-4 text-center text-muted small">
                <p>Ferramenta desenvolvida para conversão de endereços de rede</p>
            </div>
        </div>
    </div>
</div>
<a href="/site.php"><button>Voltar para a página principal</button></a>

<!-- Bootstrap & Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>