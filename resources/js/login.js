const $ = window.jQuery;

if ($) {
    $(function () {
        const $passwordInput = $("#login-password");
        const $toggleButton = $("#toggle-password");
        const $slashLine = $("#toggle-password-slash");

        if (!$passwordInput.length || !$toggleButton.length) {
            return;
        }

        $toggleButton.on("click", function () {
            const isHidden = $passwordInput.attr("type") === "password";
            $passwordInput.attr("type", isHidden ? "text" : "password");
            if (isHidden) {
                $slashLine.show();
            } else {
                $slashLine.hide();
            }
        });
    });
}
