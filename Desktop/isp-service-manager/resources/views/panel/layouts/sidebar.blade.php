<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('panel.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                {{-- لوگو خودت --}}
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

    <ul class="menu-inner py-1">

        <li class="menu-item {{ request()->routeIs('panel.dashboard') ? 'active' : '' }}">
            <a href="{{ route('panel.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-dashboard"></i>
                <div>داشبورد</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('panel/requests*') ? 'active' : '' }}">
            <a href="{{ route('panel.requests.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-list-check"></i>
                <div>درخواست‌ها</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('panel/services*') ? 'active' : '' }}">
            <a href="{{ route('panel.services.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-wifi"></i>
                <div>سرویس‌ها</div>
            </a>
        </li>

        <li class="menu-item">
            <form action="{{ route('logout') }}" method="post" class="m-0">
                @csrf
                <button type="submit" class="menu-link btn btn-link p-0 text-start w-100" style="text-decoration:none;">
                    <i class="menu-icon tf-icons ti ti-logout"></i>
                    <div>خروج</div>
                </button>
            </form>
        </li>

    </ul>
</aside>
