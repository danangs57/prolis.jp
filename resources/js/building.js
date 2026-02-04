$(function () {
    const $trigger = $("[data-building-delete-trigger]");
    if (!$trigger.length) {
        return;
    }
    const $confirmModal = $("#custom-confirm");
    const $confirmContent = $confirmModal.find(".custom-confirm-content");
    const $confirmMessage = $("#confirm-message");
    const $confirmWarning = $("#confirm-warning");
    const $confirmYes = $confirmModal.find(".confirm-yes");
    const $confirmNo = $confirmModal.find(".confirm-no");
    const $deleteForm = $("#building-delete-form");
    const $deletePasswordInput = $("#building-delete-password");

    if (
        !$confirmModal.length ||
        !$confirmContent.length ||
        !$confirmMessage.length ||
        !$confirmWarning.length ||
        !$confirmYes.length ||
        !$confirmNo.length ||
        !$deleteForm.length ||
        !$deletePasswordInput.length
    ) {
        return;
    }

    const $passwordField = $("<input>", {
        type: "password",
        autocomplete: "current-password",
        id: "building-delete-password-modal",
    }).css({
        width: "100%",
        padding: "8px",
        border: "1px solid #d1d5db",
        borderRadius: "4px",
        boxSizing: "border-box",
    });

    const $passwordLabel = $("<label>", {
        for: "building-delete-password-modal",
        text: "スタッフパスワード",
    }).css({
        display: "block",
        fontSize: "12px",
        marginBottom: "6px",
    });

    const $passwordWrapper = $("<div>")
        .css("margin-top", "15px")
        .append($passwordLabel, $passwordField);

    const resetModal = () => {
        $confirmModal.hide();
        $confirmMessage.text("");
        $confirmWarning.text("");
        $passwordField.val("");
        if ($passwordWrapper.parent().length) {
            $passwordWrapper.detach();
        }
    };

    $(document).on("click", "[data-building-delete-trigger]", function (event) {
        event.preventDefault();
        const $buttonArea = $confirmContent.find(".confirm-btn-area");
        if ($buttonArea.length && !$passwordWrapper.parent().length) {
            $passwordWrapper.insertBefore($buttonArea);
        }

        const confirmMessage =
            $(this).data("confirm-message") ||
            "この物件を削除します。よろしいですか？";
        const confirmWarning =
            $(this).data("confirm-warning") ||
            "削除するにはパスワードを入力してください。";

        $confirmMessage.text(confirmMessage);
        $confirmWarning.text(confirmWarning);

        $confirmModal.show();
        $passwordField.trigger("focus");
    });

    $confirmYes
        .off("click.buildingDelete")
        .on("click.buildingDelete", function (event) {
            event.preventDefault();
            const password = $passwordField.val();
            if (!password) {
                $confirmWarning.text("パスワードを入力してください。");
                $passwordField.trigger("focus");
                return;
            }

            $deletePasswordInput.val(password);
            resetModal();
            $deleteForm.trigger("submit");
        });

    $confirmNo
        .off("click.buildingDelete")
        .on("click.buildingDelete", function (event) {
            event.preventDefault();
            resetModal();
        });

    $confirmModal
        .off("click.buildingDelete")
        .on("click.buildingDelete", function (event) {
            if (event.target === this) {
                resetModal();
            }
        });
});
