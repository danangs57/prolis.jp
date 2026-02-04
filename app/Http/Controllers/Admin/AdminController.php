<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Controller as BaseController;
use App\Enums\RoleTypeEnum;
use App\Services\AdminService;
use App\Helpers\ValidationHelper;
use Auth;
use App\Http\Requests\Admin\UpsertRequest;
use App\Models\Admin;
use App\Models\AdminLoginLog;
use App\Services\AdminMonthlySaleService;
use App\Services\AdminMonthlyContractService;
use App\Services\ContractDisplaySettingService;
use App\Services\AdminActivityService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends BaseController
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            /** @var \App\Models\Admin|null $user */
            $user = Auth::guard('admin')->user();
            $adminIdFromRoute = $request->route('admin') ?? $request->route('admin_encrypt_id');
            $adminId = $adminIdFromRoute ? \Crypt::decrypt($adminIdFromRoute) : null;
            $route = $request->route();
            $routeName = $route ? $route->getName() : null;

            // 一覧( index )は全権限に開放し、それ以外は従来の制御を維持
            if (!$adminId) {
                if ($routeName === 'admin.admin.index') {
                    return $next($request);
                }
                $contractAllowedRoutes = [
                    'admin.monthly_contracts.update',
                    'admin.monthly_contracts.hide_before',
                    'admin.monthly_contracts.reset_hidden',
                    'admin.contract_display_settings.update',
                ];
                if (in_array($routeName, $contractAllowedRoutes, true)) {
                    if ($user?->canManageContracts()) {
                        return $next($request);
                    }
                    return redirect()->route('admin.dashboard')->with('error', '権限がありません');
                }
                if (in_array($routeName, ['admin.admin.create', 'admin.admin.store'], true)) {
                    if (!$user?->canCreateGeneralStaff()) {
                        return redirect()->route('admin.dashboard')->with('error', '権限がありません');
                    }
                    return $next($request);
                }
                if (!$user?->isManager()) {
                    return redirect()->route('admin.dashboard')->with('error', 'データが取得できませんでした');
                }
            }
            if (!$user?->isManager() && $user?->id != $adminId) {
                if ($user?->isSubManager()) {
                    $targetAdmin = Admin::find($adminId);
                    if ($targetAdmin) {
                        if ($routeName === 'admin.admin.toggle_hidden' && !$targetAdmin->isManager()) {
                            return $next($request);
                        }
                        if ($targetAdmin->isGeneral()) {
                            return $next($request);
                        }
                    }
                }
                return redirect()->route('admin.dashboard')->with('error', '権限がありません');
            }

            return $next($request);
        });
    }
    /**
     * スタッフ一覧画面 (index)
     */
    public function index(Request $request)
    {
        /** @var \App\Models\Admin $me */
        $me = Auth::guard('admin')->user();
        $staffInput = $request->input('staff', []);
        $staffParam = [
            'searches' => $staffInput['searches'] ?? [],
            'sort' => $staffInput['sort'] ?? [],
            'etc_searches' => $staffInput['etc_searches'] ?? [],
        ];

        $adminQuery = Admin::query();
        $showHiddenParam = data_get($staffParam, 'etc_searches.show_hidden');
        $shouldShowHidden = in_array((string) $showHiddenParam, ['1', 'true'], true);

        if (!$shouldShowHidden) {
            $adminQuery->where('is_hidden', false);
        }

        if (!empty(array_filter($staffParam))) {
            $adminQuery = \ModelHelper::dbSearchAndSort($adminQuery, $staffParam);
        } else {
            $adminQuery = $adminQuery->orderBy('id', 'desc');
        }

        $admins = $adminQuery->paginate(
            config('const.util.PAGE_NATION_COUNT'),
            ['*'],
            'staff_page'
        );

        if (!empty($staffInput)) {
            $admins->appends(['staff' => $staffInput]);
        }
        $admins->appends(['active_tab' => 'staff']);

        $logInput = [];
        $loginLogs = null;
        if ($me->canViewStaffLogs()) {
            // 管理者のみログ検索を実行
            $logInput = $request->input('logs', []);
            $logSearches = $logInput['searches'] ?? [];

            $loginLogsQuery = AdminLoginLog::with('admin')->orderByDesc('login_at');

            if (!empty($logSearches['admin_name'])) {
                $keyword = $logSearches['admin_name'];
                $loginLogsQuery->whereHas('admin', function ($query) use ($keyword) {
                    $query->where('name', 'LIKE', "%{$keyword}%")
                        ->orWhere('employee_number', 'LIKE', "%{$keyword}%");
                });
            }

            if (!empty($logSearches['logout_reason'])) {
                $loginLogsQuery->where('logout_reason', $logSearches['logout_reason']);
            }

            if (!empty($logSearches['login_date_from'])) {
                $loginLogsQuery->whereDate('login_at', '>=', $logSearches['login_date_from']);
            }

            if (!empty($logSearches['login_date_to'])) {
                $loginLogsQuery->whereDate('login_at', '<=', $logSearches['login_date_to']);
            }

            $loginLogs = $loginLogsQuery->paginate(
                config('const.util.LOGIN_LOG_PAGE_COUNT', 30),
                ['*'],
                'logs_page'
            );

            if (!empty($logInput)) {
                $loginLogs->appends(['logs' => $logInput]);
            }
            $loginLogs->appends(['active_tab' => 'logs']);
        }

        $salesMonthParam = $request->input('sales_month');
        if ($me->canViewStaffSales()) {
            // 管理者のみ売上情報を集計
            try {
                $selectedSalesMonth = $salesMonthParam
                    ? Carbon::createFromFormat('Y-m', $salesMonthParam)->startOfMonth()
                    : Carbon::now()->startOfMonth();
            } catch (\Throwable $th) {
                $selectedSalesMonth = Carbon::now()->startOfMonth();
            }

            $salesMonthOptions = collect(range(0, 11))
                ->map(fn($i) => Carbon::now()->startOfMonth()->subMonths($i));

            $salesAdmins = Admin::where('is_hidden', false)
                ->orderBy('created_at')
                ->get();
            $salesRecords = AdminMonthlySaleService::getSalesForMonth($selectedSalesMonth);
        } else {
            $selectedSalesMonth = Carbon::now()->startOfMonth();
            $salesMonthOptions = collect();
            $salesAdmins = collect();
            $salesRecords = collect();
        }

        $contractSetting = ContractDisplaySettingService::getOrCreateDefault();
        $hiddenBeforeMonth = $contractSetting->hidden_before_month
            ? Carbon::parse($contractSetting->hidden_before_month)->startOfMonth()
            : null;
        if ($me->canViewStaffContracts()) {
            $contractAdmins = Admin::where('is_hidden', false)
                ->orderBy('created_at')
                ->get();
            $allContractMonths = AdminMonthlyContractService::getMonths();
            $visibleContractMonths = $hiddenBeforeMonth
                ? $allContractMonths->filter(fn($m) => $m->greaterThan($hiddenBeforeMonth))
                : $allContractMonths;
            if ($visibleContractMonths->isEmpty()) {
                $visibleContractMonths = $allContractMonths;
            }
            $contractRecords = AdminMonthlyContractService::getContractsForMonths($visibleContractMonths);
        } else {
            $contractAdmins = collect();
            $visibleContractMonths = collect();
            $contractRecords = collect();
        }

        $requestedActiveTab = $request->input('active_tab');
        $activeTab = 'staff';
        if (
            $me->canViewStaffLogs() &&
            ($request->has('logs') || $request->has('logs_page') || $requestedActiveTab === 'logs')
        ) {
            $activeTab = 'logs';
        } elseif (
            $me->canViewStaffSales() &&
            ($request->has('sales_month') || $requestedActiveTab === 'sales')
        ) {
            $activeTab = 'sales';
        } elseif (
            $me->canViewStaffContracts() &&
            ($request->has('contract_months') || $requestedActiveTab === 'contracts')
        ) {
            $activeTab = 'contracts';
        }

        return view('admin.admin.list', [
            'admins' => $admins,
            'staffParam' => $staffParam,
            'staffInput' => $staffInput,
            'loginLogs' => $loginLogs,
            'logInput' => $logInput,
            'activeTab' => $activeTab,
            'salesAdmins' => $salesAdmins,
            'salesMonth' => $selectedSalesMonth,
            'salesMonthOptions' => $salesMonthOptions,
            'salesRecords' => $salesRecords,
            'showHiddenStaff' => $shouldShowHidden,
            'contractAdmins' => $contractAdmins,
            'contractMonths' => $visibleContractMonths,
            'contractRecords' => $contractRecords,
            'contractSetting' => $contractSetting,
            'hiddenBeforeMonth' => $hiddenBeforeMonth,
        ]);
    }

    /**
     * スタッフ作成画面 (create)
     */
    public function create()
    {
        return view('admin.admin.create');
    }

    /**
     * スタッフ保存処理 (store)
     */
    public function store(UpsertRequest $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->all();
            $create_data = ValidationHelper::save_files($create_data, 'admin_icons');
            /** @var \App\Models\Admin|null $operatingAdmin */
            $operatingAdmin = Auth::guard('admin')->user();
            if ($operatingAdmin?->canCreateGeneralStaff() && !$operatingAdmin->canManageStaff()) {
                $create_data['role_type_id'] = RoleTypeEnum::GENERAL->value;
                $create_data['is_enabled'] = 1;
            }
            $admin = AdminService::create_data($create_data);
            if ($operatingAdmin?->canManageStaff()) {
                return redirect()->route('admin.admin.edit', \Crypt::encrypt($admin['id']))->with('success', '登録しました');
            }
            return redirect()->route('admin.admin.index')->with('success', '登録しました');
        });
    }

    /**
     * スタッフ編集画面 (edit)
     */
    public function edit($admin_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($admin_encrypt_id, function ($admin_id) {
            $admin = AdminService::get_data($admin_id, null);
            if (!$admin) return redirect()->route('admin.admin.index')->with('error', 'データが取得できませんでした');
            /** @var \App\Models\Admin $me */
            $me = Auth::guard('admin')->user();
            $isManager = $me->isManager();
            $loginLogs = $isManager
                ? $admin->loginLogs()->orderByDesc('login_at')->paginate(20)
                : null;
            if ($loginLogs) {
                $loginLogs->appends(request()->query());
            }
            return view('admin.admin.edit', compact('admin', 'loginLogs', 'isManager'));
        }, 'データが取得できませんでした');
    }

    /**
     * スタッフ更新処理 (update)
     */
    public function update(UpsertRequest $request, $admin_encrypt_id)
    {
        return \ModelHelper::handle_action($admin_encrypt_id, function ($admin_id) use ($request) {
            $update_data = $request->all();
            /** @var \App\Models\Admin|null $operatingAdmin */
            $operatingAdmin = Auth::guard('admin')->user();
            if (!$operatingAdmin?->isManager()) {
                unset($update_data['role_type_id']);
            }
            $update_data = ValidationHelper::save_files($update_data, 'admin_icons');
            if ($operatingAdmin && $operatingAdmin->id === (int) $admin_id && !$operatingAdmin->isManager()) {
                $allowedKeys = [
                    'password',
                    'birth_date',
                    'joined_at',
                    'employment_type_id',
                    'position_type_id',
                    'icon_path',
                ];
                $update_data = array_intersect_key($update_data, array_flip($allowedKeys));
            }
            AdminService::update_data($admin_id, $update_data);
            return redirect()->route('admin.admin.edit', \Crypt::encrypt($admin_id))->with('success', '更新しました');
        });
    }

    /**
     * スタッフ非表示処理 (toggleHidden)
     */
    public function toggleHidden(Request $request, $admin_encrypt_id)
    {
        return \ModelHelper::handle_action($admin_encrypt_id, function ($admin_id) use ($request) {
            $validated = $request->validate([
                'password' => ['required', 'string'],
                'action' => ['required', 'in:hide,unhide'],
            ], [], [
                'password' => 'パスワード',
                'action' => '操作種別',
            ]);

            /** @var \App\Models\Admin|null $operatingAdmin */
            $operatingAdmin = Auth::guard('admin')->user();
            if (!$operatingAdmin || !$operatingAdmin->canToggleStaffVisibility()) {
                return redirect()->back()->with('error', '権限がありません');
            }

            if (!Hash::check($validated['password'], $operatingAdmin->password)) {
                return redirect()->back()->with('error', 'パスワードが一致しません');
            }

            $targetAdmin = Admin::find($admin_id);
            if (!$targetAdmin) {
                return redirect()->back()->with('error', 'データが取得できませんでした');
            }

            if ($validated['action'] === 'hide' && $targetAdmin->isManager()) {
                return redirect()->back()->with('error', '管理者権限のスタッフは非表示にできません');
            }

            $shouldHide = $validated['action'] === 'hide';
            $updates = [
                'is_hidden' => $shouldHide,
            ];

            if ($shouldHide) {
                AdminActivityService::recordLogout($targetAdmin, 'manual');
            } else {
                $updates['is_inactivity_timed_out'] = false;
                $updates['is_heartbeat_timed_out'] = false;
                $updates['is_heartbeat_timed_out'] = false;
            }

            $targetAdmin->forceFill($updates);

            if (!$targetAdmin->save()) {
                return redirect()->back()->with('error', '更新に失敗しました');
            }

            $message = $shouldHide ? 'スタッフを非表示にしました' : 'スタッフの非表示を解除しました';

            return redirect()->back()->with('success', $message);
        }, '更新に失敗しました');
    }

    public function updateMonthlySales(Request $request)
    {
        /** @var \App\Models\Admin|null $user */
        $user = Auth::guard('admin')->user();
        if (!$user || !$user->isManager()) {
            return redirect()->route('admin.admin.index')->with('error', '権限がありません');
        }

        $validated = $request->validate([
            'sales_month' => ['required', 'date_format:Y-m'],
            'sales' => ['required', 'array'],
            'sales.*.admin_id' => ['required', 'integer', 'exists:admins,id'],
            'sales.*.amount' => ['integer', 'min:0'],
            'sales.*.collection_amount' => ['nullable', 'integer', 'min:0'],
        ]);

        $targetMonth = Carbon::createFromFormat('Y-m', $validated['sales_month'])->startOfMonth();

        foreach ($validated['sales'] as $row) {
            $amount = (int) round($row['amount'] ?? 0);
            $collectionAmount = (int) round($row['collection_amount'] ?? 0);
            AdminMonthlySaleService::upsertForMonth(
                (int) $row['admin_id'],
                $targetMonth,
                $amount,
                $collectionAmount
            );
        }

        return redirect()->route('admin.admin.index', [
            'active_tab' => 'sales',
            'sales_month' => $targetMonth->format('Y-m'),
        ])->with('success', '売上情報を更新しました');
    }

    public function updateMonthlyContracts(Request $request)
    {
        /** @var \App\Models\Admin|null $user */
        $user = Auth::guard('admin')->user();
        if (!$user || !$user->canManageContracts()) {
            return redirect()->route('admin.admin.index')->with('error', '権限がありません');
        }

        $monthsInput = collect($request->input('contract_months', []));
        $months = $monthsInput
            ->map(function ($month) {
                try {
                    return Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                } catch (\Throwable $th) {
                    return null;
                }
            })
            ->filter()
            ->values();

        if ($months->isEmpty()) {
            return redirect()->back()->with('error', '対象月が指定されていません');
        }

        $visibleAdminIds = Admin::where('is_hidden', false)->pluck('id')->all();
        $rules = [];
        $attributes = [];
        foreach ($visibleAdminIds as $adminId) {
            foreach ($months as $month) {
                $monthKey = $month->format('Y-m');
                $rules["contracts.$adminId.$monthKey"] = ['nullable', 'integer', 'min:0'];
                $attributes["contracts.$adminId.$monthKey"] = '成約数';
            }
        }

        Validator::make(
            $request->all(),
            [
                'contracts' => ['required', 'array'],
                'contract_months' => ['required', 'array'],
                'contract_months.*' => ['date_format:Y-m'],
            ] + $rules,
            [],
            $attributes
        )->validate();

        $contractsInput = $request->input('contracts', []);

        foreach ($visibleAdminIds as $adminId) {
            foreach ($months as $month) {
                $monthKey = $month->format('Y-m');
                $raw = data_get($contractsInput, "{$adminId}.{$monthKey}", null);
                if ($raw === null || $raw === '') {
                    continue; // 値が入ったところだけ保存する
                }
                $value = (int) $raw;
                AdminMonthlyContractService::upsertForMonth((int) $adminId, $month, $value);
            }
        }

        return redirect()->route('admin.admin.index', [
            'active_tab' => 'contracts',
        ])->with('success', '成約件数を更新しました');
    }

    public function hideContractsBefore(Request $request)
    {
        /** @var \App\Models\Admin|null $user */
        $user = Auth::guard('admin')->user();
        if (!$user || !$user->canManageContracts()) {
            return redirect()->route('admin.admin.index')->with('error', '権限がありません');
        }

        $validated = $request->validate([
            'target_month' => ['required', 'date_format:Y-m'],
        ]);

        $targetMonth = Carbon::createFromFormat('Y-m', $validated['target_month'])->startOfMonth();
        ContractDisplaySettingService::updateSetting([
            'hidden_before_month' => $targetMonth,
        ], $user->id);

        return redirect()->route('admin.admin.index', [
            'active_tab' => 'contracts',
        ])->with('success', $targetMonth->format('Y年n月') . '以前を非表示にしました');
    }

    public function resetContractsHidden(Request $request)
    {
        /** @var \App\Models\Admin|null $user */
        $user = Auth::guard('admin')->user();
        if (!$user || !$user->canManageContracts()) {
            return redirect()->route('admin.admin.index')->with('error', '権限がありません');
        }

        ContractDisplaySettingService::updateSetting([
            'hidden_before_month' => null,
        ], $user->id);

        return redirect()->route('admin.admin.index', [
            'active_tab' => 'contracts',
        ])->with('success', '非表示の月をすべて表示しました');
    }

    public function updateContractDisplaySetting(Request $request)
    {
        /** @var \App\Models\Admin|null $user */
        $user = Auth::guard('admin')->user();
        if (!$user || !$user->canManageContracts()) {
            return redirect()->route('admin.admin.index')->with('error', '権限がありません');
        }

        $validated = $request->validate([
            'period_type' => ['required', 'in:range,year,term'],
            'period_start' => ['nullable', 'date_format:Y-m'],
            'period_end' => ['nullable', 'date_format:Y-m'],
            'term_start_month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'home_title' => ['nullable', 'string', 'max:255'],
        ]);

        $setting = ContractDisplaySettingService::getOrCreateDefault();
        $attributes = [
            'period_type' => $validated['period_type'],
            'period_start' => $validated['period_type'] === 'range' && !empty($validated['period_start'])
                ? Carbon::createFromFormat('Y-m', $validated['period_start'])->startOfMonth()
                : null,
            'period_end' => $validated['period_type'] === 'range' && !empty($validated['period_end'])
                ? Carbon::createFromFormat('Y-m', $validated['period_end'])->endOfMonth()
                : null,
            'home_title' => $validated['home_title'] ?? null,
        ];
        if ($validated['period_type'] === 'term') {
            $attributes['term_start_month'] = !empty($validated['term_start_month'])
                ? (int) $validated['term_start_month']
                : (int) ($setting->term_start_month ?? 9);
        } else {
            unset($attributes['term_start_month']);
        }

        ContractDisplaySettingService::updateSetting($attributes, $user->id);

        return redirect()->route('admin.admin.index', [
            'active_tab' => 'contracts',
        ])->with('success', '表示設定を更新しました');
    }
}
