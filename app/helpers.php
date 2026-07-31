<?php
use App\Models\Admin;
use App\Models\PatientModel;
use App\Models\DischargeModel;
use App\Models\SaleBillModel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

if (!function_exists('projectTitle')) {
    function projectTitle()
    {
        return 'Sanjeevan Hospital';
    }
}

if (!function_exists('projectUrl')) {
    function projectUrl()
    {
        return '';
    }
}

/** Cache-bust version for static assets — no filemtime() per request */
if (!function_exists('assetVersion')) {
    function assetVersion(): string
    {
        return (string) config('performance.asset_version', '1');
    }
}

/** Master-data cache TTL in seconds */
if (!function_exists('cacheTtl')) {
    function cacheTtl(string $group = 'master'): int
    {
        return (int) config('performance.cache_ttl.' . $group, 3600);
    }
}

if (!function_exists('loginUsername')) {
    function loginUsername()
    {
        // Performance: use session set at login — avoids DB query every call
        $name = Session::get('User_Name');
        if ($name !== null && $name !== '') {
            return $name;
        }
        $UserId = Session::get('UserId');
        if (!$UserId) {
            return '';
        }
        $row = Admin::select('Name')->where('id', $UserId)->first();
        if ($row) {
            Session::put('User_Name', $row->Name);
            return $row->Name;
        }
        return '';
    }
}

if (!function_exists('totalDoctors')) {
    function totalDoctors()
    {
        return Cache::remember('count_total_doctors', cacheTtl('counts'), function () {
            return Admin::count();
        });
    }
}

if (!function_exists('totalPatients')) {
    function totalPatients()
    {
        return Cache::remember('count_total_patients', cacheTtl('counts'), function () {
            return PatientModel::count();
        });
    }
}

if (!function_exists('totalOperations')) {
    function totalOperations()
    {
        return Cache::remember('count_total_operations', cacheTtl('counts'), function () {
            return DischargeModel::count();
        });
    }
}

if (!function_exists('authUser')) {
    function authUser()
    {
        if (session()->has('UserId')) {
            return;
        } ?>
        <script>window.location = "/";</script>
        <?php exit;
    }
}

if (!function_exists('totalOpticalSale')) {
    function totalOpticalSale()
    {
        $CurrDate = date('Y-m-d');
        return Cache::remember('count_optical_sale_' . $CurrDate, cacheTtl('counts'), function () use ($CurrDate) {
            return SaleBillModel::where('SaleDate', $CurrDate)->count();
        });
    }
}

if (!function_exists('opticalOutstandingFromDate')) {
    function opticalOutstandingFromDate(): string
    {
        return '2026-01-01';
    }
}

if (!function_exists('opticalOutstandingBillsQuery')) {
    /**
     * Sale bills with balance pending and no optical receipt yet.
     */
    function opticalOutstandingBillsQuery(?string $asOfDate = null, ?string $fromDate = null)
    {
        $fromDate = $fromDate ?: opticalOutstandingFromDate();

        $query = SaleBillModel::query()
            ->where('Status', 1)
            ->where('NetAmount', '>', 0)
            ->where('SaleDate', '>=', $fromDate)
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('tbl_optical_receipts')
                    ->whereColumn('tbl_optical_receipts.BillNo', 'tbl_sale_bills.BillNo');
            });

        if ($asOfDate) {
            $query->where('SaleDate', '<=', $asOfDate);
        }

        return $query;
    }
}

if (!function_exists('opticalDashboardFromDate')) {
    function opticalDashboardFromDate(): string
    {
        return '2026-07-01';
    }
}

if (!function_exists('applyPendingMakeOrderScope')) {
    /** Sale bills where Make Order checkbox is unchecked (not yet processed on Make Order screen). */
    function applyPendingMakeOrderScope($query)
    {
        return $query->where(function ($q) {
            $q->whereIn('MakeOrder', [0, '0'])->orWhereNull('MakeOrder');
        });
    }
}

if (!function_exists('applyDoneMakeOrderScope')) {
    /** Sale bills where Make Order has been completed on the Make Order screen. */
    function applyDoneMakeOrderScope($query)
    {
        return $query->whereIn('MakeOrder', [2, '2']);
    }
}

