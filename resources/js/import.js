import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    const $drop_area = $(".drop_area");
    const $input_file = $("input[name='import_file']");

    $drop_area.on("dragover", function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css("background-color", "#f0f0f0");
    });

    $drop_area.on("dragleave", function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css("background-color", "");
    });

    $drop_area.on("drop", function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css("background-color", "");

        const dropped_files = e.originalEvent.dataTransfer.files;

        if (dropped_files.length > 0) {
            // DataTransferを使ってinputにセットする
            const data_transfer = new DataTransfer();
            data_transfer.items.add(dropped_files[0]);
            $input_file[0].files = data_transfer.files;
            $(".file_name").text(dropped_files[0].name);
            $(".file_name").show();
        }
    });
});
function containsPrivateUseChar(str) {
    for (const char of str) {
        const code = char.codePointAt(0);
        if (
            (code >= 0xe000 && code <= 0xf8ff) || // BMP私用領域
            (code >= 0xf0000 && code <= 0xffffd) || // 補助平面私用領域
            (code >= 0x100000 && code <= 0x10fffd)
        ) {
            return true;
        }
    }
    return false;
}
$(function () {
    const $building_import_result = $(".building_import_result");
    let is_first_result = true;
    const import_check = () => {
        if ($building_import_result.length === 0) return;
        const building_name = $building_import_result
            .find('input[name="building[name]"]')
            .val();
        let room_numbers = [];
        let error_count = 0;
        let register_count = 0;
        $($building_import_result.find(".line").get().reverse()).each(function (
            _index,
            line
        ) {
            let is_warning = false;
            let error_messages = [];
            let is_first_checked = [];

            //物件名
            $(line)
                .find("input")
                .each(function (index, target_input) {
                    const check_type = $(target_input).attr("check_type");
                    if (!check_type) return;

                    let input_warning_error = [];
                    if (containsPrivateUseChar($(target_input).val())) {
                        input_warning_error.push("特殊文字が含まれています");
                    }
                    if (check_type.includes("room_number")) {
                        if (room_numbers.includes($(target_input).val())) {
                            is_first_checked.push("部屋番号が重複しています");
                            input_warning_error.push(
                                "部屋番号が重複しています"
                            );
                        }
                        room_numbers.push($(target_input).val());
                    }
                    if (check_type.includes("building_name")) {
                        if (building_name !== $(target_input).val()) {
                            error_messages.push("物件名が違います");
                            input_warning_error.push("物件名が違います");
                        }
                    }

                    if (check_type.includes("is_required")) {
                        if ($(target_input).val() === "") {
                            error_messages.push("必須項目を入力してください");
                            input_warning_error.push("必須項目です");
                        }
                    }
                    if (check_type.includes("is_number_only")) {
                        if (!/^[\d\-]+$/.test($(target_input).val())) {
                            input_warning_error.push(
                                "数字とハイフンのみ入力してください"
                            );
                        }
                    }
                    if (check_type.includes("is_string_only")) {
                        if (
                            !/^[\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FFF\s]+$/.test(
                                $(target_input).val()
                            )
                        ) {
                            input_warning_error.push(
                                "ひらがな・カタカナ・漢字・空白のみ入力してください"
                            );
                        }
                    }

                    if (check_type.includes("is_postal_code")) {
                        if (!/^\d{3}-\d{4}$/.test($(target_input).val())) {
                            input_warning_error.push(
                                "7桁でハイフンありの形式（例：123-4567）に修正してください"
                            );
                        }
                    }

                    if (input_warning_error.length > 0) {
                        $(target_input).addClass("warning_input");
                        $(target_input).attr(
                            "tips",
                            input_warning_error.join("\n")
                        );
                    } else {
                        $(target_input).removeClass("warning_input");
                        $(target_input).removeAttr("tips");
                        $(target_input).removeAttr("tips");
                    }
                });
            const $register = $(line)
                .closest(".line")
                .find("input[name*=is_register]");

            if (error_messages.length > 0) {
                $register.prop("checked", false);
                $register.prop("readonly", true);
                $register.prop("disabled", true);
                $register.closest("p").attr("tips", error_messages.join("\n"));
            } else {
                if (!$register.hasClass("all_ready_checked")) {
                    $register.prop("checked", true);
                }
                $register.prop("readonly", false);
                $register.prop("disabled", false);
                $register.closest("p").removeAttr("tips");
            }
            if (
                !$register.hasClass("all_ready_checked") &&
                is_first_checked.length > 0
            ) {
                $register.prop("checked", false);
            }
            if (is_first_checked.length > 0 || error_messages.length > 0) {
                error_count++;
            } else {
                register_count++;
            }
            $register.addClass("all_ready_checked");
        });
        if (is_first_result) {
            $(".import_result_count .register_count").text(register_count);
            $(".import_result_count .error_count").text(error_count);
            is_first_result = false;
        }
    };
    import_check();
    tippy_applies();
    $(document).on("change", ".building_import_result input", function () {
        import_check();
        tippy_applies();
    });
});
