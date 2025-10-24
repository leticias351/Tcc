

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="tudo/tudo.css">
       <style>
        .invalid-feedback {
            color: red;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body class="login">
    <div class="page">
        <form id="quickForm" method="POST"  class="formLogin" >
            <h1>Login</h1>
            <p>Digite os seus dados de acesso no campo abaixo.</p>

        <div class="form-group">
    <label for="tipo">Seu Cargo</label>
    <select id="tipo" name="tipo">
        <option value="">--Selecione--</option>
        <option value="rec">Recepecionista</option>
        <option value="med">Médico(a)</option>
        <option value="enf">Enfermeiro(a)</option>
        <option value="adm">Administrador(a)</option>
    </select>
</div>

<div class="form-group">
    <label for="documento">Seu documento</label>
    <input type="text" id="ingUsuario" name="ingUsuario" placeholder="Digite seu documento" />
</div>

<div class="form-group">
    <label for="senha">Sua senha</label>
    <input type="password" id="ingPassword" name="ingPassword" placeholder="Digite sua senha" />
</div>

            <?php if (!empty($erro)) { ?>
                <div class="erro-final"><?= $erro ?></div>
            <?php } ?>

            <input type="submit" value="Acessar" class="btn" />

             <?php
              //Código para acesso
              $login = new ControllerUsuarios();
              $login -> ctrIngressoUsuario();
          ?>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/4.0.9/jquery.inputmask.bundle.min.js"></script>
<script>
$(document).ready(function() {

    // Inicialização do Sparkline
    if ($('#sparklineElement').length) {
        new Sparkline('#sparklineElement');
    }
    
    
    // Configuração do jQuery Validation
 
$('#quickForm').validate({
    rules: {
        tipo: {
            required: true
        },
        ingUsuario: {
            required: true
        },
        ingPassword: {
            required: true
        }
    },
    messages: {
        tipo: "Por favor, selecione seu cargo",
        ingUsuario: "Por favor, insira seu documento",
        ingPassword: "Por favor, insira sua senha"
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
    },  
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
    }
});
});
</script>
<script src='script.js'></script>
</body>
</html>