if (!function_exists('applyPendingWorkCompletedScope')) {
    /** Make order done, work not yet marked complete on sale bill. */
    function applyPendingWorkCompletedScope($query)
    {
        return applyDoneMakeOrderScope($query)
            ->where(function ($q) {
                $q->whereIn('WorkComplete', [0, '0'])->orWhereNull('WorkComplete');
            });
    }
}

if (!function_exists('isSaleBillMakeOrderDone')) {
    function isSaleBillMakeOrderDone($makeOrder): bool
    {
        return in_array($makeOrder, [2, '2'], true);
    }
}

if (!function_exists('isSaleBillMakeOrderChecked')) {
    function isSaleBillMakeOrderChecked($makeOrder): bool
    {
        return in_array($makeOrder, [1, '1', 'on', 2, '2'], true);
    }
}

if (!function_exists('isSaleBillWorkComplete')) {
    function isSaleBillWorkComplete($workComplete, $makeOrder = null): bool
    {
        return in_array($workComplete, [1, '1', 'on'], true);
    }
}

if (!function_exists('applyWorkCompletedScope')) {
    function applyWorkCompletedScope($query)
    {
        return $query->whereIn('WorkComplete', [1, '1', 'on']);
    }
}

/** Cached tbl_codepresc Code => Marathi map — used by convertMarathi() */
if (!function_exists('prescriptionCodeMap')) {
    function prescriptionCodeMap(): array
    {
        return Cache::remember('master_prescription_codes', cacheTtl('master'), function () {
            return DB::table('tbl_codepresc')->pluck('Marathi', 'Code')->all();
        });
    }
}

/** Clear master/dashboard caches after admin updates settings or master data */
if (!function_exists('clearAppMasterCache')) {
    function clearAppMasterCache(): void
    {
        $keys = [
            'master_city_list',
            'master_state_list',
            'master_drug_list',
            'master_duration_list',
            'master_prescription_codes',
            'master_optical_items',
            'master_ref_docs',
            'master_spec_clinic_names',
            'master_youtube_notes',
            'master_specinst_PlanOfMang',
            'master_specinst_Remark',
            'count_total_doctors',
            'count_total_patients',
            'count_total_operations',
        ];
        foreach ($keys as $key) {
            Cache::forget($key);
        }
        Cache::forget('count_optical_sale_' . date('Y-m-d'));
        Cache::forget('optical_dashboard_stats_' . date('Y-m-d'));
    }
}

if (!function_exists('menuAccessModules')) {
    function menuAccessModules(): array
    {
        return config('menu_access.modules', []);
    }
}

if (!function_exists('menuAccessItemKey')) {
    function menuAccessItemKey(string $section, string $item): string
    {
        return $section . '.' . $item;
    }
}

if (!function_exists('expandLegacyMenuAccess')) {
    function expandLegacyMenuAccess(array $keys): array
    {
        $expanded = [];
        $modules = menuAccessModules();

        foreach ($keys as $key) {
            if ($key === 'all' || $key === 'optical') {
                $expanded[] = $key;
            }

            if (isset($modules[$key])) {
                $expanded[] = $key;
                foreach ($modules[$key]['items'] as $itemKey => $itemLabel) {
                    $expanded[] = menuAccessItemKey($key, $itemKey);
                }
                continue;
            }

            $expanded[] = $key;
        }

        return array_values(array_unique($expanded));
    }
}

if (!function_exists('defaultMenuAccessForType')) {
    function defaultMenuAccessForType(string $type): array
    {
        $defaults = config('menu_access.type_defaults.' . $type, []);
        if ($defaults === '__all__') {
            return expandLegacyMenuAccess(array_merge(config('menu_access.admin_keys', []), ['optical']));
        }

        if (!is_array($defaults) || $defaults === []) {
            return [];
        }

        $expanded = [];
        $modules = menuAccessModules();

        foreach ($defaults as $key) {
            if (isset($modules[$key])) {
                $expanded = array_merge($expanded, expandLegacyMenuAccess([$key]));
                continue;
            }

            $expanded[] = $key;
        }

        return array_values(array_unique($expanded));
    }
}

