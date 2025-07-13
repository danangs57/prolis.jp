import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    /**
     * ステータス変更
     */
    $(".building_room_status_change").on("click", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const status_type_id = $('[name="_status_type_id"]').val();
        const res = await postGetData(route, csrf_token, { status_type_id });
        if (res.status === "success") {
            toast(res.message);
            $(".memo-list").prepend(res.view);
        } else {
            toast(res.message);
        }
    });

    /**
     * 一覧でのステータス変更
     */
    $(".list_status_change").on("change", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const status_type_id = $(this).val();
        const res = await postGetData(route, csrf_token, { status_type_id });
        if (res.status === "success") {
            toast(res.message);
            $(this).closest(".line").removeClass("reminder");
            $(this).closest(".line").addClass(res.bg_class);
        } else {
            toast(res.message);
        }
    });

    /**
     * リマインドボタン
     */
    $(".reminder_check").on("click", async function () {
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const res = await postGetData(route, csrf_token);
        if (res.status === "success") {
            toast(res.message);
            $(this).html(res.view);
            $(this).closest(".line").toggleClass("reminder");
        } else {
            toast(res.message);
        }
    });

    let typing_timer;

    $(document).on("input", ".memo-item-in textarea", function () {
        clearTimeout(typing_timer);
        const $this = $(this);
        typing_timer = setTimeout(() => {
            save_memo($this);
        }, 500); // 500ms止まったら発火
    });

    $(document).on("change", ".memo-item-in select", function () {
        const $this = $(this);
        save_memo($this);
    });

    async function save_memo($target) {
        const $memo_dom = $target.closest(".memo-item");
        const save_route = $memo_dom.attr("save_route");
        const csrf_token = $memo_dom.attr("csrf_token");
        const status_type_id = $memo_dom.find("[name='_status_type_id']").val();
        const phone_support_human_type_id = $memo_dom
            .find("[name='_phone_support_human_type_id']")
            .val();
        const memo_content = $memo_dom.find("[name='_memo_content']").val();

        const res = await postGetData(save_route, csrf_token, {
            status_type_id,
            phone_support_human_type_id,
            memo_content,
        });

        if (res.status === "success") {
            toast(res.message);
        } else {
            toast(res.message);
        }
    }
    /**
     * メモ保存ボタン
     */
    $(document).on("click", ".memo_save_btn", async function () {
        const memo_dom = $(this).closest(".memo-item");
        const save_route = memo_dom.attr("save_route");
        const csrf_token = memo_dom.attr("csrf_token");
        const status_type_id = memo_dom.find("[name='_status_type_id']").val();
        const phone_support_human_type_id = memo_dom
            .find("[name='_phone_support_human_type_id']")
            .val();
        const memo_content = memo_dom.find("[name='_memo_content']").val();
        const res = await postGetData(save_route, csrf_token, {
            status_type_id,
            phone_support_human_type_id,
            memo_content,
        });
        if (res.status === "success") {
            toast(res.message);
        } else {
            toast(res.message);
        }
    });

    /**
     * メモ削除ボタン
     */
    $(document).on("click", ".memo_delete_btn", async function () {
        if (!confirm("メモを削除しますか？")) {
            return;
        }
        const memo_dom = $(this).closest(".memo-item");
        const delete_route = memo_dom.attr("delete_route");
        const csrf_token = memo_dom.attr("csrf_token");
        const res = await postGetData(delete_route, csrf_token);
        if (res.status === "success") {
            memo_dom.remove();
            toast(res.message);
        } else {
            toast(res.message);
        }
    });

    /**
     * メモ作成ボタン
     */
    $(".memo_create_btn").on("click", async function () {
        const memo_dom = $(this).closest(".memo-item");
        const create_route = memo_dom.attr("create_route");
        const csrf_token = memo_dom.attr("csrf_token");
        const res = await postGetData(create_route, csrf_token);
        if (res.status === "success") {
            $(".memo-list").prepend(res.view);
            memo_dom.find("select").val("");
            memo_dom.find("textarea").val("");
            toast(res.message);
        } else {
            toast(res.message);
        }
    });

    $(document).on(
        "change",
        "[name*='building_start_year'],[name*='building_end_year']",
        function () {
            const building_start_year = $(
                "[name*='building_start_year']"
            ).val();
            const building_end_year = $("[name*='building_end_year']").val();
            if (building_end_year && building_start_year > building_end_year) {
                $(".building-year-warning").show();
                $(".building-year-warning").text(
                    "築年数（開始）は築年数（終了）より小さい値にしてください。"
                );
                $(this).closest("form").find("button").prop("disabled", true);
                $(this)
                    .closest("form")
                    .find("button")
                    .css("background-color", "#ccc");
            } else {
                $(".building-year-warning").hide();
                $(this).closest("form").find("button").prop("disabled", false);
                $(this)
                    .closest("form")
                    .find("button")
                    .css("background-color", "");
            }
        }
    );
    $(document).on("click", ".list_memo_create_btn", async function () {
        const memo_content = $(this).closest(".line").find("input").val();
        if (!memo_content) {
            toast(
                "対応記録を作成するためには、対応記録の内容を入力してください。"
            );
            return;
        }
        const route = $(this).attr("route");
        const csrf_token = $(this).attr("csrf_token");
        const param = {
            memo_content,
        };
        const res = await postGetData(route, csrf_token, param);
        if (res.status === "success") {
            toast(res.message);
            $(this).closest(".line").find("input").val("");
        } else {
            toast(res.message);
        }
    });
});
