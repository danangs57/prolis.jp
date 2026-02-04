<div class="contents"
    style="box-sizing: border-box;overflow:hidden;padding:0px;display:none;"
    jsToggleName="edit" jsToggleValue="1">
    <div class="data-grid-container management_contents"
        style="box-shadow:none;margin-top:0px;">
        <div class="management_contents_in">
            <div class="data-grid-container">
                <div class="block-main data-grid admin-login-log-data-grid">
                    <div class="head">
                        <p style="width:200px;flex:none;">ログイン時間</p>
                        <p style="width:200px;flex:none;">ログアウト時間</p>
                        <p style="flex:1;">事由</p>
                    </div>
                    <div class="data-grid-contents contents">
                        @forelse ($loginLogs as $log)
                            <div class="line">
                                <div>
                                    <p style="width:200px; flex:none;">
                                        {{ optional($log->login_at)->format('Y/m/d H:i') ?? '-' }}
                                    </p>
                                    <p style="width:200px; flex:none;">
                                        {{ optional($log->logout_at)->format('Y/m/d H:i') ?? '-' }}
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
                            @empty
                                <p class="no-data-text">
                                    ログイン履歴はまだありません
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
                @if ($loginLogs->count() > 0)
                    <div class="pagination" style="margin-top:10px;">
                        {{ $loginLogs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
