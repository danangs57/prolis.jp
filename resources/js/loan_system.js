import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    $(".loan_container_in").on("change", "input,select", function () {
        const purchase_price = $(
            '.loan_container [name="purchase_price"]'
        ).val();
        const loan_year = $('.loan_container [name="loan_year"]').val();
        const interest_rate = $('.loan_container [name="interest_rate"]').val();
        const repayment_type = $(
            '.loan_container [name="repayment_type"]'
        ).val();
        const start_date = $('.loan_container [name="start_date"]').val();

        if (
            !purchase_price ||
            !loan_year ||
            !interest_rate ||
            !repayment_type ||
            !start_date
        ) {
            $(".loan_container_in .monthly_payment").text("-");
            $(".loan_container_in .total_payment").text("-");
            return;
        }

        const principal = Number(purchase_price.replace(/,/g, ""));
        const annual_interest = Number(interest_rate) / 100;
        const months = Number(loan_year) * 12;
        const monthly_interest = annual_interest / 12;

        // 毎月の返済額（元利均等方式）
        const monthly_payment =
            (principal *
                (monthly_interest * Math.pow(1 + monthly_interest, months))) /
            (Math.pow(1 + monthly_interest, months) - 1);

        const total_payment = monthly_payment * months;
        $(".loan_container_in .monthly_payment").text(
            Math.floor(monthly_payment).toLocaleString()
        );
        $(".loan_container_in .total_payment").text(
            Math.floor(total_payment).toLocaleString()
        );

        // 返済シミュレーション計算後
        let remaining_balance = principal;
        let repayment_date = new Date(start_date);
        let cumulative_interest = 0; // 累計利息
        $(".loan_simulation_list").empty();

        for (let i = 1; i <= months; i++) {
            const interest_payment = remaining_balance * monthly_interest;
            const principal_payment = monthly_payment - interest_payment;
            remaining_balance -= principal_payment;
            cumulative_interest += interest_payment;

            // 日付を文字列に
            const y = repayment_date.getFullYear();
            const m = String(repayment_date.getMonth() + 1).padStart(2, "0");
            const d = String(repayment_date.getDate()).padStart(2, "0");
            const dateStr = `${y}/${m}/${d}`;

            // HTML生成
            const li = `
        <li class="item" style="display:block">
            <div class="item_in item_in_detail_toggle">
                <p class="count">${String(i).padStart(3, "0")}</p>
                <p class="date">${dateStr}</p>
                <p class="payment">￥${Math.floor(
                    monthly_payment
                ).toLocaleString()}</p>
                <p class="debt">￥${Math.max(
                    0,
                    Math.floor(remaining_balance)
                ).toLocaleString()}</p>
                <p class="toggle"></p>
            </div>
            <div class="item_in_detail" style="display:none">
                元金￥${Math.floor(principal_payment).toLocaleString()}
                利息￥${Math.floor(interest_payment).toLocaleString()}<br/>
                これまで支払った利息 ￥${Math.floor(
                    cumulative_interest
                ).toLocaleString()}</p>
            </div>
        </li>
    `;

            $(".loan_simulation_list").append(li);

            // 次月に進める
            repayment_date.setMonth(repayment_date.getMonth() + 1);
        }
    });

    $(document).on("input", '[name="purchase_price"]', function () {
        const raw = $(this).val();
        const numeric = parseInt(raw, 10);

        if (Number.isFinite(numeric)) {
            $(this).val(numeric);
        }

        const text = Number.isFinite(numeric)
            ? `¥${numeric.toLocaleString()}`
            : "¥0";

        $(this)
            .closest(".flex")
            .find(".purchase_price_display")
            .text(text);
    });

    $(document).on("input", '[name="interest_rate"]', function () {
        const raw = $(this).val();
        const numeric = parseFloat(raw);
        const text = Number.isFinite(numeric) ? `${numeric} %` : "-%";
        $(this)
            .closest(".flex")
            .find(".interest_rate_display")
            .text(text);
    });

    $(document).on("click", ".item_in_detail_toggle", function () {
        $(this).find(".toggle").toggleClass("open");
        $(this).next().slideToggle(200);
    });

    window.open_loan_sim_window = function (url) {
        const unique_name = "LoanSimulation_" + Date.now();

        const opened_window = window.open(
            url,
            unique_name,
            "width=800,height=490,scrollbars=yes,resizable=yes"
        );

        if (opened_window) {
            opened_window.focus();
        }

        return false;
    };
    $(document).on("keydown", ".enter_next_focus", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();

            const $all_focus_targets = $(".enter_next_focus").filter(
                ":visible:not([disabled])"
            );
            const $current_parent = $(this).closest(".enter_next_focus");

            const index = $all_focus_targets.index($current_parent);

            if (index > -1) {
                let next_index = index + 1;
                if (next_index >= $all_focus_targets.length) {
                    next_index = 0; // 最後なら先頭に戻る
                }
                $all_focus_targets.eq(next_index).focus();
            }
        }
    });

    $(document).on("keydown", function (e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === "s" || e.key === "S")) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
});
