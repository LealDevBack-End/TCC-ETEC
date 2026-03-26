<?php
function page_start($title, $active = '') {
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<aside class="sidebar">
    <div class="logo">TransCard</div>

    <nav class="menu">
        <a href="index.php" class="<?php echo $active==='index' ? 'active' : ''; ?>">🏠 Início</a>

        <a href="qrcode.php" class="<?php echo $active==='qrcode' ? 'active' : ''; ?>">📱 QR Code</a>

        <a href="extrato.php" class="<?php echo $active==='extrato' ? 'active' : ''; ?>">📄 Extrato</a>

        <a href="recarga.php" class="<?php echo $active==='recarga' ? 'active' : ''; ?>">💰 Recarga</a>

        <a href="linhas.php" class="<?php echo $active==='linhas' ? 'active' : ''; ?>">🚌 Linhas</a>

        <a href="perfil.php" class="<?php echo $active==='perfil' ? 'active' : ''; ?>">👤 Perfil</a>

        <a href="notificacoes.php" class="<?php echo $active==='notificacoes' ? 'active' : ''; ?>">🔔 Notificações</a>

        <a href="configuracao.php" class="<?php echo $active==='config' ? 'active' : ''; ?>">⚙️ Configurações</a>

        <a href="logout.php">🚪 Sair</a>
    </nav>
</aside>

<main class="main">
<?php
}

function page_end() {
?>
</main>

</body>
</html>
<?php
}
?>