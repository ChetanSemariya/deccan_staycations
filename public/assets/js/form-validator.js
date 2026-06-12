$(document).ready(function () {
    $.validator.addMethod("lettersOnly", function (value, element) {
        return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
    }, "Only letters are allowed");

    window.initFormValidation = function (formId = "#validate-form", submitFormId = "#main") {
        $(formId).validate({
            ignore: ".note-editor *",
            rules: {
                title: {
                    required: true,
                    minlength: 3,
                    lettersOnly: true
                },
                description: {
                    required: true,
                    minlength: 10
                }
            },
            messages: {
                title: {
                    required: "Title is required",
                    minlength: "Title must be at least 3 characters long",
                    lettersOnly: "Title can only contain letters"
                },
                description: {
                    required: "Description is required",
                    minlength: "Description must be at least 10 characters long"
                }
            },
            errorElement: "div",
            errorPlacement: function (error, element) {
                error.addClass("invalid-feedback");
                element.closest(".form-group").append(error);
            },
            highlight: function (element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function (element) {
                $(element).removeClass("is-invalid");
            }
        });
        
        $(submitFormId).submit(function (event) {
            if (!$(this).valid()) {
                event.preventDefault();
            }
        });
    };
});
