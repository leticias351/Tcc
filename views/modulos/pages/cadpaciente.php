<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "controllers/paciente.controller.php";
ControllerPaciente::ctrCriarPaciente();
?>
<!DOCTYPE html>
<html>
<head>

</head>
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
            <h1>Cadastro de paciente</h1>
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
                  <label>Nome do Paciente</label>
                <input type="text" id="nomePaciente" name="nomePaciente" placeholder="Digite o Nome do Paciente" class="form-control select2"  style="width: 100%;"/>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>CPF</label>
                    <input type="text" id="cpfPaciente" name="cpfPaciente" placeholder="Digite o CPF" class="form-control" style="width:100%;" data-inputmask="'mask': ['999.999.999-99','999.999.999-99']" />
                        <span id="cpfError" class="invalid-feedback" style="display:none"></span>
                    </div>

                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-md-6">
                <div class="form-group">
                  <label>Documento do sus</label>
                  <input type="text" id="docsusPaciente" name="docsusPaciente" placeholder="Digite o Documento" class="form-control select2"  style="width: 100%;" maxlength="15"/>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Data de Nascimento:</label>

                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                    </div>
                    <input type="text" id="dataNascPaciente" name="dataNascPaciente" class="form-control" data-inputmask="'alias': 'datetime','inputFormat': 'dd/mm/yyyy'" data-mask>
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
                  <label>Sexo</label>
                 <select name="sexoPaciente" class="form-control select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;">
                    <option value="">--Selecione--</option>
                <option value="m">Masculino</option>
                <option value="f">Feminino</option>
                  </select>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-12 col-sm-6">
                <div class="form-group">
                  <label>Telefone</label>
                  <div class="select2-purple">
                <input type="text" id="telPaciente" name="telPaciente" placeholder="Digite o telefone" class="form-control" data-inputmask="'mask': ['(99) 9999-9999', '(99) 99999-9999']" />
                  </div>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
           
              
            <!-- /.row -->
                  <div class="col-12 col-sm-6">
                <div class="form-group">
                  <label>Endereço</label>
                  <div class="select2-purple">
                  <input type="text" id="endPaciente" name="endPaciente" placeholder="Digite o endereço" class="form-control select2"  style="width: 100%;"/>

                  </div>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
            </div>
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
$(document).ready(function() {
  $("[data-inputmask]").inputmask();
});
</script>

<script>

    // Inicialização do Sparkline

    
    // Configuração do jQuery Validation
 
    $('#quickForm').validate({
        rules: {
            nomePaciente: {
                required: true
            },
           cpfPaciente: {
             required: true,
            cpfValido: true
            },
            docsusPaciente: {
                required: true,
                minlength: 15,
                maxlength: 15
            },
            dataNascPaciente: {
                required: true,
                dataNascimentoValida: true
            },
            sexoPaciente: {
                required: true
            },
            telPaciente: {
                required: true
            },
                       endPaciente: {
                required: true
            }
        },
        messages: {
    nomePaciente: "Por favor, insira o nome do paciente",
    cpfPaciente: {
        required: "Por favor, insira o CPF",
        cpfValido: "CPF inválido"
    },
    docsusPaciente: "Por favor, insira o documento do SUS",
    dataNascPaciente: {
        required: "Por favor, insira a data de nascimento",
        dataNascimentoValida: "Data de nascimento inválida"
    },
    sexoPaciente: "Por favor, selecione o sexo",
    telPaciente: "Por favor, insira o telefone",
    endPaciente: "Por favor, insira o endereço"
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

</script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"967f01dcbea6619d","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"version":"2025.7.0","token":"2437d112162f4ec4b63c3ca0eb38fb20"}' crossorigin="anonymous"></script>

</body>
</html>