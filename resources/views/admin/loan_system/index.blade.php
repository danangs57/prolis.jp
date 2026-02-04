<x-managements.container :hideReminder="true">
    <div class="loan_container sp_container">
        <div class="loan_container_in">
            <div class="loan_container_back_white">
                <div class="left">
                    <p class="title">ローンシミュレーション</p>
                    <div class="input_area">
                        <div class="input_area_item" style="width:100%">
                            <p class="input_area_item_title">購入価格</p>
                            <div class="flex"
                                style="calc(100% - 110px);align-items: center;flex: 1;">
                                <p class="purchase_price_display"
                                    style="width:50%">¥0</p>
                                <p class="input_area_item_input"
                                    style="width:50%;padding-right:0px">
                                    <input class="enter_next_focus"
                                        name="purchase_price" type="number"
                                        min="0" step="1"
                                        inputmode="numeric">
                                </p>
                            </div>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">返済年数</p>
                            <p class="input_area_item_input">
                                <select class="enter_next_focus"
                                    name="loan_year" type="number">
                                    @for ($i = 1; $i <= 50; $i++)
                                        <option value="{{ $i }}">
                                            {{ $i }}年</option>
                                    @endfor
                                </select>
                            </p>
                        </div>
                        <div class="input_area_item" style="width:100%">
                            <p class="input_area_item_title">金利(%)</p>
                            <div class="flex"
                                style="calc(100% - 110px);align-items: center;flex: 1;">
                                <p class="interest_rate_display"
                                    style="width:50%">-%</p>
                                <p class="input_area_item_input"
                                    style="width:50%;padding-right:0px">
                                    <input class="enter_next_focus"
                                        name="interest_rate" type="number"
                                        min="0" step="0.01"
                                        inputmode="numeric">
                                </p>
                            </div>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">返済方式</p>
                            <p class="input_area_item_input">
                                <select class="enter_next_focus"
                                    name="repayment_type">
                                    <option value="月払い（元利均等）">
                                        月払い（元利均等）</option>
                                </select>
                            </p>
                        </div>
                        <div class="input_area_item">
                            <p class="input_area_item_title">開始日</p>
                            <p class="input_area_item_input">
                                <input class="enter_next_focus"
                                    name="start_date" type="date"
                                    value="{{ date('Y-m-d') }}">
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
                    <ul class="right_item_list header_list"
                        style="height: 30px;flex:none;padding:5px 8px;margin:0px;margin:5px 0px 0 0px">
                        <li class="header">
                            <p class="count">回数</p>
                            <p class="date">返済日</p>
                            <p class="payment">返済額</p>
                            <p class="debt">残債</p>
                            <p style="width:20px"></p>
                        </li>
                    </ul>
                    <ul class="right_item_list loan_simulation_list">
                        @for ($i = 0; $i < 30; $i++)
                        @endfor
                    </ul>
                </div>
            </div>
        </div>
</x-managements.container>
