
<?php

class ControllerClassificacao {
    static public function ctrMostrarPacientesCla() {
        return ModeloClassificacao::mdlMostrarPacientesCla();
    }

    public static function ctrProximoPaciente() {
        return ModelClassificacao::mdlProximoPaciente();
    }
}