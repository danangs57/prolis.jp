import "./../bootstrap";
import { postGetData, toast } from "./util";

/**
 * コンテナを最初に自動調整
 */
export const container_resize = () => {
    if ($(".management_contents").length > 0) {
        $(".management_contents").each(function () {
            const $this = $(this);
            if ($this.hasClass("not_auto_resize")) {
                return;
            }
            const management_height = $this.offset().top + 25;
            $this.css("max-height", `calc(100vh - ${management_height}px)`);
        });
    }

    // .data-grid の処理
    if ($(".data-grid").length > 0) {
        $(".data-grid").each(function () {
            const $this = $(this);
            const data_grid_height = $this.offset().top + 40;
            $this.css("height", `calc(100vh - ${data_grid_height}px)`);
        });
    }
};

/**
 * targetのindexを増やし、DOMをクローンして追加する。
 * is_after_changeがtrueの場合、nameの一番後ろのindexを取得して、そのindexの次のindexに1を足したものをnameにする。
 * is_after_changeがfalseの場合、nameの一番前のindexを取得して、そのindexの次のindexに1を足したものをnameにする。
 */
export const addDom = (element_raw, is_after_change) => {
    const target = $(element_raw).attr("target");
    const visibleTarget = $(target);
    const parent_target = $(element_raw).attr("parent_target");

    let cloned_element;
    let target_dom;
    if (parent_target) {
        target_dom = $(element_raw)
            .closest(parent_target)
            .find(visibleTarget)
            .last();
        cloned_element = target_dom.clone();
    } else {
        target_dom = $(visibleTarget).last();
        cloned_element = target_dom.clone();
    }
    cloned_element.removeClass("d-none");
    cloned_element.find("[name*='[is_enabled]']").val(1);
    cloned_element
        .find("input, select, textarea")
        .each(function (_index, element) {
            const name = $(element).attr("name");
            $(element).val("");
            if (name) {
                const newName = is_after_change
                    ? name.replace(
                          /\[(\d+)\](?!.*\[\d+\])/,
                          (_, p1) => `[${Number(p1) + 1}]`
                      )
                    : name.replace(
                          /\[(\d+)\]/,
                          (_, p1) => `[${Number(p1) + 1}]`
                      );
                $(this).attr("name", newName);
            }
        });
    target_dom.after(cloned_element);
};

$(function () {
    container_resize();
    setTimeout(function () {
        container_resize();
    }, 100);

    $(window).on("resize", function () {
        container_resize();
    });

    /**
     * list内でdelete
     */
    $("body").on("click", ".js_delete_btn", async function () {
        const confirm_message = $(this).attr("confirm_message")
            ? $(this).attr("confirm_message")
            : "削除してよろしいでしょうか？";
        if (!confirm(confirm_message)) {
            return false;
        }
        const res = await postGetData(
            $(this).attr("route"),
            $(this).attr("csrf")
        );
        toast(res.message);
        if (res.result === "success") {
            $(this).closest(".line").fadeOut();
        }
    });

    /**
     * スイッチ
     */
    $("body").on("click", ".switch", function () {
        $(this).toggleClass("checked");
        if (!$(this).find("input").prop("checked")) {
            $(this).find(".check_box").prop("checked", true);
            $(this).closest(".input-form").find("input").val(1);
        } else {
            $(this).find(".check_box").prop("checked", false);
            $(this).closest(".input-form").find("input").val(0);
        }
    });

    /**
     * オーダー切り替えボタンで発火。
     * ボタンを押したカラムで並び替え
     */
    $(document).on("click", ".order-btn", function () {
        const name = $(this).attr("jsOrderName");
        const orderName = $(this).hasClass("ASC") ? "DESC" : "ASC";
        const sortNameTargets = $(
            "input[name='sort[name]'], input[name='staff[sort][name]']"
        );
        const sortOrderTargets = $(
            "input[name='sort[order]'], input[name='staff[sort][order]']"
        );

        if (sortNameTargets.length === 0 || sortOrderTargets.length === 0) {
            return;
        }

        sortNameTargets.val(name);
        sortOrderTargets.val(orderName);
        $("#search-and-order").trigger("submit");
    });

    //最初に並び替え設定
    const firstOrderIn = () => {
        const sortNameInput =
            $("input[name='staff[sort][name]']").length > 0
                ? $("input[name='staff[sort][name]']")
                : $("input[name='sort[name]']");
        if (!sortNameInput.length) {
            return;
        }
        const name = sortNameInput.val();
        if (!name) {
            return;
        }
        const sortOrderInput =
            $("input[name='staff[sort][order]']").length > 0
                ? $("input[name='staff[sort][order]']")
                : $("input[name='sort[order]']");
        const orderName = sortOrderInput.val();

        $(`[jsOrderName='${name}']`).addClass(orderName);
    };

    /**
     * targetのindexを増やし、DOMをクローンして追加する。
     */
    $(document).on("click", ".js-dom-add", function () {
        addDom(this, true);
    });
    /**
     * targetのindexを増やし、DOMをクローンして追加する。
     */
    $(document).on("click", ".js-dom-add-before", function () {
        addDom(this, false);
    });

    /**
     * enable_delete_btnをクリックしたら、そのボタンの親要素を非表示にし、is_enabledを0にする
     */
    $(document).on("click", ".delete_enabled_btn", function () {
        const parent_dom = $(this).parent();
        // parent_dom.hide();
        parent_dom.find("[name*='[is_enabled]']").val(0);
        parent_dom.addClass("d-none");
    });

    /**
     * input_formの画像削除
     */
    $(document).on("click", ".js-delete-file", function () {
        const view_text = $(this).attr("view-text");
        const input_form_dom = $(this).closest(".input-form");
        input_form_dom.find("input").val("");
        input_form_dom.find(".file-img").html(view_text);
        input_form_dom.find(".file-img").css("color", "red");
    });

    firstOrderIn();
});
