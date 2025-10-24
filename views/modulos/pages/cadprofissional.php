
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "controllers/usuario.controller.php";
ControllerUsuarios::ctrCriarUsuario();

$nomePreenchido = isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : '';
$tipoPreenchido = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$docPreenchido = isset($_GET['doc']) ? htmlspecialchars($_GET['doc']) : '';

?>
<!DOCTYPE html>
<html>

<body class="hold-transition sidebar-mini layout-fixed">
  <section class="content">
 
<form id="quickForm" method="POST"  class="formLogin">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Cadastro de profissionais</h1>
          </div>
          
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">Insira as informações abaixo</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
              <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-remove"></i></button>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nome do Profissional</label>
                  <?php $nomePreenchido = isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : ''; ?>
                <input type="text" id="nomep" name="nomep" placeholder="Digite o Nome do Profissional" class="form-control select2"  style="width: 100%;" value="<?php echo $nomePreenchido; ?>"   />
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Cargo do profissional</label>
                <?php $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : ''; ?>
                <select id="tipoProfissional" name="tipoProfissional" class="form-control select2 select2-danger" style="width: 100%;">
                 <option value="">--Selecione--</option>
                <option value="rec" <?= $tipo == 'rec' ? 'selected' : '' ?>>Recepcionista</option>
                <option value="med" <?= $tipo == 'med' ? 'selected' : '' ?>>Médico(a)</option>
                 <option value="enf" <?= $tipo == 'enf' ? 'selected' : '' ?>>Enfermeiro(a)</option>
                 <option value="adm" <?= $tipo == 'adm' ? 'selected' : '' ?>>Administrador(a)</option>
                </select>

                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-md-6">
                <div class="form-group">
                  <label>Documento</label>
                  
                    <input type="text" id="docp" name="docp" placeholder="Digite o Documento" class="form-control select2" style="width: 100%;" value="<?php echo $docPreenchido; ?>"/>
                  <span id="docError" class="invalid-feedback" style="display: block;"></span>
                  </div>
                  <div class="form-group">
                  <label>Senha</label>
                  <input type="password" id="senhap" name="senhap" placeholder="Digite a Senha" class="form-control" style="width: 100%;" maxlength="8" />
                  </div>

                <!-- /.form-group -->
             
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->

           
 </div>
 <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Cadastrar</button>
                </div>
          </div>
          <!-- /.card-body -->
             </section>
        </div>

</form>  


<script>
   $('#quickForm').validate({
        rules: {
            nomep: { required: true },
            tipoProfissional: { required: true },
            docp: { required: true, cpfValido: true },
            senhap: { required: true, minlength: 8, maxlength: 8 }
        },
        messages: {
            nomep: "Por favor, insira o nome do profissional",
            tipoProfissional: "Por favor, selecione o cargo do profissional",
            docp: "Por favor, insira o documento",
            senhap: { required: "Por favor, insira uma senha", minlength: "A senha deve ter 8 caracteres", maxlength: "A senha deve ter 8 caracteres" }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element) { $(element).addClass('is-invalid'); },
        unhighlight: function (element) { $(element).removeClass('is-invalid'); }
    });

    // Forçar validação do CPF ao perder foco
    $('#docp').on('blur', function () {
        $(this).valid();
    });
  </script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"967f01dcbea6619d","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"version":"2025.7.0","token":"2437d112162f4ec4b63c3ca0eb38fb20"}' crossorigin="anonymous"></script>

</body>
</html>