if (!function_exists('isOpticalUserType')) {
    function isOpticalUserType(?string $type = null): bool
    {
        $type = $type ?? (string) Session::get('UserType', '');

        return in_array($type, ['Optical', 'Optical Admin'], true);
    }
}

if (!function_exists('isOpticalAdminUserType')) {
    function isOpticalAdminUserType(?string $type = null): bool
    {
        $type = $type ?? (string) Session::get('UserType', '');

        return $type === 'Optical Admin';
    }
}

if (!function_exists('isOpticalStaffUserType')) {
    function isOpticalStaffUserType(?string $type = null): bool
    {
        $type = $type ?? (string) Session::get('UserType', '');

        return $type === 'Optical';
    }
}

if (!function_exists('legacyMenuAccess')) {
    function legacyMenuAccess(): array
    {
        $type = (string) Session::get('UserType', '');
        $userId = (string) Session::get('UserId', '');
        $adminUserIds = ['28', '29', '34', '41'];
        $consultUserIds = ['38', '39', '40', '46', '42', '50', '51', '52', '53', '54', '55', '56'];

        if ($type === 'Admin' || in_array($userId, $adminUserIds, true)) {
            return expandLegacyMenuAccess(array_merge(config('menu_access.admin_keys', []), ['optical']));
        }

        if ($type === 'Optical Admin' || $type === 'Optical') {
            return expandLegacyMenuAccess(['optical']);
        }

        if ($type === 'Reception') {
            return defaultMenuAccessForType('Reception');
        }

        if ($type === 'Optometrist') {
            return defaultMenuAccessForType('Optometrist');
        }

        if ($type === 'Consultant') {
            return defaultMenuAccessForType('Consultant');
        }

        return [];
    }
}

if (!function_exists('syncMenuAccessFromDatabase')) {
    function syncMenuAccessFromDatabase(): void
    {
        $userId = Session::get('UserId');
        if (!$userId) {
            return;
        }

        $user = Admin::select('MenuAccess')->find($userId);
        if ($user) {
            Session::put('MenuAccess', $user->MenuAccess);
        }
    }
}

if (!function_exists('hasStoredMenuAccess')) {
    function hasStoredMenuAccess(): bool
    {
        $raw = Session::get('MenuAccess');
        if ($raw === null || $raw === '' || $raw === '[]') {
            return false;
        }

        if (is_array($raw)) {
            return count(array_filter($raw)) > 0;
        }

        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded)) {
            return count(array_filter($decoded)) > 0;
        }

        return count(array_filter(array_map('trim', explode(',', (string) $raw)))) > 0;
    }
}

if (!function_exists('userMenuAccess')) {
    function userMenuAccess(): array
    {
        if (!hasStoredMenuAccess()) {
            return legacyMenuAccess();
        }

        $raw = Session::get('MenuAccess');
        if (is_array($raw)) {
            return normalizeMenuAccessKeys(array_values(array_filter($raw)));
        }

        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded)) {
            return normalizeMenuAccessKeys(array_values(array_filter($decoded)));
        }

        return normalizeMenuAccessKeys(array_values(array_filter(array_map('trim', explode(',', (string) $raw)))));
    }
}

if (!function_exists('normalizeMenuAccessKeys')) {
    function normalizeMenuAccessKeys(array $access): array
    {
        if (in_array('optical.hospital_dashboard', $access, true)) {
            $access[] = 'dashboard.hospital_dashboard';
        }

        return array_values(array_unique($access));
    }
}

if (!function_exists('hasMenuAccess')) {
    function hasMenuAccess(string $key): bool
    {
        return hasSectionMenuAccess($key);
    }
}

if (!function_exists('hasMenuItemAccess')) {
    function hasMenuItemAccess(string $section, string $item): bool
    {
        $access = userMenuAccess();
        if (in_array('all', $access, true)) {
            return true;
        }

        if (in_array($section, $access, true)) {
            return true;
        }

        return in_array(menuAccessItemKey($section, $item), $access, true);
    }
}

