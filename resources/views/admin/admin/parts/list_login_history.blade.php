   {{-- ログイン履歴タブ --}}
   <div class="management_contents admin_manage_contents data-grid-container management_contents sp_container contents"
       style="{{ $activeTab === 'logs' ? '' : 'display:none;' }};padding:0px"
       jsToggleName="admin_manage_tab" jsToggleValue="1">
       <div class="management_contents_in">
           <form style="margin-bottom:15px;" method="get">
               <input name="active_tab" type="hidden" value="logs" />
               <div class="data-grid-header">
                   <div class="search"
                       style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                       <p class="search-input"
                           style="min-width:220px;margin-bottom:0;">
                           <input name="logs[searches][admin_name]"
                               type="text"
                               value="{{ old('logs.searches.admin_name', $logSearches['admin_name'] ?? '') }}"
                               placeholder="スタッフ名を入力">
                       </p>
                       <button class="basic-btn active" type="submit"
                           style="width:120px;">条件検索</button>
                       <x-managements.search-detail-toggle
                           target=".log-search-detail" />
                   </div>
                   <div class="pagination">
                       {{ $loginLogs->appends(request()->query())->links() }}
                   </div>
               </div>
               <div class="search-detail log-search-detail"
                   style="{{ $logDetailOpen ? '' : 'display:none;' }}">
                   <div class="flex-4" style="padding:10px 5px 0;">
                       <x-managements.form.input
                           name="logs[searches][login_date_from]" type="date"
                           label="ログイン日(開始)" :value="old(
                               'logs.searches.login_date_from',
                               $logDateFrom,
                           )"
                           :inputFormAttributes="['style' => 'margin:0;']" />
                       <x-managements.form.input
                           name="logs[searches][login_date_to]" type="date"
                           label="ログイン日(終了)" :value="old(
                               'logs.searches.login_date_to',
                               $logDateTo,
                           )"
                           :inputFormAttributes="['style' => 'margin:0;']" />
                       <x-managements.form.select
                           name="logs[searches][logout_reason]" label="事由"
                           selectType="array" :choices="$logReasonChoices"
                           :value="old(
                               'logs.searches.logout_reason',
                               $logReason,
                           )" :inputFormAttributes="['style' => 'margin:0;']" :isNullOptionAdd="true"
                           nullOptionText="--" />
                   </div>
                   <div
                       style="margin-top: 10px;padding-bottom: 10px;text-align: center;">
                       <button class="basic-btn active"
                           style="margin: 0 auto;width:300px">詳細条件で検索</button>
                   </div>
               </div>
           </form>

           <div class="data-grid-container">
               <div class="block-main data-grid admin-login-log-data-grid"
                   style="min-width: 600px;">
                   <div class="head">
                       <p style="width:150px;flex:none;">ログイン</p>
                       <p style="width:150px;flex:none;">ログアウト</p>
                       <p style="width:150px;flex:none;">スタッフ名</p>
                       <p style="flex:1;">事由</p>
                   </div>
                   <div class="data-grid-contents contents">
                       @if ($loginLogs->count() > 0)
                           @foreach ($loginLogs as $log)
                               <div class="line">
                                   <div>
                                       <p style="width:150px;flex:none;">
                                           {{ optional($log->login_at)->format('Y/m/d H:i') ?? '-' }}
                                       </p>
                                       <p style="width:150px;flex:none;">
                                           {{ optional($log->logout_at)->format('Y/m/d H:i') ?? '-' }}
                                       </p>
                                       <p style="width:150px;flex:none;">
                                           @if ($log->admin)
                                               <a class="dummy-link"
                                                   href="{{ route('admin.admin.edit', \Crypt::encrypt($log->admin->id)) }}">
                                                   {{ $log->admin->name }}
                                               </a>
                                           @else
                                               -
                                           @endif
                                       </p>
                                       <p style="flex:1;">
                                           @switch($log->logout_reason)
                                               @case('manual')
                                                   手動
                                               @break

                                               @case('timeout')
                                               @case('timeout_inactive')
                                                   自動（{{ config('const.util.ADMIN.INACTIVITY_TIMEOUT_MINUTES', 60) }}分無操作）
                                               @break

                                               @case('timeout_heartbeat')
                                                   自動（タブ全閉でログアウト）
                                               @break

                                               @case('relogin')
                                                   再ログインで終了
                                               @break

                                               @default
                                                   {{ $log->logout_reason ?? '-' }}
                                           @endswitch
                                       </p>
                                   </div>
                               </div>
                           @endforeach
                       @else
                           <p class="no-data-text">
                               ログイン履歴はまだありません
                           </p>
                       @endif
                   </div>
               </div>

           </div>
       </div>
   </div>
