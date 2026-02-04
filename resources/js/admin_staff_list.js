const initStaffVisibilityFilter = () => {
    if (window.__staffVisibilityFilterInitialized) {
        return;
    }

    const form = document.getElementById("search-and-order");
    if (!form) {
        return;
    }

    const hiddenInput = form.querySelector("#staff-show-hidden-input");
    const toggleButtons = Array.from(
        form.querySelectorAll("[data-staff-show-hidden]")
    );

    if (!hiddenInput || toggleButtons.length === 0) {
        return;
    }

    window.__staffVisibilityFilterInitialized = true;

    toggleButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const attrValue = button.getAttribute("data-staff-show-hidden");
            if (attrValue === null) {
                return;
            }
            hiddenInput.value = attrValue;
            form.submit();
        });
    });
};

const initAdminHideModal = () => {
    if (window.__adminHideModalInitialized) {
        return;
    }

    const triggers = Array.from(
        document.querySelectorAll("[data-admin-hide-trigger]")
    );
    if (!triggers.length) {
        return;
    }

    const modal = document.getElementById("custom-confirm");
    const confirmContent = modal
        ? modal.querySelector(".custom-confirm-content")
        : null;
    const confirmMessage = document.getElementById("confirm-message");
    const confirmWarning = document.getElementById("confirm-warning");
    const confirmYes = modal ? modal.querySelector(".confirm-yes") : null;
    const confirmNo = modal ? modal.querySelector(".confirm-no") : null;
    const form = document.getElementById("admin-hide-form");
    const passwordInput = document.getElementById("admin-hide-password");
    const actionInput = document.getElementById("admin-hide-action");

    if (
        !modal ||
        !confirmContent ||
        !confirmMessage ||
        !confirmWarning ||
        !confirmYes ||
        !confirmNo ||
        !form ||
        !passwordInput ||
        !actionInput
    ) {
        return;
    }

    window.__adminHideModalInitialized = true;

    const passwordField = document.createElement("input");
    passwordField.type = "password";
    passwordField.autocomplete = "current-password";
    passwordField.id = "admin-hide-password-modal";
    passwordField.style.width = "100%";
    passwordField.style.padding = "8px";
    passwordField.style.border = "1px solid #d1d5db";
    passwordField.style.borderRadius = "4px";
    passwordField.style.boxSizing = "border-box";

    const passwordLabel = document.createElement("label");
    passwordLabel.htmlFor = "admin-hide-password-modal";
    passwordLabel.textContent = "スタッフパスワード";
    passwordLabel.style.display = "block";
    passwordLabel.style.fontSize = "12px";
    passwordLabel.style.marginBottom = "6px";

    const passwordWrapper = document.createElement("div");
    passwordWrapper.style.marginTop = "15px";
    passwordWrapper.appendChild(passwordLabel);
    passwordWrapper.appendChild(passwordField);

    let currentAction = null;

    const resetModal = () => {
        modal.style.display = "none";
        confirmMessage.textContent = "";
        confirmWarning.textContent = "";
        passwordField.value = "";
        currentAction = null;
        if (passwordWrapper.parentElement) {
            passwordWrapper.parentElement.removeChild(passwordWrapper);
        }
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            const actionUrl = trigger.getAttribute("data-admin-hide-action");
            if (!actionUrl) {
                return;
            }

            currentAction = {
                actionUrl,
                mode: trigger.getAttribute("data-admin-hide-mode") || "hide",
                confirmMessage:
                    trigger.getAttribute("data-confirm-message") ||
                    "このスタッフを非表示にします。よろしいですか？",
                confirmWarning:
                    trigger.getAttribute("data-confirm-warning") ||
                    "パスワードを入力してください。",
            };

            const buttonArea = confirmContent.querySelector(".confirm-btn-area");
            if (buttonArea && !passwordWrapper.parentElement) {
                confirmContent.insertBefore(passwordWrapper, buttonArea);
            }

            confirmMessage.textContent = currentAction.confirmMessage;
            confirmWarning.textContent = currentAction.confirmWarning;
            passwordField.value = "";
            modal.style.display = "block";
            window.setTimeout(() => passwordField.focus(), 0);
        });
    });

    confirmYes.addEventListener("click", (event) => {
        if (!currentAction) {
            return;
        }
        event.preventDefault();

        const password = passwordField.value;
        if (!password) {
            confirmWarning.textContent = "パスワードを入力してください。";
            passwordField.focus();
            return;
        }

        form.setAttribute("action", currentAction.actionUrl);
        passwordInput.value = password;
        actionInput.value = currentAction.mode;

        resetModal();
        form.submit();
    });

    confirmNo.addEventListener("click", (event) => {
        if (!currentAction) {
            return;
        }
        event.preventDefault();
        resetModal();
    });

    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            resetModal();
        }
    });
};

document.addEventListener("DOMContentLoaded", () => {
    initStaffVisibilityFilter();
    initAdminHideModal();
});
