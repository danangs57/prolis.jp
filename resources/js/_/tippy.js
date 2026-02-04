import tippy from "tippy.js";
import "tippy.js/dist/tippy.css";

$(function () {
    /**
     * tippy適用
     */
    window.tippy_instances = [];

    window.tippy_applies = function () {
        // 既存のインスタンスを全部destroy
        window.tippy_instances.forEach((instance) => instance.destroy());
        window.tippy_instances = [];

        // 再生成
        $("[tips]").each(function (_index, element) {
            let tips = $(element).attr("tips");
            tips = tips.replace(/\\n/g, "<br>").replace(/\n/g, "<br>");
            const instance = tippy(element, {
                content: tips,
                allowHTML: true,
                theme: "light",
            });
            window.tippy_instances.push(instance);
        });
    };

    tippy_applies();
});
