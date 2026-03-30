<?php 
session_start(); 

// Se clicar no botão de abrir, registra a hora e vai para o index
if (isset($_GET['abrir'])) {
    $_SESSION['hora_abertura'] = date('H:i:s');
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabor D'África - Início</title>
    <style>
        body {
            margin: 0; padding: 0; height: 100vh;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-family: 'Arial Black', sans-serif;
            background: linear-gradient(-45deg, #00843D, #FFCD00, #1a1a1a, #af2121);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white; overflow: hidden;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        h1 { font-size: 4em; text-shadow: 2px 4px 10px rgba(0,0,0,0.5); margin-bottom: 30px; }
        .btn-abertura {
            padding: 20px 40px; font-size: 1.2em; background: white; color: #1a1a1a;
            border: none; border-radius: 50px; cursor: pointer; font-weight: bold;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3); transition: 0.3s; text-decoration: none;
        }
        .btn-abertura:hover { transform: scale(1.1); background: #eee; }
        .msg-sucesso { background: rgba(0,255,0,0.2); color: #00ff00; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #00ff00; }
    </style>
</head>
<body>
    <?php if(isset($_GET['status']) && $_GET['status'] == 'caixa_fechado'): ?>
        <div class="msg-sucesso">✅ CAIXA FECHADO E RELATÓRIO SALVO!</div>
    <?php endif; ?>

    <h1>SABOR D'ÁFRICA</h1>
    <a href="login.php?abrir=true" class="btn-abertura">FAZER ABERTURA DE CAIXA</a>
</body>
</html>