<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Entrar - TicketNow</title>
    <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head>

<body>
    <main class="page">
        <section class="auth-page">
            <!-- IMAGEM: logo TicketNow grande da tela de login -->
            <img class="auth-logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow"
                onclick="window.location.href='index.php'" style="cursor:pointer">
            <form class="auth-box" id="loginForm">
                <h1>BEM-VINDO DE VOLTA</h1><p class="auth-subtitle">Acesse sua conta e acompanhe seus ingressos.</p>
                <div class="field"><label>E-mail ou CPF</label><input id="loginUser" required
                        placeholder="seuemail@exemplo.com ou 000.000.000-00" autocomplete="username"></div>
                <div class="field"><label>Senha</label><input id="loginPass" type="password" required
                        placeholder="Sua senha de acesso" autocomplete="current-password"></div>
                <div class="auth-secure-note">Acesso seguro à sua conta</div><p class="forgot-password"><a href="recuperar-senha.php">Esqueci minha senha</a></p>
                <button class="btn" type="submit">ENTRAR</button>
                <div class="auth-link">Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></div>
                <a class="btn admin-login-button" href="admin-login.php">ACESSO DO GERENTE / ADMINISTRADOR</a>
            </form>
        </section>
    </main>
    <script src="script.js"></script>
</body>

</html>