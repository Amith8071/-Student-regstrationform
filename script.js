$(function () {
    var $form = $("#registrationForm");

    $form.on("submit", function (event) {
        var form = this;

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        var $button = $("#submitBtn");
        $button.prop("disabled", true).find("span").text("Submitting...");
    });

    $("#printBtn").on("click", function () {
        window.print();
    });
});
