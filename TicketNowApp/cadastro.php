<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Cadastro - TicketNow</title>
    <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head>

<body>
    <main class="page">
        <section class="auth-page">
            <!-- IMAGEM: logo TicketNow grande da tela de cadastro -->
            <img class="auth-logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow"
                onclick="window.location.href='index.php'" style="cursor:pointer">
            <form class="auth-box" id="cadastroForm">
                <h1>CRIAR CONTA</h1>
                <div class="field"><label>Nome completo</label><input required placeholder="Ex.: Maria Silva" autocomplete="name"></div>
                <div class="field"><label>E-mail</label><input type="email" required placeholder="seuemail@exemplo.com" autocomplete="email"></div>
                <div class="field"><label>CPF</label><input id="cadastroCpf" required inputmode="numeric" pattern="[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2}" maxlength="14" placeholder="000.000.000-00"></div>
                <div class="field"><label>Senha</label><input id="cadastroPassword" type="password" required minlength="6" placeholder="Mínimo 6 caracteres, maiúscula e símbolo" autocomplete="new-password">
                </div>
                <button class="btn" type="submit">CADASTRAR</button>
                <div class="auth-link">Já tem uma conta? <a href="login.php">Entrar</a></div>
            </form>
        </section>
    </main>
    <script src="script.js"></script>
</body>

</html>