if (!function_exists('hasSectionMenuAccess')) {
    function hasSectionMenuAccess(string $section): bool
    {
        $access = userMenuAccess();
        if (in_array('all', $access, true)) {
            return true;
        }

        if (in_array($section, $access, true)) {
            return true;
        }

        $prefix = $section . '.';
        foreach ($access as $key) {
            if (strpos((string) $key, $prefix) === 0) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('hasAnyMenuAccess')) {
    function hasAnyMenuAccess(array $keys): bool
    {
        foreach ($keys as $key) {
            if (hasSectionMenuAccess($key)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('usesCustomMenuAccess')) {
    function usesCustomMenuAccess(): bool
    {
        return hasStoredMenuAccess();
    }
}

if (!function_exists('shouldShowFilteredAdminMenu')) {
    function shouldShowFilteredAdminMenu(): bool
    {
        if (hasStoredMenuAccess()) {
            return hasAnyMenuAccess(config('menu_access.admin_keys', []));
        }

        $userId = (string) Session::get('UserId', '');
        $userType = (string) Session::get('UserType', '');
        $legacyAdminIds = ['28', '29', '34', '41'];

        return in_array($userId, $legacyAdminIds, true)
            || $userType === 'Reception';
    }
}

if (!function_exists('normalizeInputStyle')) {
    function normalizeInputStyle(?string $style): string
    {
        return ($style === 'square') ? 'square' : 'line';
    }
}

if (!function_exists('currentAuthUserId')) {
    function currentAuthUserId(): ?int
    {
        $userId = Session::get('UserId');

        return $userId ? (int) $userId : null;
    }
}

if (!function_exists('canManageUserPassword')) {
    function canManageUserPassword(): bool
    {
        $userType = (string) Session::get('UserType', '');
        if ($userType === 'Admin' || $userType === 'Superadmin') {
            return true;
        }

        $userId = Session::get('UserId');
        if (!$userId) {
            return false;
        }

        $user = Admin::select('Username', 'Type')->find($userId);

        return $user
            && $user->Username === 'superadmin'
            && $user->Type === 'Superadmin';
    }
}

if (!function_exists('canManageDescriptionMaster')) {
    function canManageDescriptionMaster(): bool
    {
        $userType = (string) Session::get('UserType', '');
        $userId = (string) Session::get('UserId', '');

        if (in_array($userType, ['Admin', 'Superadmin'], true)) {
            return true;
        }

        return in_array($userId, ['28', '29'], true);
    }
}

if (!function_exists('getUserInputStyle')) {
    /** Global form input style for all pages (including optoform). */
    function getUserInputStyle(?int $userId = null): string
    {
        $userId = $userId ?? currentAuthUserId();
        if (!$userId) {
            return 'line';
        }

        $user = Admin::select('InputStyle')->where('id', $userId)->first();
        if (!$user) {
            return 'line';
        }

        return normalizeInputStyle($user->InputStyle ?? null);
    }
}

if (!function_exists('getUserOptoInputStyle')) {
    /** @deprecated Use getUserInputStyle(); kept for backwards compatibility. */
    function getUserOptoInputStyle(?int $userId = null): string
    {
        return getUserInputStyle($userId);
    }
}

if (!function_exists('userGlobalInputStyleClass')) {
    function userGlobalInputStyleClass(?int $userId = null): string
    {
        return getUserInputStyle($userId) === 'square' ? 'vn-input-square' : 'vn-input-line';
    }
}

if (!function_exists('userOptoInputStyleClass')) {
    /** @deprecated Use userGlobalInputStyleClass(); kept for backwards compatibility. */
    function userOptoInputStyleClass(?int $userId = null): string
    {
        return userGlobalInputStyleClass($userId);
    }
}

if (!function_exists('dashboardImageMeta')) {
    function dashboardImageMeta(): array
    {
        $path = storage_path('app/dashboard_image.json');
        if (!is_file($path)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }
}

if (!function_exists('dashboardImageUrl')) {
    function dashboardImageUrl(): string
    {
        $meta = dashboardImageMeta();
        if (!empty($meta['filename'])) {
            $relative = 'uploads/dashboard/' . $meta['filename'];
            $full = public_path($relative);
            if (is_file($full)) {
                return url($relative) . '?v=' . filemtime($full);
            }
        }

        return url('dashboard_new.jpeg');
    }
}

if (!function_exists('dashboardImageUpdatedAt')) {
    function dashboardImageUpdatedAt(): ?string
    {
        $meta = dashboardImageMeta();

        return !empty($meta['updated_at']) ? (string) $meta['updated_at'] : null;
    }
}

if (!function_exists('dashboardImageBgColor')) {
    function dashboardImageBgColor(): string
    {
        $meta = dashboardImageMeta();
        $color = trim((string) ($meta['bg_color'] ?? ''));

        if ($color !== '' && preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            return $color;
        }

        return '#e3eef2';
    }
}

if (!function_exists('resolveMysqldumpBinary')) {
    function resolveMysqldumpBinary(): string
    {
        $custom = env('MYSQLDUMP_PATH');
        if ($custom && is_file($custom)) {
            return $custom;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $laragonRoot = rtrim((string) env('LARAGON_ROOT', 'D:\\laragon'), '\\/');
            $mysqlDir = $laragonRoot . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'mysql';
            if (is_dir($mysqlDir)) {
                $matches = glob($mysqlDir . DIRECTORY_SEPARATOR . 'mysql-*' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'mysqldump.exe');
                if (!empty($matches[0]) && is_file($matches[0])) {
                    return $matches[0];
                }
            }
        }

        return 'mysqldump';
    }
}

if (!function_exists('createDatabaseBackup')) {
    function createDatabaseBackup(): array
    {
        $backupDir = storage_path('app/backup');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $filepath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $mysqldump = resolveMysqldumpBinary();
        $user = (string) config('database.connections.mysql.username', env('DB_USERNAME', 'root'));
        $pass = (string) config('database.connections.mysql.password', env('DB_PASSWORD', ''));
        $host = (string) config('database.connections.mysql.host', env('DB_HOST', '127.0.0.1'));
        $database = (string) config('database.connections.mysql.database', env('DB_DATABASE', ''));

        if ($database === '') {
            throw new \RuntimeException('Database name is not configured.');
        }

        if ($mysqldump !== 'mysqldump' && !is_file($mysqldump)) {
            throw new \RuntimeException('mysqldump executable was not found.');
        }

        $command = escapeshellarg($mysqldump)
            . ' --user=' . escapeshellarg($user)
            . ' --host=' . escapeshellarg($host);
        if ($pass !== '') {
            $command .= ' --password=' . escapeshellarg($pass);
        }
        $command .= ' --result-file=' . escapeshellarg($filepath)
            . ' ' . escapeshellarg($database);

        $returnVar = 0;
        $output = [];
        exec($command, $output, $returnVar);

        if ($returnVar !== 0 || !is_file($filepath) || filesize($filepath) === 0) {
            if (is_file($filepath)) {
                unlink($filepath);
            }

            $details = trim(implode(' ', $output));
            $message = 'Database backup failed. Please verify mysqldump and database credentials.';
            if ($details !== '') {
                $message .= ' ' . $details;
            }

            throw new \RuntimeException($message);
        }

        return [
            'filename' => $filename,
            'path' => $filepath,
            'size' => filesize($filepath),
        ];
    }
}

if (!function_exists('html_to_plain_text')) {
    /**
     * Convert rich-text / HTML (consult form Diagnosis, Advice, Remark) to plain text for textarea fields.
     */
    function html_to_plain_text(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $text = (string) $html;
        $text = preg_replace('/<\s*br\s*\/?>/i', "\n", $text);
        $text = preg_replace('/<\/\s*(div|p|li|tr|h[1-6])\s*>/i', "\n", $text);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xc2\xa0", ' ', $text);
        $text = preg_replace("/\r\n|\r/", "\n", $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text);
    }
}

if (!function_exists('ot_schedule_plain_narrative_fields')) {
    /** Strip HTML from OT schedule narrative fields in an array payload. */
    function ot_schedule_plain_narrative_fields(array $payload): array
    {
        foreach (['Diagnosis', 'Advice', 'SmsAdvice', 'SpecialInstruction', 'OperationPlanned'] as $field) {
            if (array_key_exists($field, $payload) && $payload[$field] !== null && $payload[$field] !== '') {
                $payload[$field] = html_to_plain_text((string) $payload[$field]);
            }
        }

        return $payload;
    }
}

if (!function_exists('consultantPrintSignFromUserId')) {
    function consultantPrintSignFromUserId($userId): array
    {
        $defaults = [
            'DocName' => '',
            'DocSign' => '',
            'DocSignWidth' => 130,
            'DocSignHeight' => 45,
        ];

        if ($userId === null || $userId === '') {
            return $defaults;
        }

        $result = \Illuminate\Support\Facades\DB::table('tbl_users')
            ->select('Name', 'DigitalSign', 'DigitalSignWidth', 'DigitalSignHeight')
            ->where('id', $userId)
            ->first();

        if (!$result) {
            return $defaults;
        }

        $width = (int) ($result->DigitalSignWidth ?? 130);
        $height = (int) ($result->DigitalSignHeight ?? 45);

        return [
            'DocName' => $result->Name ?? '',
            'DocSign' => $result->DigitalSign ?? '',
            'DocSignWidth' => $width > 0 ? $width : 130,
            'DocSignHeight' => $height > 0 ? $height : 45,
        ];
    }
}

if (!function_exists('canApproveOtScheduled')) {
    function canApproveOtScheduled(): bool
    {
        $sessionValue = Session::get('OtScheduledApproval');
        if ($sessionValue !== null && $sessionValue !== '') {
            return (int) $sessionValue === 1;
        }

        $userId = Session::get('UserId');
        if (!$userId) {
            return false;
        }

        $user = \App\Models\Admin::select('OtScheduledApproval')->find($userId);

        return $user && (int) ($user->OtScheduledApproval ?? 0) === 1;
    }
}

if (!function_exists('canUpdateBackDate')) {
    function canUpdateBackDate(): bool
    {
        $sessionValue = Session::get('CanUpdateBackDate');
        if ($sessionValue !== null && $sessionValue !== '') {
            return (int) $sessionValue === 1;
        }

        $userId = Session::get('UserId');
        if (!$userId) {
            return false;
        }

        if (!\Illuminate\Support\Facades\Schema::hasColumn('tbl_users', 'CanUpdateBackDate')) {
            return false;
        }

        $user = \App\Models\Admin::select('CanUpdateBackDate')->find($userId);

        return $user && (int) ($user->CanUpdateBackDate ?? 0) === 1;
    }
}

if (!function_exists('isBackDatedVisit')) {
    function isBackDatedVisit($visitDate): bool
    {
        $visitDate = substr(trim((string) $visitDate), 0, 10);
        if ($visitDate === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $visitDate)) {
            return false;
        }

        return $visitDate < date('Y-m-d');
    }
}

if (!function_exists('assertCanSaveVisitDate')) {
    /**
     * Returns null when save is allowed, or an error message when blocked.
     */
    function assertCanSaveVisitDate($visitDate): ?string
    {
        if (isBackDatedVisit($visitDate) && !canUpdateBackDate()) {
            return 'You are not allowed to save or update back-dated records.';
        }

        return null;
    }
}

if (!function_exists('otScheduleApprovalLabel')) {
    function otScheduleApprovalLabel(int $status): string
    {
        return match ($status) {
            1 => 'Verified',
            2 => 'Approved',
            default => 'Pending',
        };
    }
}

if (!function_exists('otScheduledSettingsMeta')) {
    function otScheduledSettingsMeta(): array
    {
        $path = storage_path('app/ot_scheduled_settings.json');
        if (!is_file($path)) {
            return ['approval_required' => 1];
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? $data : ['approval_required' => 1];
    }
}

if (!function_exists('otScheduledApprovalRequired')) {
    function otScheduledApprovalRequired(): bool
    {
        $meta = otScheduledSettingsMeta();

        return (int) ($meta['approval_required'] ?? 1) === 1;
    }
}

if (!function_exists('saveOtScheduledSettings')) {
    function saveOtScheduledSettings(array $data): void
    {
        $path = storage_path('app/ot_scheduled_settings.json');
        \Illuminate\Support\Facades\File::put(
            $path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }
}
