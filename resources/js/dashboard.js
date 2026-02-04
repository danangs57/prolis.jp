import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    /**
     * ステータス変更
     */
    $("input[name='_search_type']").on("change", async function () {
        const search_type = $(this).val();
        const route = $(this).attr("route");
        $(this).closest("form").attr("action", route);

        $(".dashboard-search-toggle__label").removeClass("is-active");
        $(this).next(".dashboard-search-toggle__label").addClass("is-active");

        if (search_type === "1") {
            $(".building_room_search").hide();
            $(".building_room_search input").attr("disabled", true);
            $(".building_room_search select").attr("disabled", true);
            $(".building_search").show();
            $(".building_search input").attr("disabled", false);
            $(".building_search select").attr("disabled", false);
        } else {
            $(".building_room_search").show();
            $(".building_search").hide();
            $(".building_search input").attr("disabled", true);
            $(".building_search select").attr("disabled", true);
            $(".building_room_search input").attr("disabled", false);
            $(".building_room_search select").attr("disabled", false);
        }
    });

    $("input[name='_search_type']:checked").trigger("change");
});
