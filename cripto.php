<?php
function criptografar($mensagem, $senha) {
    $metodo = "AES-256-CBC";
    $iv = openssl_random_pseudo_bytes(16); // Vetor de inicialização (IV)
    $chave = hash('sha256', $senha, true); // Gera uma chave de 256 bits a partir da senha

    $criptografado = openssl_encrypt($mensagem, $metodo, $chave, OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $criptografado); // Junta IV + mensagem e codifica
}

function descriptografar($mensagemBase64, $senha) {
    $metodo = "AES-256-CBC";
    $dados = base64_decode($mensagemBase64);
    if ($dados === false || strlen($dados) < 17) return "Texto inválido";

    $iv = substr($dados, 0, 16);
    $mensagemCripto = substr($dados, 16);
    $chave = hash('sha256', $senha, true);

    $descriptografado = openssl_decrypt($mensagemCripto, $metodo, $chave, OPENSSL_RAW_DATA, $iv);
    return $descriptografado !== false ? $descriptografado : "Erro ao descriptografar";
}

$resultado = '';
$entrada = '';
$senha = '';
$acao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrada = isset($_POST['entrada']) ? $_POST['entrada'] : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
    $acao = isset($_POST['acao']) ? $_POST['acao'] : '';

    if ($acao === 'criptografar') {
        $resultado = criptografar($entrada, $senha);
    } elseif ($acao === 'descriptografar') {
        $resultado = descriptografar($entrada, $senha);
    } else {
        $resultado = "Ação inválida";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criptografia Simples</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
        }
        .card-header {
            background: linear-gradient(45deg, #6c5ce7, #a29bfe);
            color: white;
            font-weight: 600;
            border-bottom: none;
            padding: 1.5rem;
        }
        .btn-encrypt {
            background: linear-gradient(45deg, #00b894, #00cec9);
            border: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-decrypt {
            background: linear-gradient(45deg, #fd79a8, #e84393);
            border: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-encrypt:hover, .btn-decrypt:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .form-label {
            font-weight: 500;
            color: #5f6368;
            margin-bottom: 0.5rem;
        }
        .input-modern {
            border: 2px solid #e8eaed;
            border-radius: 10px;
            transition: all 0.3s;
            padding: 12px;
        }
        .input-modern:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 0.25rem rgba(108, 92, 231, 0.25);
        }
        .resultado {
            background: linear-gradient(135deg, #f6f9ff 0%, #e3f2fd 100%);
            border-left: 4px solid #6c5ce7;
            border-radius: 10px;
            font-family: 'Fira Code', monospace;
            transition: all 0.3s ease;
        }
        .title-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            z-index: 5;
        }
        .instruction {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #6c5ce7;
        }
        .feature-icon {
            font-size: 1.2rem;
            color: #6c5ce7;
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
                    <h2 class="h4 mb-0"><i class="bi bi-shield-lock title-icon"></i> Criptografar / Descriptografar Texto</h2>
                </div>
                <div class="card-body p-4">
                    
                    <div class="instruction">
                        <h5 class="d-flex align-items-center mb-3">
                            <i class="bi bi-info-circle feature-icon"></i> Como usar:
                        </h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i> Digite o texto que deseja criptografar ou descriptografar</li>
                            <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i> Insira uma senha para usar como chave de criptografia</li>
                            <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i> Escolha a ação desejada</li>
                        </ul>
                    </div>

                    <form method="post">
                        <div class="mb-4">
                            <label for="entrada" class="form-label">Texto (ou texto criptografado):</label>
                            <textarea class="form-control input-modern" name="entrada" id="entrada" rows="4" required><?= htmlspecialchars($entrada) ?></textarea>
                        </div>

                        <div class="mb-4 password-container">
                            <label for="senha" class="form-label">Senha:</label>
                            <input type="password" class="form-control input-modern" name="senha" id="senha" value="<?= htmlspecialchars($senha) ?>" required>
                            <span class="toggle-password" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" name="acao" value="criptografar" class="btn btn-encrypt btn-lg py-3">
                                <i class="bi bi-lock-fill me-2"></i> Criptografar
                            </button>
                            <button type="submit" name="acao" value="descriptografar" class="btn btn-decrypt btn-lg py-3">
                                <i class="bi bi-unlock-fill me-2"></i> Descriptografar
                            </button>
                        </div>
                    </form>

                    <?php if ($resultado): ?>
                        <div class="resultado p-4 mt-4">
                            <h5 class="d-flex align-items-center mb-3">
                                <i class="bi bi-check-circle-fill text-success me-2"></i> Resultado:
                            </h5>
                            <div class="p-3 bg-white rounded">
                                <?= htmlspecialchars($resultado) ?>
                            </div>
                            <div class="mt-3 text-end">
                                <button class="btn btn-outline-primary btn-sm" onclick="copiarResultado()">
                                    <i class="bi bi-clipboard me-1"></i> Copiar Resultado
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mt-4">
                <button>
                    <i><a href="/site.php">Voltar para pagina de conversão</a></i>
                </button>

            </div>
            
            <div class="mt-4 text-center text-white">
                <p class="mb-0">Protegendo suas informações com criptografia segura</p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap & Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<script>
    // Alternar visibilidade da senha
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('senha');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
    
    // Copiar resultado para a área de transferência
    function copiarResultado() {
        const resultadoText = document.querySelector('.resultado .bg-white').textContent;
        navigator.clipboard.writeText(resultadoText).then(() => {
            // Mostrar mensagem de sucesso
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            alert.style.zIndex = '1050';
            alert.innerHTML = `
                <i class="bi bi-check-circle me-2"></i> Texto copiado para a área de transferência!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alert);
            
            // Remover alerta após 3 segundos
            setTimeout(() => {
                alert.remove();
            }, 3000);
        });
    }
    
    // Foco automático no campo de texto
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('entrada').focus();
    });
</script>
</body>
</html>
