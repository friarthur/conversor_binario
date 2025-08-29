<?php
$base64Resultado = '';
$imagemRenderizada = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['converter_para_base64']) && isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['imagem']['tmp_name'];
        $fileType = mime_content_type($fileTmp);
        $fileData = file_get_contents($fileTmp);
        $base64 = base64_encode($fileData);
        $base64Resultado = "data:$fileType;base64,$base64";
    }

    if (isset($_POST['converter_para_imagem']) && !empty($_POST['base64_input'])) {
        $imagemRenderizada = $_POST['base64_input'];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor Imagem ↔ Base64</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 25px;
        }
        .card-header {
            background: linear-gradient(45deg, #6f42c1, #d63384);
            color: white;
            font-weight: 600;
            border-bottom: none;
        }
        .btn-primary {
            background: linear-gradient(45deg, #6f42c1, #d63384);
            border: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        .btn-outline-primary {
            color: #6f42c1;
            border-color: #6f42c1;
            transition: all 0.3s;
        }
        .btn-outline-primary:hover {
            background-color: #6f42c1;
            border-color: #6f42c1;
            transform: translateY(-2px);
        }
        .form-label {
            font-weight: 500;
            color: #5f6368;
            margin-bottom: 0.5rem;
        }
        .input-modern {
            border: 2px solid #e8eaed;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .input-modern:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }
        .custom-file-upload {
            display: block;
            padding: 12px;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }
        .custom-file-upload:hover, .custom-file-upload.dragover {
            border-color: #6f42c1;
            background-color: #f0f0f0;
        }
        .preview-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .img-preview {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #dee2e6;
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: #6c757d;
        }
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        .divider-text {
            padding: 0 1rem;
            font-weight: 500;
        }
        .title-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        .step-badge {
            background: linear-gradient(45deg, #6f42c1, #d63384);
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header py-3">
                    <h2 class="h5 mb-0"><i class="bi bi-image title-icon"></i> Conversor de Imagem ↔ Texto Base64</h2>
                </div>
                <div class="card-body p-4">
                    <!-- Imagem para Base64 -->
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label">
                                <span class="step-badge">1</span> Converter imagem para texto Base64:
                            </label>
                            <div id="dropArea" class="custom-file-upload">
                                <i class="bi bi-cloud-arrow-up fs-4"></i>
                                <p class="mb-1">Arraste uma imagem ou clique para selecionar</p>
                                <small class="text-muted">Formatos suportados: JPG, PNG, GIF, etc.</small>
                                <input type="file" class="d-none" name="imagem" id="imagem" accept="image/*" required>
                            </div>
                            <div class="mt-2" id="fileName"></div>
                            <div class="mt-3 text-center" id="preview"></div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="converter_para_base64" class="btn btn-primary btn-lg py-2">
                                <i class="bi bi-arrow-repeat me-2"></i> Converter para Base64
                            </button>
                        </div>
                    </form>

                    <?php if ($base64Resultado): ?>
                        <div class="preview-container mt-4">
                            <label class="form-label">
                                <i class="bi bi-card-text me-2"></i> Resultado Base64:
                            </label>
                            <textarea class="form-control input-modern" rows="6" readonly><?= htmlspecialchars($base64Resultado) ?></textarea>
                            
                            <div class="mt-4">
                                <label class="form-label">
                                    <i class="bi bi-eye me-2"></i> Preview da imagem:
                                </label>
                                <div class="text-center">
                                    <img src="<?= $base64Resultado ?>" class="img-preview" alt="Imagem convertida">
                                </div>
                            </div>
                            
                            <div class="mt-3 text-center">
                                <button class="btn btn-outline-primary btn-sm" onclick="copiarBase64()">
                                    <i class="bi bi-clipboard me-1"></i> Copiar Base64
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="divider">
                        <span class="divider-text">OU</span>
                    </div>

                    <!-- Base64 para Imagem -->
                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label">
                                <span class="step-badge">2</span> Converter texto Base64 para imagem:
                            </label>
                            <textarea class="form-control input-modern" name="base64_input" rows="6" placeholder="Cole aqui o código base64" required><?= isset($_POST['base64_input']) ? htmlspecialchars($_POST['base64_input']) : '' ?></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="converter_para_imagem" class="btn btn-primary btn-lg py-2">
                                <i class="bi bi-image me-2"></i> Exibir Imagem
                            </button>
                        </div>
                    </form>

                    <?php if ($imagemRenderizada): ?>
                        <div class="preview-container mt-4">
                            <label class="form-label">
                                <i class="bi bi-image me-2"></i> Imagem gerada:
                            </label>
                            <div class="text-center">
                                <img src="<?= htmlspecialchars($imagemRenderizada) ?>" class="img-preview" alt="Imagem do base64">
                            </div>
                            
                            <div class="mt-3 text-center">
                                <a href="<?= htmlspecialchars($imagemRenderizada) ?>" class="btn btn-outline-primary btn-sm" download="imagem.png">
                                    <i class="bi bi-download me-1"></i> Baixar Imagem
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<a href="/site.php"><button class="btn btn-secondary mt-3 ms-3">Voltar</button></a>

<!-- Bootstrap & Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<script>
    const dropArea = document.getElementById("dropArea");
    const fileInput = document.getElementById("imagem");
    const fileNameDiv = document.getElementById("fileName");
    const previewDiv = document.getElementById("preview");

    // Abrir seletor de arquivos ao clicar
    dropArea.addEventListener("click", () => fileInput.click());

    // Highlight ao arrastar
    dropArea.addEventListener("dragover", (e) => {
        e.preventDefault();
        dropArea.classList.add("dragover");
    });

    dropArea.addEventListener("dragleave", () => dropArea.classList.remove("dragover"));

    // Receber arquivo arrastado
    dropArea.addEventListener("drop", (e) => {
        e.preventDefault();
        dropArea.classList.remove("dragover");
        fileInput.files = e.dataTransfer.files;
        mostrarArquivo(fileInput.files[0]);
    });

    // Mostrar arquivo ao selecionar
    fileInput.addEventListener("change", () => {
        if (fileInput.files.length > 0) mostrarArquivo(fileInput.files[0]);
    });

    function mostrarArquivo(file) {
        fileNameDiv.innerHTML = `<div class="alert alert-info py-2"><i class="bi bi-file-image me-2"></i> Arquivo selecionado: ${file.name}</div>`;
        // Preview da imagem
        const reader = new FileReader();
        reader.onload = function(e) {
            previewDiv.innerHTML = `<img src="${e.target.result}" class="img-preview mt-2">`;
        }
        reader.readAsDataURL(file);
    }

    // Copiar Base64
    function copiarBase64() {
        const base64Text = document.querySelector('textarea').value;
        navigator.clipboard.writeText(base64Text).then(() => {
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            alert.style.zIndex = '1050';
            alert.innerHTML = `
                <i class="bi bi-check-circle me-2"></i> Base64 copiado para a área de transferência!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 3000);
        });
    }
</script>
</body>
</html>
