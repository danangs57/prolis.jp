import "../bootstrap";
import { postGetData, toast } from "./util";
const getAll = async () => {
    const csrfToken = $("#file-container").attr("csrf");
    const route = $("#file-container").attr("route");
    const param = {
        name: $("[name=_search_file_name]").val() ?? null,
        type_id: $("[name=_search_file_type_id]").val() ?? null,
        display_type_id: $("[name=_search_file_display_type_id]").val() ?? null,
        is_hide: $("[name=is_hide]").val() ?? null,
    };
    const files = await postGetData(route, csrfToken, param);
    $(".file-all-area").html(files);
};

/**
 * ファイル画面閉じる
 */
window.closeFileWindow = async () => {
    $("#file-container").fadeOut(300);
    $(".file-input-select").removeClass("file-input-select");
};

$(function () {
    /**
     * ファイル画面開く
     */
    $(".js-file-window-open").on("click", function () {
        $("#file-container").fadeIn(300);
        $(this).addClass("file-input-select");
        getAll();
    });

    /**
     * ファイルを押したら選択状態に
     */
    window.select_file = async (element) => {
        const csrf_token = $(element).attr("csrf");
        const route = $(element).attr("route");
        const is_select = $(element).hasClass("select");
        const file_id = $(element).attr("file-id");
        const name = $(element).attr("name");
        const path = $(element).attr("path");
        $(".line-file-in.select").removeClass("select");
        $(element).addClass("select");

        //選択状態でなおかつ、ポップアップなら、値を入れて閉じる
        if (is_select && $("div").hasClass("file-input-select")) {
            $(".file-input-select input").val(file_id);
            $(".file-input-select .file-title").text(name);
            $(".file-input-select .file-img img").attr("src", path);
            closeFileWindow();
        }

        if (!is_select) {
            const file = await postGetData(route, csrf_token);
            $(".file-detail").html(file);
        }
    };
    $("#file-container").on("click", function (event) {
        event.stopPropagation();
        closeFileWindow();
    });
});

/**
 * ファイル情報を編集
 */
window.editFile = async (fileId) => {
    const memo = $(".file-detail").find("[name=memo]").val();
    const slug = $(".file-detail").find("[name=slug]").val();
    const is_hide = $(".file-detail").find("[name=is_hide]").val();
    const display_type_id = $(".file-detail")
        .find("[name=display_type_id]")
        .val();
    const type_id = $(".file-detail").find("[name=type_id]").val();
    const name = $(".file-detail").find("[name=name]").val();
    const param = {
        fileId,
        memo,
        type_id,
        display_type_id,
        slug,
        name,
        is_hide,
    };
    const file = await postGetData(
        `/management/file/api/edit/${fileId}`,
        csrfToken,
        param
    );
    toast("編集しました");
};
/**
 * ファイル新規登録
 */
window.file_upload = async (element) => {
    $("#loading").show();
    const csrfToken = $("#file-container").attr("csrf");
    const file = element.files[0];
    const route = $(element).attr("route");
    const param = { file };
    const result = await postGetData(route, csrfToken, param);

    if (result.error) {
        toast(result.error);
    } else {
        toast("ファイルをアップロードしました");
        $(".file-detail").html(result.file);
    }
    $("#loading").hide();
    $(element).val("");
    getAll();
};

/**
 * ファイル新規登録
 */
window.fileSearch = async () => {
    getAll();
};
