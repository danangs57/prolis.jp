import "./../bootstrap";
import "material-icons/iconfont/material-icons.css";
$(function () {
    const text_return = function (type) {
        let value;
        switch (type) {
            case "text":
                value =
                    "テスト文字列" +
                    Math.random().toString(36).substring(2, 7) +
                    " #デバッグ用!" +
                    "$%&'()0={},.";
                break;
            case "number":
                value = Math.floor(Math.random() * 100) + 1; // 1から100の範囲
                break;
            case "email":
                value =
                    "test" +
                    Math.random().toString(36).substring(2, 5) +
                    "@example.com" +
                    "-debug";
                break;
            case "textarea":
                value =
                    "メモ: " +
                    Math.random().toString(36).substring(2, 15) +
                    " #デバッグ用!" +
                    "$%&'()0={},." +
                    "\n追加情報: " +
                    Math.random().toString(36).substring(2, 15) +
                    " #デバッグ用!";
                break;
            default:
                value =
                    "デフォルト値" +
                    Math.random().toString(36).substring(2, 5) +
                    " #デバッグ用!" +
                    "$%&'()0={},.";
                Math.random().toString(36).substring(2, 5);
        }
        return value;
    };
    $("body").on("click", ".js-insert-all-value", async function () {
        const inputs = $(
            ".management_contents input, .management_contents textarea"
        );
        inputs.each(function () {
            const type = $(this).is("textarea")
                ? "textarea"
                : $(this).attr("type");
            $(this).val(text_return(type));
        });
        const selects = $(".management_contents select");
        selects.each(function () {
            $(this).val(1);
        });
    });
    $("body").on("click", ".js-insert-min-value", async function () {
        const inputs = $(
            ".management_contents input, .management_contents textarea"
        );
        inputs.each(function () {
            const type = $(this).is("textarea")
                ? "textarea"
                : $(this).attr("type");
            const isRequired = $(this).prop("required");
            $(this).val(isRequired ? text_return(type) : "");
        });
    });
    $("body").on("click", ".js-insert-disable-none-value", async function () {
        const doms = $(
            ".management_contents input, .management_contents textarea, .management_contents select"
        );
        doms.each(function () {
            $(this).prop("required", false);
            $(this).prop("readonly", false);
            $(this).prop("disabled", false);
        });
    });
    $("body").on("click", ".js-insert-delete-value", async function () {
        const doms = $(
            ".management_contents input, .management_contents textarea, .management_contents select"
        );
        doms.each(function () {
            $(this).val("");
        });
    });
});
