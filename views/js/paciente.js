document.addEventListener("DOMContentLoaded", function () {

    // ==============================
    // Exclusão de paciente
    // ==============================
    document.querySelectorAll(".btnExcluirPaciente").forEach(function (botao) {
        botao.addEventListener("click", function () {
            const id = this.getAttribute("idPaciente");
            const nome = this.getAttribute("nome");

            Swal.fire({
                icon: "warning",
                title: "Tem certeza que deseja excluir este paciente?",
                text: `"${nome}" será excluído.`,
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sim, excluir!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "index.php?rota=listapaciente&inativar=" + id;
                }
            });
        });
    });

    // ==============================
    // Validações personalizadas
    // ==============================

    // Validador de CPF
    function validarCPF(cpf) {
        cpf = cpf.replace(/[^\d]+/g, '');
        if (cpf.length !== 11 || /^(\d)\1+$/.test(cpf)) return false;

        let soma = 0;
        for (let i = 0; i < 9; i++) {
            soma += parseInt(cpf.charAt(i)) * (10 - i);
        }
        let resto = (soma * 10) % 11;
        if (resto === 10 || resto === 11) resto = 0;
        if (resto !== parseInt(cpf.charAt(9))) return false;

        soma = 0;
        for (let i = 0; i < 10; i++) {
            soma += parseInt(cpf.charAt(i)) * (11 - i);
        }
        resto = (soma * 10) % 11;
        if (resto === 10 || resto === 11) resto = 0;

        return resto === parseInt(cpf.charAt(10));
    }

    // Validador de Data de Nascimento
    function validarDataNascimento(data) {
        const regex = /^\d{2}\/\d{2}\/\d{4}$/;
        if (!regex.test(data)) return false;

        const partes = data.split('/');
        const dia = parseInt(partes[0], 10);
        const mes = parseInt(partes[1], 10) - 1;
        const ano = parseInt(partes[2], 10);

        const dataObj = new Date(ano, mes, dia);
        const hoje = new Date();

        return dataObj &&
            dataObj.getDate() === dia &&
            dataObj.getMonth() === mes &&
            dataObj.getFullYear() === ano &&
            dataObj <= hoje &&
            ano > 1900;
    }

    // Validador de CNS (Cartão SUS)
    function validarCNS(cns) {
        if (!/^\d{15}$/.test(cns)) return false;

        const primeiroDigito = cns.charAt(0);

        if (['7', '8', '9'].includes(primeiroDigito)) {
            // CNS provisório
            let soma = 0;
            let peso = 15;
            for (let i = 0; i < 15; i++) {
                soma += parseInt(cns.charAt(i), 10) * peso;
                peso--;
            }
            return soma % 11 === 0;
        } else if (['1', '2'].includes(primeiroDigito)) {
            // CNS definitivo (contém CPF válido nos primeiros 11 dígitos)
            let cpf = cns.substring(0, 11);
            if (!validarCPF(cpf)) return false;

            let soma = 0;
            for (let i = 0; i < 15; i++) {
                soma += parseInt(cns.charAt(i), 10) * (15 - i);
            }
            return soma % 11 === 0;
        }

        return false;
    }

    // ==============================
    // Configuração do jQuery Validate
    // ==============================
    $(document).ready(function () {

        // Adiciona métodos personalizados
        $.validator.addMethod("cpfValido", function (value, element) {
            return this.optional(element) || validarCPF(value);
        }, "CPF inválido");

        $.validator.addMethod("dataNascimentoValida", function (value, element) {
            return this.optional(element) || validarDataNascimento(value);
        }, "Data de nascimento inválida");

        $.validator.addMethod("cnsValido", function (value, element) {
            return this.optional(element) || validarCNS(value);
        }, "Documento do SUS inválido");

        // Inicializa InputMask
        $("[data-inputmask]").inputmask();

        // Validação do formulário
        $('#quickForm').validate({
            rules: {
                nomePaciente: { required: true },
                cpfPaciente: { required: true, cpfValido: true },
                docsusPaciente: { required: true, minlength: 15, maxlength: 15, cnsValido: true },
                dataNascPaciente: { required: true, dataNascimentoValida: true },
                sexoPaciente: { required: true },
                telPaciente: { required: true },
                endPaciente: { required: true }
            },
            messages: {
                nomePaciente: "Por favor, insira o nome do paciente",
                cpfPaciente: {
                    required: "Por favor, insira o CPF",
                    cpfValido: "CPF inválido"
                },
                docsusPaciente: {
                    required: "Por favor, insira o documento do SUS",
                    minlength: "O documento do SUS deve ter 15 dígitos",
                    maxlength: "O documento do SUS deve ter 15 dígitos",
                    cnsValido: "Documento do SUS inválido"
                },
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
            highlight: function (element) { $(element).addClass('is-invalid'); },
            unhighlight: function (element) { $(element).removeClass('is-invalid'); }
        });

    });

});
