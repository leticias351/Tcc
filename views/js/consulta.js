$(document).ready(function() {
$('#quickForm').validate({
        rules: {
            diaConsulta: {
                required: true
            },
            recConsulta: {
                required: true
            }
        },
        messages: {
            diaConsulta: "Por favor, insira o diagnóstico",
            recConsulta: "Por favor, insira a receita"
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