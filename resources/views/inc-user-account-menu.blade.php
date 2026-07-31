@php
    $accountMenuName = trim((string) (Session::get('User_Name') ?: loginUsername()));
    if ($accountMenuName === '') {
        $accountMenuName = 'Account';
    }
@endphp
<li class="sidenav-item vn-user-account-menu">
    <a href="javascript:" class="sidenav-link sidenav-toggle">
        <div>{{ $accountMenuName }}</div>
    </a>
    <ul class="sidenav-menu">
        <li class="sidenav-item">
            <a href="javascript:void(0)" onclick="openNewWindow('my-profile','700', '900', '20', '40', '20', '40')" class="sidenav-link">
                <div>My Profile</div>
            </a>
        </li>
        <li class="sidenav-item">
            <a href="/{{ projectUrl() }}changePassword" class="sidenav-link">
                <div>Change Password</div>
            </a>
        </li>
        <li class="sidenav-item">
            <a href="/{{ projectUrl() }}logout" class="sidenav-link">
                <div>Logout</div>
            </a>
        </li>
    </ul>
</li>
