import "./../bootstrap";
import { container_resize } from "./management";

/**
 * サーバーから情報を取得してくる
 */
export const getData = (url, param = null) => {
    return new Promise((resolve) => {
        if (param) {
            $.get(`${url}${param}`).done(function (value) {
                resolve(value);
            });
        } else {
            $.get(`${url}`).done(function (value) {
                resolve(value);
            });
        }
    });
};

/**
 * POST_サーバーから情報を取得してくる
 */
export const postGetData = (url, csrfToken, param = {}) => {
    return new Promise((resolve) => {
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        });
        const form = new FormData();
        $.each(param, function (key, value) {
            form.append(key, value);
        });
        $.ajax({
            data: form,
            type: "post",
            url: url,
            cache: false,
            contentType: false,
            processData: false,
        }).then(function (data) {
            resolve(data);
        });
    });
};
export const toast = (text = "エラーが発生しました") => {
    $("#head-toast").text(text);
    $("#head-toast").show();
    setTimeout(function () {
        $("#head-toast").fadeOut();
    }, 2000);
};

/**
 *
 * 指定の名前のバリューを配列にして全て渡す
 */
export const value_get_all = (name) => {
    let values = [];
    $(name).each(function () {
        if ($(this).val()) values.push($(this).val());
    });
    return values;
};

/**
 * クリックした値に対応したDomが開く
 * @param {any} element
 * @param {string} name
 * @param {string} value
 * @param {string} type
 * @param {string} viewType
 */
window.changeToggle = (
    element,
    name,
    value,
    type = "single",
    viewType = null
) => {
    const doms = $(`[jsToggleName='${name}']`);
    const selectDom = $(`[jsToggleName='${name}'][jsToggleValue='${value}']`);
    if (type === "single") {
        $(`[jsToggleName='${name}'][jsToggleValue]`).hide();
        $(`[jsToggleTarget='${name}']`).removeClass("select");
        $(`[jsToggleTarget='${name}'][data-default-select]`).removeAttr(
            "data-default-select"
        );
        $(element).addClass("select");
    } else {
        $(element).toggleClass("select");
    }
    //ViewTypeによって、表示の切り替え方を変更
    if (viewType === "slide") {
        //transitionがあると２重にアニメーションがかかるので削除
        const transition = $(selectDom).css("transition");
        $(selectDom).css("transition", "none");
        $(selectDom).slideToggle(300, function () {
            if (transition) $(selectDom).css("transition", transition);
        });
    } else {
        $(selectDom).toggle();
    }
    container_resize();
};

window.slideToggle = (element) => {
    const target = $(element).attr("target");
    $(target).slideToggle(300, function () {
        container_resize();
    });
};

$(function () {
    /**
     * list内でinputなどを修正
     */
    $("body").on("click", ".js-slide-toggle", async function () {
        const target = $(this).attr("target");
        $(target).slideToggle(300, function () {
            container_resize();
        });
        $(this).blur();
    });

    $("body").on("input change", ".clone_same_name", function () {
        const name = $(this).attr("name");
        if (!name) {
            return;
        }
        const value = $(this).val();
        $(".clone_same_name").each((_, element) => {
            if (element === this) {
                return;
            }
            if ($(element).attr("name") === name) {
                if (element.tagName === "SELECT") {
                    // For select, also trigger change in case it is necessary
                    $(element).val(value).trigger("change");
                } else {
                    $(element).val(value);
                }
            }
        });
    });

    $(".clone_same_name").trigger("change");

    /**
     * 全てのチェックボックスを選択
     */
    $("body").on("change", ".js-select-all-checkbox", async function () {
        const target = $(this).attr("target");
        const is_checked = $(this).prop("checked");
        $(target).prop("checked", is_checked);
    });

    /**
     * 全てのチェックボックスを選択があった場合、対象のチェックボックスを押した場合、全てチェックが入っていなければ、全てをチェックのチェックボックスを外す
     */
    $("body").on("change", ".js-select-checkbox", async function () {
        const target = $(this).attr("target");
        const name = $(this).attr("name");
        const is_all_checked =
            $(`[name='${name}']`).length ===
            $(`[name='${name}']`).filter(":checked").length;
        $(target).prop("checked", is_all_checked);
    });
});
$(function () {
    const referrer = document.referrer;
    const currentHost = location.host;

    // 直前ページのドメインが現在と同じかチェック
    const isSameDomain = referrer && new URL(referrer).host === currentHost;

    if (!isSameDomain) {
        // 異なるドメイン or リファラなし → 無効化
        $(".history-back").addClass("disabled").css({
            "pointer-events": "none",
            opacity: "0.5",
            cursor: "not-allowed",
        });
    } else {
        // 同一ドメイン → 戻る処理を有効に
        $(".history-back").on("click", function (e) {
            e.preventDefault();
            history.back();
        });
    }

    $(".first-click").each(function () {
        $(this).trigger("click");
    });
});
