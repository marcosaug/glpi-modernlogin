<?php

include("../../../inc/includes.php");

Session::checkRight('config', UPDATE);

$s = \GlpiPlugin\Mod\BrandManager::getModernUISettings();
$bodyClasses = \GlpiPlugin\Mod\BrandManager::generateBodyClasses();
$cssVars = \GlpiPlugin\Mod\BrandManager::generateCSSVariables();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Preview Modern UI - GLPI Mod</title>
    <style>
        <?php echo $cssVars; ?>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--mod-primary-color, #2563eb);
            color: #1e293b;
        }
        .preview-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(var(--mod-blur-intensity, 20px));
            border-radius: var(--mod-border-radius, 16px);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }
        .preview-btn {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: calc(var(--mod-border-radius, 16px) / 2);
            background: var(--mod-primary-color, #2563eb);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            margin-top: 1rem;
        }
    </style>
</head>
<body class="<?php echo htmlspecialchars($bodyClasses, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="preview-card">
        <h2 style="margin-top: 0;">Pré-visualização do Tema</h2>
        <p><strong>Tema:</strong> <?php echo htmlspecialchars($s['theme'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Layout:</strong> <?php echo htmlspecialchars($s['layout'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Animação:</strong> <?php echo htmlspecialchars($s['animation'], ENT_QUOTES, 'UTF-8'); ?></p>
        <button type="button" class="preview-btn" onclick="window.close()">Fechar Pré-visualização</button>
    </div>
</body>
</html>
