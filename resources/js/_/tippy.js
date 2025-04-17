import tippy from "tippy.js";
import "tippy.js/dist/tippy.css";

$(function () {
    /**
     * tippy適用
     */
    window.tippy_applies = function () {
        $("[tips]").each(function (_index, element) {
            let tips = $(element).attr("tips");
            tips = tips.replace(/\\n/g, "<br>").replace(/\n/g, "<br>");
            tippy(element, {
                content: tips,
                allowHTML: true,
            });
        });
    };
    tippy_applies();
});
