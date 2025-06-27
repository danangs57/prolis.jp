<x-managements.container>
    <div class="loan_container">
        <div class="loan_container_in">
            <div class="loan_container_back_white">
                <div class="left">
                    <p class="title">ローンシミュレーション</p>
                    <div class="input_area">
                        <div class="input_area_item">
                            <p class="input_area_item_title">購入価格</p>
                            <p class="input_area_item_input">
                                <input name="purchase_price" type="number">
                            </p>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">返済年数</p>
                            <p class="input_area_item_input">
                                <select name="loan_year" type="number">
                                    @for ($i = 1; $i <= 35; $i++)
                                        <option value="{{ $i }}">
                                            {{ $i }}年</option>
                                    @endfor
                                </select>
                            </p>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">金利(%)</p>
                            <p class="input_area_item_input">
                                <input name="interest_rate" type="number">
                            </p>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">返済方式</p>
                            <p class="input_area_item_input">
                                <select name="repayment_type">
                                    <option value="月払い（元利均等）">
                                        月払い（元利均等）</option>
                                </select>
                            </p>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">開始日</p>
                            <p class="input_area_item_input">
                                <input name="start_date" type="date">
                            </p>
                        </div>
                    </div>
                    <div class="result">
                        <p class="result_title">毎月の返済額</p>
                        <div class="result_item">
                            <p class="result_item_title">¥</p>
                            <p class="result_item_value monthly_payment">
                                -
                            </p>
                            {{--  <p style="margin-bottom: 2px;">（元金￥48,422）</p>  --}}
                        </div>
                    </div>
                    <div class="result result_total">
                        <p class="result_title">総返済額</p>
                        <div class="result_item">
                            <p class="result_item_title">¥</p>
                            <p class="result_item_value total_payment">
                                -
                            </p>
                        </div>
                    </div>
                </div>
                <div class="right">
                    <p class="right_item_title">月々時点の残債</p>
                    <ul class="right_item_list">
                        @for ($i = 0; $i < 10; $i++)
                            <li>
                                <p>001</p>
                                <p>2025/05/23</p>
                                <p>￥59,627</p>
                                <p>￥6,674,777</p>
                            </li>
                        @endfor
                    </ul>
                </div>
            </div>
        </div>
</x-managements.container>
