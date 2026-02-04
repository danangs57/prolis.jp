import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    const $drop_area = $(".drop_area");
    const $input_files = $("input[name='import_files[]']");
    const $folder_name_input = $("input[name='import_folder_name']");
    const $file_name = $(".file_name");
    const allowedExtensions = ["pdf", "csv", "xlsx", "xls"];

    const $import_container = $(".building-import-result-container");
    if ($import_container.length > 0) {
        $import_container.on("keydown", "input,select", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
            }
        });
    }
    const isAllowedFile = (file) => {
        if (!file || !file.name) return false;
        const ext = file.name.split(".").pop().toLowerCase();
        return allowedExtensions.includes(ext);
    };

    const resetSelection = () => {
        $input_files.val("");
        $file_name.hide().text("");
        $folder_name_input.val("");
    };

    const createDataTransfer = () => {
        if (typeof DataTransfer !== "undefined") {
            return new DataTransfer();
        }
        const clipboardEvent = new ClipboardEvent("");
        return clipboardEvent.clipboardData || null;
    };

    const toFileEntry = (file, path = "") => {
        const derivedPath = path || file.webkitRelativePath || file.name;
        return {
            file,
            path: derivedPath,
        };
    };

    const traverseEntry = async (entry, files, currentPath = "") => {
        if (entry.isFile) {
            const file = await new Promise((resolve, reject) => {
                entry.file(resolve, reject);
            });
            const relativePath = currentPath
                ? `${currentPath}/${file.name}`
                : file.name;
            files.push(toFileEntry(file, relativePath));
            return;
        }

        if (!entry.isDirectory) return;

        const nextPath = currentPath
            ? `${currentPath}/${entry.name}`
            : entry.name;
        const reader = entry.createReader();
        const readEntries = async () => {
            const entries = await new Promise((resolve, reject) => {
                reader.readEntries(resolve, reject);
            });
            if (!entries.length) return;
            for (const child of entries) {
                await traverseEntry(child, files, nextPath);
            }
            await readEntries();
        };

        await readEntries();
    };

    const collectFilesFromItems = async (items) => {
        const files = [];
        const traversals = [];
        for (const item of items) {
            const entry = item.webkitGetAsEntry
                ? item.webkitGetAsEntry()
                : null;
            if (entry) {
                traversals.push(traverseEntry(entry, files));
            } else {
                const file = item.getAsFile ? item.getAsFile() : null;
                if (file) files.push(toFileEntry(file));
            }
        }
        await Promise.all(traversals);
        return files;
    };

    const deriveFolderName = (path) => {
        if (!path) return "";
        const normalized = path.replace(/^\//, "");
        const segments = normalized.split("/");
        if (segments.length <= 1) return "";
        return segments[0] || "";
    };

    const deriveCommonFolderName = (entries) => {
        const folderNames = entries
            .map((entry) => deriveFolderName(entry.path))
            .filter((name) => name);
        if (folderNames.length === 0) return "";
        return folderNames.every((name) => name === folderNames[0])
            ? folderNames[0]
            : "";
    };

    const buildSelection = (entries) => {
        const allowedEntries = entries.filter((entry) =>
            isAllowedFile(entry.file)
        );

        if (allowedEntries.length === 0) {
            return null;
        }

        const files = allowedEntries.map((entry) => entry.file);
        const folderName = deriveCommonFolderName(allowedEntries);

        return {
            files,
            folderName,
        };
    };

    const applySelection = (selection, replaceInput = true) => {
        if (!selection || !selection.files || selection.files.length === 0) {
            toast("フォルダ内に対応ファイルがありません");
            resetSelection();
            return;
        }

        if (replaceInput) {
            const dataTransfer = createDataTransfer();
            if (!dataTransfer) {
                toast(
                    "このブラウザではフォルダ取り込みに対応していません。ファイルを直接選択してください。"
                );
                resetSelection();
                return;
            }
            selection.files.forEach((file) => dataTransfer.items.add(file));
            $input_files[0].files = dataTransfer.files;
        }

        $folder_name_input.val(selection.folderName || "");
        const [firstFile] = selection.files;
        const additionalCount = selection.files.length - 1;
        const prefix = selection.folderName ? `${selection.folderName}/` : "";
        const displayName =
            additionalCount > 0
                ? `${prefix}${firstFile.name} など${selection.files.length}件`
                : `${prefix}${firstFile.name}`;
        $file_name.text(displayName).show();
    };

    const handleFileList = (entries, { replaceInput = true } = {}) => {
        const entryArray = Array.from(entries || []);
        if (entryArray.length === 0) {
            resetSelection();
            return;
        }

        const selection = buildSelection(entryArray);
        if (!selection) {
            toast("フォルダ内に対応ファイルがありません");
            resetSelection();
            return;
        }

        applySelection(selection, replaceInput || selection.files.length !== 1);
    };

    $drop_area.on("dragover", function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css("background-color", "#f0f0f0");
    });

    $drop_area.on("click", function () {
        $input_files.trigger("click");
    });

    $drop_area.on("dragleave", function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css("background-color", "");
    });

    $drop_area.on("drop", async function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).css("background-color", "");

        const dt = e.originalEvent.dataTransfer;
        let files = Array.from(dt.files || []).map((file) => toFileEntry(file));

        try {
            if (dt.items && dt.items.length > 0) {
                files = await collectFilesFromItems(dt.items);
            }
            handleFileList(files, { replaceInput: true });
        } catch (error) {
            toast("フォルダの読み取りに失敗しました");
            resetSelection();
        }
    });

    $input_files.on("change", function (e) {
        const files = Array.from(e.target.files || []).map((file) =>
            toFileEntry(file)
        );
        handleFileList(files, { replaceInput: files.length !== 1 });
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

function isAllowedJisCodePoint(code) {
    return (
        (code >= 0x3040 && code <= 0x309f) || // ひらがな
        (code >= 0x30a0 && code <= 0x30ff) || // カタカナ
        (code >= 0x4e00 && code <= 0x9fff) || // CJK統合漢字
        (code >= 0x3000 && code <= 0x303f) || // CJK記号・句読点（々など）
        (code >= 0x0009 && code <= 0x000d) || // 制御文字: \t, \n, \r
        code === 0x20 || // 半角スペース
        code === 0x3000 // 全角スペース
    );
}

function containsNonJisChar(str) {
    for (const char of str) {
        const normalized = char.normalize("NFKC");
        for (const normalizedChar of normalized) {
            const code = normalizedChar.codePointAt(0);
            if (!isAllowedJisCodePoint(code)) {
                return true;
            }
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
        let duplicate_count = 0;
        let register_count = 0;
        $($building_import_result.find(".line").get()).each(function (
            _index,
            line
        ) {
            let is_warning = false;
            let error_messages = [];
            let is_first_checked = [];
            let hasDuplicate = false;
            let hasNonDuplicateError = false;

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
                            error_messages.push("部屋番号が重複しています");
                            input_warning_error.push(
                                "部屋番号が重複しています"
                            );
                            hasDuplicate = true;
                        }
                        room_numbers.push($(target_input).val());
                    }
                    if (check_type.includes("building_name")) {
                        if (building_name !== $(target_input).val()) {
                            error_messages.push("物件名が違います");
                            input_warning_error.push("物件名が違います");
                            hasNonDuplicateError = true;
                        }
                    }

                    // if (check_type.includes("is_required")) {
                    //     if ($(target_input).val() === "") {
                    //         error_messages.push("必須項目を入力してください");
                    //         input_warning_error.push("必須項目です");
                    //     }
                    // }
                    if (check_type.includes("is_number_only")) {
                        if (!/^[\d\-]+$/.test($(target_input).val())) {
                            input_warning_error.push(
                                "数字とハイフンのみ入力してください"
                            );
                        }
                    }
                    const inputValue = $(target_input).val();
                    const normalizedValue = inputValue.normalize("NFKC");
                    if (check_type.includes("is_string_only")) {
                        if (
                            !/^[\u3000-\u303F\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FFF\s]+$/.test(
                                normalizedValue
                            )
                        ) {
                            input_warning_error.push(
                                "ひらがな・カタカナ・漢字・空白のみ入力してください"
                            );
                        } else if (containsNonJisChar(inputValue)) {
                            input_warning_error.push(
                                "JIS X 0208/0213にない文字は使用できません"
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
                    if (check_type.includes("is_area_numeric")) {
                        const rawAreaValue = $(target_input).val().trim();
                        const sanitizedAreaValue = rawAreaValue
                            .replace(/㎡$/u, "")
                            .trim();
                        if (
                            sanitizedAreaValue !== "" &&
                            !/^\d+(\.\d+)?$/.test(sanitizedAreaValue)
                        ) {
                            input_warning_error.push(
                                "面積は数字で入力することを推奨します"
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
            if (hasDuplicate) {
                duplicate_count++;
            }
            if (hasNonDuplicateError) {
                error_count++;
            }
            if (!hasDuplicate && !hasNonDuplicateError) {
                register_count++;
            }
            $register.addClass("all_ready_checked");
        });
        if (is_first_result) {
            $(".import_result_count .register_count").text(register_count);
            $(".import_result_count .error_count").text(error_count);
            $(".import_result_count .duplicate_count").text(duplicate_count);
            is_first_result = false;
        }
    };
    import_check();
    tippy_applies();
    const $buildingNameInput = $building_import_result.find(
        'input[name="building[name]"]'
    );
    if ($buildingNameInput.length > 0) {
        $buildingNameInput.data("previous-name", $buildingNameInput.val());
        $buildingNameInput.on("focus", function () {
            $(this).data("previous-name", $(this).val());
        });
        $buildingNameInput.on("change", function () {
            const $this = $(this);
            const oldName = $this.data("previous-name") || "";
            const newName = $this.val();
            if (!oldName || oldName === newName) {
                return;
            }
            const $roomNameInputs = $building_import_result.find(
                'input[check_type~="building_name"]'
            );
            let hasReplacement = false;
            $roomNameInputs.each(function () {
                const $roomInput = $(this);
                if ($roomInput.val() === oldName) {
                    $roomInput.val(newName);
                    hasReplacement = true;
                }
            });
            $this.data("previous-name", newName);
            if (hasReplacement) {
                import_check();
                tippy_applies();
            }
        });
    }
    $(document).on("change", ".building_import_result input", function () {
        import_check();
        tippy_applies();
    });
});

// Upload button loading state on submit
$(function () {
    const $form = $(".import_container form");
    if ($form.length === 0) return;
    const $delayMessage = $(".upload-delay-message");
    let delayTimer = null;
    $form.on("submit", function () {
        const $btn = $(this).find("button.basic-btn");
        // Disable interactions and show spinner
        $btn.addClass("disabled loading").attr("disabled", true);
        if (delayTimer) {
            clearTimeout(delayTimer);
        }
        if ($delayMessage.length > 0) {
            delayTimer = window.setTimeout(() => {
                $delayMessage.text(
                    "時間がかかっています。もうしばらくお待ちください。"
                );
            }, 10000);
        }
    });
});
