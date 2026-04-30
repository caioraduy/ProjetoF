<?php
    session_start();

    $fezLogin = $_SESSION['logado'] ?? null;
    if($fezLogin){
        header("Location: index.php");
    }

    if($_SERVER['REQUEST_METHOD'] === "POST"){

        $usuario = $_POST['usuario'] ?? null;
        $senha = $_POST['senha'] ?? null;

        $usuarioCorreto = "admin";
        $hashSenha = password_hash("123", PASSWORD_DEFAULT);

        if(!is_null($usuario) && !is_null($senha)){
            if($usuario === $usuarioCorreto && password_verify($senha, $hashSenha)){
                $_SESSION['logado'] = true;
                $_SESSION['usuario'] = $usuario;
                $_SESSION['nome'] = 'adm';
                header("Location: index.php");
            }else{
                $erro = "Opa, algum erro";
            }
        }else {
            $erro = "Fazer Login";
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>MyWallet - Login</title>
    <link rel="stylesheet" href="login.css?v=<?= time() ?>">
</head>
<body class="login-page">
    <main>
        <div class="login-card">

            <div class="login-card-header">
                <h1>Banco Itau</h1>
                <p>Contas Pessoais</p>
            </div>

            <div class="login-card-body">
                <form action="" method="post">

                    <?php if (!empty($erro)): ?>
                        <div class="login-error"><?= $erro ?></div>
                    <?php endif; ?>

                    <div class="field">
                        <label>Usuário</label>
                        <div class="input-wrapper">
                            <input type="text" name="usuario">
                        </div>
                    </div>

                    <div class="field">
                        <label>senha</label>
                        <div class="input-wrapper">
                            <input type="password" name="senha">
                        </div>
                    </div>
                    <input type="submit" value="Entrar no Sistema" class="btn-login">
                </form>
            </div>
        </div>
    </main>

    <footer class="footer">
    Banco Itau 2026
    </footer>
                    
</body>
</html>