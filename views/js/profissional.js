$(document).ready(function () {

    function aplicarMascaraDocumento(tipo) {
        const $doc = $('#docp');
        const valorAtual = $doc.val();
        $doc.inputmask('remove');

        if (tipo === 'med') {
            $doc.inputmask("CRM/[AA] 999999", {
                definitions: { 'A': { validator: "[A-Za-z]", casing: "upper" } },
                placeholder: "CRM/UF 123456"
            });
        } else if (tipo === 'enf') {
            $doc.inputmask("Coren-[AA]-999999", {
                definitions: { 'A': { validator: "[A-Za-z]", casing: "upper" } },
                placeholder: "Coren-UF-123456"
            });
        } else if (tipo === 'adm' || tipo === 'rec') {
            $doc.inputmask("999.999.999-99", { placeholder: "_" });
        }

        $doc.val(valorAtual);
    }

    function validarCPF(cpf) {
        cpf = cpf.replace(/[^\d]+/g, '');
        if (cpf.length !== 11 || /^(\d)\1+$/.test(cpf)) return false;
        let soma = 0;
        for (let i = 0; i < 9; i++) soma += parseInt(cpf.charAt(i)) * (10 - i);
        let resto = 11 - (soma % 11);
        if (resto >= 10) resto = 0;
        if (resto !== parseInt(cpf.charAt(9))) return false;
        soma = 0;
        for (let i = 0; i < 10; i++) soma += parseInt(cpf.charAt(i)) * (11 - i);
        resto = 11 - (soma % 11);
        if (resto >= 10) resto = 0;
        return resto === parseInt(cpf.charAt(10));
    }

    // Aplica máscara ao mudar tipo
    $('#tipoProfissional').on('change', function () {
        aplicarMascaraDocumento($(this).val());
        $('#docp').removeClass('is-invalid');
        $('#docError').text('');
    });

    // Aplica máscara ao carregar a página
    const tipoInicial = $('#tipoProfissional').val();
    if (tipoInicial) aplicarMascaraDocumento(tipoInicial);

    // Método CPF personalizado
    $.validator.addMethod("cpfValido", function (value, element) {
        const tipo = $('#tipoProfissional').val();
        if (tipo === 'adm' || tipo === 'rec') {
            return validarCPF(value);
        }
        return true;
    }, "CPF inválido");

    // Validação do formulário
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

});
