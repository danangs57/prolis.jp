import "./bootstrap";
import { postGetData, toast } from "./_/util";

$(function () {
    $(".loan_container_in").on("change", "input", function () {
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
            return; // 未入力があれば何もしない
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
    });

    window.open_loan_sim_window = function (url) {
        window.open(
            url,
            "LoanSimulation",
            "width=800,height=490,scrollbars=yes,resizable=yes"
        );
        return false; // リンクの通常遷移を止める
    };
});
