<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <form method="POST" action=""> 
        <h1>Formulário com PHP</h1>
        <p class="error">* Obrigatório.</p>

        Nome: <input type="text" name="nome" id=""> <span class="error">*</span><br><br>
        
        E-mail: <input type="text" name="email" id=""> <span class="error">*</span><br><br>
        
        Website: <input type="text" name="website" id=""><br><br>
        
        Comentário: <textarea name="comentario" cols="30" rows="3" id=""></textarea> <br><br>
        
        Gênero: <input type="radio" name="genero" value="Masculino" id=""> Masculino
        <input type="radio" name="genero" value="Feminino" id=""> Feminino
        <input type="radio" name="genero" value="Outros" id=""> Outros <br><br>
        
        <button type="submit" name="enviado">Enviar</button>
        
        <h1>Dados Enviados:</h1>
        
        <?php 
            if(isset($_POST['enviado'])){

                if (empty($_POST['nome']) || strlen($_POST['nome']) <3 || strlen($_POST['nome']) > 100) {
                    echo '<p class="error"> Preencha o campo nome.</p>';
                    die();
                }

                if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                    echo '<p class="error"> Preencha o campo e-mail.</p>';
                    die();
                }

                if (!empty($_POST['website']) && !filter_var($_POST['website'], FILTER_VALIDATE_URL)){
                    echo '<p class="error"> URL incorreta. Preencher corretamente o campo website conforme exemplo abaixo.<p>';
                    echo "<p><b> http://www.meusite.com.br</b></p>";
                    die();
                }

                $genero = "Não selecionado";
                if (isset($_POST['genero'])){
                    $genero = $_POST['genero'];
                    if($genero != "Masculino" && $genero != "Feminino" && $genero != "Outros"){
                        echo '<p class="error"> Selecione o Genero</p>';  
                        die();
                    }
                }

                echo "<p><b>Nome: </b>" . $_POST['nome'] . "</p>";
                echo "<p><b>E-mail: </b>" . $_POST['email'] . "</p>";
                echo "<p><b>Website: </b>" . $_POST['website'] . "</p>";
                echo "<p><b>Comentário: </b>" . $_POST['comentario'] . "</p>";
                echo "<p><b>Gênero: </b>" . $genero . "</p>";
            }
        ?>
    </form>

    <p>
        <b class="error">Usuário cadastrado com sucesso.
        </b>
    </p>
    <p>




</body>
</html>