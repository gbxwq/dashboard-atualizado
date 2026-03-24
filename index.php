<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <link rel="stylesheet" href="dash.css">
    <script src="https://kit.fontawesome.com/50237696e8.js" crossorigin="anonymous"></script>
</head>

<body>

<div class="dashboard-container">

    <nav>
        <h2>Menu</h2>

        <ul>
            <li><a href="#">Início</a></li>
            <li><a href="#">Relatórios</a></li>
            <li><a href="usuarios.php">Usuários</a></li>
            <li><a href="#">Configurações</a></li>
        </ul>

        <div class="user-profile">
            <p>Logado como:</p>
            <strong>Gabriel Beirigo</strong>
        </div>
    </nav>


    <main>

        <section class="container-cards">

            <article>
                <h3>Relatório de Vendas</h3>
                <p>Veja o resumo das vendas do mês.</p>
                <a href="#" class="btn">Acessar</a>
            </article>

            <article>
                <h3>Gestão de Usuários</h3>
                <p>Gerencie os usuários do sistema.</p>
                <a href="#" class="btn">Acessar</a>
            </article>

            <article>
                <h3>Configurações</h3>
                <p>Altere as configurações do sistema.</p>
                <a href="#" class="btn">Acessar</a>
            </article>

        </section>

    </main>

</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> - desenvolvido na aula de web 1 </p>
</footer>

</body>
</html>

<style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }

        .login-box {
            width: 300px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <form action="#" method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
</div>

</body>