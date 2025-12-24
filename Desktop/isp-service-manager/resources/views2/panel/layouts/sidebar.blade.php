<style>
    .logout-btn:hover {
    background-color: rgba(255, 0, 0, 0.08);
}
 
</style>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme d-flex flex-column">

    {{-- Brand --}}
    <div class="app-brand demo">
        <a href="{{ route('panel.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span style="font-weight:800;">ISP</span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold">پنل مدیریت</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    {{-- Menu --}}
    <ul class="menu-inner py-1 flex-grow-1 d-flex flex-column">

        <li class="menu-item {{ request()->routeIs('panel.dashboard') ? 'active' : '' }}">
            <a href="{{ route('panel.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-dashboard"></i>
                <div>داشبورد</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('panel.requests.*') ? 'active' : '' }}">
            <a href="{{ route('panel.requests.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-list-check"></i>
                <div>درخواست‌ها</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('panel.services.*') ? 'active' : '' }}">
            <a href="{{ route('panel.services.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-wifi"></i>
                <div>سرویس‌ها</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('panel.excel.*') ? 'active' : '' }}">
            <a href="{{ route('panel.excel.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-file-spreadsheet"></i>
                <div>اکسل</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('panel.visit_days.*') ? 'active' : '' }}">
            <a href="{{ route('panel.visit_days.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-calendar-event"></i>
                <div>تنظیم روزهای مراجعه</div>
            </a>
        </li>

        {{-- Spacer --}}
        <li class="mt-auto"></li>

        {{-- Logout --}}
        <li class="menu-item">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit"
                    class="menu-link btn btn-link w-100 text-start d-flex align-items-center text-danger logout-btn"
                    style="text-decoration:none;">
                    <i class="menu-icon tf-icons ti ti-logout text-danger"></i>
                    <div>خروج</div>
                </button>
            </form>
        </li>

    </ul>
</aside>
