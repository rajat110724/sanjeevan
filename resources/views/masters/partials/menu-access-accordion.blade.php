<style>
    .menu-access-table th,
    .menu-access-table td {
        vertical-align: middle;
        padding: 0.5rem 0.75rem;
    }
    .menu-access-table .module-row {
        background: #f8f9fa;
        cursor: pointer;
    }
    .menu-access-table .toggle-icon {
        display: inline-block;
        width: 18px;
        font-weight: bold;
        margin-right: 6px;
    }
    .menu-access-submenu-row {
        background: #fff;
    }
    .menu-access-submenu-head {
        background: #eef2f7;
        font-weight: 600;
    }
</style>

<div class="table-responsive border rounded">
    <table class="table table-sm mb-0 menu-access-table">
        <thead>
            <tr>
                <th>Module / Screen</th>
                <th class="text-center" style="width: 90px;">View</th>
            </tr>
        </thead>
        <tbody>
            @foreach(config('menu_access.modules') as $moduleKey => $module)
            <tr class="module-row" data-module="{{ $moduleKey }}">
                <td>
                    <span class="toggle-icon" data-toggle-module="{{ $moduleKey }}">+</span>
                    <strong>{{ $module['label'] }}</strong>
                </td>
                <td class="text-center">
                    <input type="checkbox" class="menu-module-checkbox"
                        id="menu_module_{{ $moduleKey }}"
                        data-module="{{ $moduleKey }}">
                </td>
            </tr>
            <tr class="menu-access-submenu-head d-none" data-submenu-head="{{ $moduleKey }}">
                <td class="pl-5">Sub-menu</td>
                <td class="text-center">View</td>
            </tr>
            @foreach($module['items'] as $itemKey => $itemLabel)
            <tr class="menu-access-submenu-row d-none" data-submenu="{{ $moduleKey }}">
                <td class="pl-5">{{ $itemLabel }}</td>
                <td class="text-center">
                    <input type="checkbox" class="menu-item-checkbox"
                        id="menu_item_{{ $moduleKey }}_{{ $itemKey }}"
                        name="MenuAccess[]"
                        value="{{ $moduleKey }}.{{ $itemKey }}"
                        data-module="{{ $moduleKey }}">
                </td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>
</div>
