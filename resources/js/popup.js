import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    $(document).on("click", ".close_btn", function () {
        $("#popup-container").hide();
    });

    //sp_head_menu_btn
    $(".sp_head_menu_btn").on("click", function (e) {
        e.stopPropagation();
        $(".head-menu-sp-in").toggleClass("open");
    });

    $(".head-menu-sp-in").on("click", function (e) {
        e.stopPropagation();
    });

    $(document).on("click", function () {
        $(".head-menu-sp-in").removeClass("open");
    });

    $(".menu-close-btn").on("click", function () {
        $(".head-menu-sp-in").removeClass("open");
    });
});
