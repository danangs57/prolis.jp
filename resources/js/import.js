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
