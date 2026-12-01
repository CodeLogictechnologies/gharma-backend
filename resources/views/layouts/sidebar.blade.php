<style>
    .menu-vertical .menu-header::before {
        display: none !important;
    }

    .menu-vertical .menu-header {
        padding-left: 1.5rem;
    }
</style>
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img style="width: 200px;" src="{{ asset('assets/img/sidebar/logo.png') }}" alt="logo">
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div>Dashboard</div>
            </a>
        </li>


        {{-- ===================== PROFILE MANAGE ===================== --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Profile Manage</span>
        </li>

        <!-- Create Company -->
        @can('view.organization')
            <li class="menu-item {{ request()->routeIs('organization') ? 'active' : '' }}">
                <a href="{{ route('organization') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-buildings"></i>
                    <div>Create Company</div>
                </a>
            </li>
        @endcan

        <!-- Create Users -->
        {{-- @can('view.user') --}}
        <li class="menu-item {{ request()->routeIs('user') ? 'active' : '' }}">
            <a href="{{ route('user') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div>Create Users</div>
            </a>
        </li>
        {{-- @endcan --}}

        <!-- Create Driver -->
        @can('view.driver')
            <li class="menu-item {{ request()->routeIs('driver') ? 'active' : '' }}">
                <a href="{{ route('driver') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-car"></i>
                    <div>Create Driver</div>
                </a>
            </li>
        @endcan

        <!-- Assign Driver -->
        @can('view.assign-driver')
            <li class="menu-item {{ request()->routeIs('assign.driver') ? 'active' : '' }}">
                <a href="{{ route('assign.driver') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-package"></i>
                    <div>Assign Driver</div>
                </a>
            </li>
        @endcan

        {{-- ===================== INVENTORY ===================== --}}
        @canany(['view.store', 'view.vendor', 'view.inventory', 'view.purchase-voucher', 'view.purchase-return'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Inventory</span>
            </li>
        @endcanany

        <!-- Warehouse -->
        @can('view.store')
            <li class="menu-item {{ request()->routeIs('store') ? 'active' : '' }}">
                <a href="{{ route('store') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-store"></i>
                    <div>Warehouse</div>
                </a>
            </li>
        @endcan

        <!-- Vendor -->
        @can('view.vendor')
            <li class="menu-item {{ request()->routeIs('vendor.*') ? 'active' : '' }}">
                <a href="{{ route('vendor.info') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-group"></i>
                    <div>Vendor</div>
                </a>
            </li>
        @endcan

  
        <!-- Purchase -->
        @can('view.purchase-voucher')
            <li class="menu-item {{ request()->routeIs('purchase-voucher', 'purchase-voucher.*') ? 'active' : '' }}">
                <a href="{{ route('purchase-voucher') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-file"></i>
                    <div>Purchase</div>
                </a>
            </li>
        @endcan

        <!-- Purchase Return -->
        @can('view.purchase-return')
            <li class="menu-item {{ request()->routeIs('purchase-return', 'purchase-return.*') ? 'active' : '' }}">
                <a href="{{ route('purchase-return') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-transfer-alt"></i>
                    <div>Purchase Return</div>
                </a>
            </li>
        @endcan

        {{-- ===================== SALES ===================== --}}
        @canany(['view.sales', 'view.sales-return', 'view.order'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Sales</span>
            </li>
        @endcanany

        <!-- Sales -->
        @can('view.sales')
            <li class="menu-item {{ request()->routeIs('sales', 'sales.*') ? 'active' : '' }}">
                <a href="{{ route('sales') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cart-alt"></i>
                    <div>Sales</div>
                </a>
            </li>
        @endcan

        <!-- Sales Return -->
        @can('view.sales-return')
            <li class="menu-item {{ request()->routeIs('sales-return', 'sales-return.*') ? 'active' : '' }}">
                <a href="{{ route('sales-return') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-revision"></i>
                    <div>Sales Return</div>
                </a>
            </li>
        @endcan



        {{-- ===================== REPORT ===================== --}}
        @canany(['view.report-sales', 'view.inventory-report', 'view.heatmap'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Report</span>
            </li>
        @endcanany


        <!-- Order (not in the outline - kept so the page stays reachable) -->
        @can('view.order')
            <li class="menu-item {{ request()->routeIs('order') ? 'active' : '' }}">
                <a href="{{ route('order') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cart"></i>
                    <div>Order Details</div>
                </a>
            </li>
        @endcan

              <!-- Stock -->
        @can('view.inventory')
            <li class="menu-item {{ request()->routeIs('inventory') ? 'active' : '' }}">
                <a href="{{ route('inventory') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-building-house"></i>
                    <div>Stock Details</div>
                </a>
            </li>
        @endcan

        

        <!-- Sales Report -->
        @can('view.report-sales')
            <li class="menu-item {{ request()->routeIs('report.sales') ? 'active' : '' }}">
                <a href="{{ route('report.sales') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-trending-up"></i>
                    <div>Sales Analysis</div>
                </a>
            </li>
        @endcan

        <!-- Inventory Report -->
        @can('view.inventory-report')
            <li class="menu-item {{ request()->routeIs('inventory.report') ? 'active' : '' }}">
                <a href="{{ route('inventory.report') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-package"></i>
                    <div>Inventory Analysis</div>
                </a>
            </li>
        @endcan

        <!-- Client Order (Heatmap) -->
        @can('view.heatmap')
            <li class="menu-item {{ request()->routeIs('admin.heatmap.index') ? 'active' : '' }}">
                <a href="{{ route('admin.heatmap.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-map-alt"></i>
                    <div>Client Order (Heatmap)</div>
                </a>
            </li>
        @endcan



        {{-- ===================== SETTING ===================== --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Setting</span>
        </li>

        <!-- Setting > Inventory -->
        @canany(['view.category', 'view.brand', 'view.variation-attribute', 'view.unit', 'view.item'])
            <li
                class="menu-item {{ request()->routeIs('category', 'brand', 'variation-attribute', 'unit', 'item') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-category"></i>
                    <div>Inventory</div>
                </a>
                <ul class="menu-sub">
                    @can('view.category')
                        <li class="menu-item {{ request()->routeIs('category') ? 'active' : '' }}">
                            <a href="{{ route('category') }}" class="menu-link">
                                <div>Category</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.brand')
                        <li class="menu-item {{ request()->routeIs('brand') ? 'active' : '' }}">
                            <a href="{{ route('brand') }}" class="menu-link">
                                <div>Brand</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.variation-attribute')
                        <li class="menu-item {{ request()->routeIs('variation-attribute') ? 'active' : '' }}">
                            <a href="{{ route('variation-attribute') }}" class="menu-link">
                                <div>Variation Attributes</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.unit')
                        <li class="menu-item {{ request()->routeIs('unit') ? 'active' : '' }}">
                            <a href="{{ route('unit') }}" class="menu-link">
                                <div>Unit</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.item')
                        <li class="menu-item {{ request()->routeIs('item') ? 'active' : '' }}">
                            <a href="{{ route('item') }}" class="menu-link">
                                <div>Item</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        <!-- Setting > User -->
        <li
            class="menu-item {{ request()->routeIs('role', 'permission', 'organization.access', 'organization.role') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user-check"></i>
                <div>User Setup</div>
            </a>
            <ul class="menu-sub">
                {{-- @can('view.role') --}}
                <li class="menu-item {{ request()->routeIs('role') ? 'active' : '' }}">
                    <a href="{{ route('role') }}" class="menu-link">
                        <div>Role</div>
                    </a>
                </li>
                {{-- @endcan --}}

                {{-- @can('view.permission') --}}
                <li class="menu-item {{ request()->routeIs('permission') ? 'active' : '' }}">
                    <a href="{{ route('permission') }}" class="menu-link">
                        <div>Permission</div>
                    </a>
                </li>
                {{-- @endcan --}}

                @can('view.organization-access')
                    <li class="menu-item {{ request()->routeIs('organization.access') ? 'active' : '' }}">
                        <a href="{{ route('organization.access') }}" class="menu-link">
                            <div>User-Wise Module Assign</div>
                        </a>
                    </li>
                @endcan

                {{-- @can('view.organization-role') --}}
                <li class="menu-item {{ request()->routeIs('organization.role') ? 'active' : '' }}">
                    <a href="{{ route('organization.role') }}" class="menu-link">
                        <div>Org Wise Module Assign</div>
                    </a>
                </li>
                {{-- @endcan --}}
            </ul>
        </li>

        <!-- Setting > Home Tab Setup -->
        @can('view.hometab')
            <li class="menu-item {{ request()->routeIs('hometab') ? 'active' : '' }}">
                <a href="{{ route('hometab') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div>Home Tab Setup</div>
                </a>
            </li>
        @endcan

        <!-- Setting > Promotional Banners -->
        {{-- @can('view.promotion') --}}
        <li class="menu-item {{ request()->routeIs('promotion') ? 'active' : '' }}">
            <a href="{{ route('promotion') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-purchase-tag-alt"></i>
                <div>Promotional Banners</div>
            </a>
        </li>
        {{-- @endcan --}}

        <!-- Setting > Finance -->
        @canany(['view.fiscalyear', 'view.org-fiscalyear', 'view.retailer', 'view.wholesaler'])
            <li
                class="menu-item {{ request()->routeIs('fiscalyear', 'org-fiscalyear.*', 'retailer', 'wholesaler') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-dollar-circle"></i>
                    <div>Finance</div>
                </a>
                <ul class="menu-sub">
                    @can('view.fiscalyear')
                        <li class="menu-item {{ request()->routeIs('fiscalyear') ? 'active' : '' }}">
                            <a href="{{ route('fiscalyear') }}" class="menu-link">
                                <div>Fiscal Year</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.org-fiscalyear')
                        <li class="menu-item {{ request()->routeIs('org-fiscalyear.*') ? 'active' : '' }}">
                            <a href="{{ route('org-fiscalyear.index') }}" class="menu-link">
                                <div>Fiscal Year (Org Wise)</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.retailer')
                        <li class="menu-item {{ request()->routeIs('retailer') ? 'active' : '' }}">
                            <a href="{{ route('retailer') }}" class="menu-link">
                                <div>Retailer Price</div>
                            </a>
                        </li>
                    @endcan
                    {{-- @can('view.wholesaler') --}}
                    <li class="menu-item {{ request()->routeIs('wholesaler') ? 'active' : '' }}">
                        <a href="{{ route('wholesaler') }}" class="menu-link">
                            <div>Wholesaler Price</div>
                        </a>
                    </li>
                    {{-- @endcan --}}
                </ul>
            </li>
        @endcanany

        <!-- Setting > Discount & Coupon Setup -->
        @canany(['view.discount', 'view.loyalty', 'view.coupon'])
            <li class="menu-item {{ request()->routeIs('discount', 'loyalty', 'coupon') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-purchase-tag"></i>
                    <div>Discount & Coupon Setup</div>
                </a>
                <ul class="menu-sub">
                    @can('view.discount')
                        <li class="menu-item {{ request()->routeIs('discount') ? 'active' : '' }}">
                            <a href="{{ route('discount') }}" class="menu-link">
                                <div>Discount</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.loyalty')
                        <li class="menu-item {{ request()->routeIs('loyalty') ? 'active' : '' }}">
                            <a href="{{ route('loyalty') }}" class="menu-link">
                                <div>Loyalty</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.coupon')
                        <li class="menu-item {{ request()->routeIs('coupon') ? 'active' : '' }}">
                            <a href="{{ route('coupon') }}" class="menu-link">
                                <div>Coupon</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        <!-- Setting > Term & Policy -->
        @canany(['view.refunds-policy', 'view.terms-conditions'])
            <li class="menu-item {{ request()->routeIs('refunds.policy', 'terms.conditions') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-file-blank"></i>
                    <div>Term & Policy</div>
                </a>
                <ul class="menu-sub">
                    @can('view.refunds-policy')
                        <li class="menu-item {{ request()->routeIs('refunds.policy') ? 'active' : '' }}">
                            <a href="{{ route('refunds.policy') }}" class="menu-link">
                                <div>Return & Refund Policy</div>
                            </a>
                        </li>
                    @endcan
                    @can('view.terms-conditions')
                        <li class="menu-item {{ request()->routeIs('terms.conditions') ? 'active' : '' }}">
                            <a href="{{ route('terms.conditions') }}" class="menu-link">
                                <div>Terms Conditions & Privacy Policy</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

    </ul>
</aside>
