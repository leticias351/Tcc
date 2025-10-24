<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "controllers/consulta.controller.php";

$idTriagem = isset($_GET['id_triagem']) ? $_GET['id_triagem'] : null;

// 🔹 Buscar informações da triagem
$dados = $idTriagem ? ControllerConsulta::ctrObterTriagem($idTriagem) : null;

// 🔹 Processar envio do formulário
ControllerConsulta::ctrCriarConsulta();


$idPaciente = $_GET['id_paciente'] ?? null;
$dadosPaciente = null;

if ($idPaciente) {
    $dadosPaciente = ControllerConsulta::ctrObterPaciente($idPaciente);
}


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
            <h1>Cadastro de consulta</h1>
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
                  <label>Nome do paciente</label>
                <input type="text" id="nomeConsulta" name="nomeConsulta" class="form-control select2" style="width:100%;" 
       value="<?= htmlspecialchars($dadosPaciente['nome'] ?? '') ?>"/>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <div class="row">
                   <div class="col-md-6">
                     <label>Data de nascimento</label>
                    <input type="text" id="data" name="data" class="form-control select2" 
       value="<?= htmlspecialchars($dadosPaciente['data_nascimento'] ?? '') ?>"/>
                    </div>
                     <div class="col-md-6">
                     <label>Sexo</label>
                     <input type="text" id="sexo" name="sexo" class="form-control select2" 
       value="<?= htmlspecialchars($dadosPaciente['sexo'] ?? '') ?>"/>
                     </div>
                     </div>
                    </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-md-6">
                <div class="form-group">
                  <label>Diagnóstico</label>
              <input type="text" id="diaConsulta" name="diaConsulta" placeholder="Digite o diagnóstico" class="form-control" style="width: 100%;" /></div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Receita</label>
                  <div class="select2-purple">
                <input type="text" id="recConsulta" name="recConsulta" placeholder="Digite a receita" class="form-control"  />
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                  <label>Sintomas</label>
                  <input type="text" id="sintConsulta" name="sintConsulta" class="form-control select2" 
       value="<?= htmlspecialchars($dadosPaciente['sintomas'] ?? '') ?>"/>
                </div>
                <!-- /.form-group -->
              </div>
            </div>
 </div>
 <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Cadastrar</button>
                     <button type="submit" class="btn btn-primary">Encaminhar</button>
                </div>
          </div>
          <!-- /.card-body -->
             </section>
        </div>

</form>  
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/4.0.9/jquery.inputmask.bundle.min.js"></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"967f01dcbea6619d","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"version":"2025.7.0","token":"2437d112162f4ec4b63c3ca0eb38fb20"}' crossorigin="anonymous"></script>

</body>
</html>
