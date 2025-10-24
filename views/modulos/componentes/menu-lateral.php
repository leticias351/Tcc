<?php
if (!isset($_SESSION)) {
    session_start();
}
$tipo = $_SESSION["tipo"] ?? '';
$nome = $_SESSION["nome"] ?? '';
$profissao = '';

switch ($tipo) {
    case 'adm':
        $profissao = 'Administrador';
        break;
    case 'rec':
        $profissao = 'Recepcionista';
        break;
    case 'enf':
        $profissao = 'Enfermeiro(a)';
        break;
    case 'med':
        $profissao = 'Médico(a)';
        break;
   
}
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Logo -->
    <a href="inicio" class="brand-link d-flex align-items-center">
        <img src="views/img/template/icone-branco.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
        <span class="brand-text font-weight-bold ml-2">Hospital</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Painel do usuário -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
  <div class="info">
    <a href="#" class="d-block">
      <strong><?php echo $_SESSION["nome"]; ?></strong><br>
      <small class="text-muted">
        <?php 
          switch ($_SESSION["tipo"]) {
            case 'adm': echo "Administrador(a)"; break;
            case 'rec': echo "Recepcionista"; break;
            case 'enf': echo "Enfermeiro(a)"; break;
            case 'med': echo "Médico(a)"; break;
           
          }
        ?>
      </small>
    </a>
  </div>
</div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <?php if (in_array($tipo, ["adm", "rec", "enf", "med"])): ?>
                <!-- PACIENTE -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Paciente<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <?php if (in_array($tipo, ["adm", "rec"])): ?>
                            <li class="nav-item">
                                <a href="cadpaciente" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Cadastro de Paciente</p>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (in_array($tipo, ["adm", "enf"])): ?>
                            <li class="nav-item">
                                <a href="listapaciente" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista de Paciente</p>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (in_array($tipo, ["adm", "med"])): ?>
                            <li class="nav-item">
                                <a href="listapacienteCla" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Lista de Paciente Classificados</p>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (in_array($tipo, ["adm", "med"])): ?>
                            <li class="nav-item">
                                <a href="cadconsulta" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Cadastro de Consulta</p>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (in_array($tipo, ["adm", "med"])): ?>
                <!-- SINTOMAS -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="fas fa-notes-medical nav-icon"></i>
                        <p>Sintomas<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="cadsintomas" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cadastro de Sintomas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="sintomas" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Lista de Sintomas</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if ($tipo === "adm"): ?>
                <!-- PROFISSIONAIS -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Profissionais<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="cadprofissional" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cadastro de Profissional</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="cadmedico" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cadastro de Medico</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="usuario" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Lista de Profissionais</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>
</aside>
