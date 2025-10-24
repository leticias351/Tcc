<?php
require_once "../controllers/classificacao.controller.php";

$paciente = ControllerClassificacao::ctrProximoPaciente();

header('Content-Type: application/json');
echo json_encode($paciente);
?>