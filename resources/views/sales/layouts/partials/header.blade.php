<!-- BEGIN: Header-->
<nav class="header-navbar navbar-expand-lg navbar navbar-with-menu floating-nav navbar-light navbar-shadow">
    <div class="navbar-wrapper">
        <div class="navbar-container content">
            <div class="navbar-collapse" id="navbar-mobile">
                <div class="mr-auto float-left bookmark-wrapper d-flex align-items-center">
                    <ul class="nav navbar-nav">
                        <li class="nav-item mobile-menu d-xl-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ficon feather icon-menu"></i></a></li>
                    </ul>
                    <ul class="nav navbar-nav">
                        <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand"><i class="ficon feather icon-maximize"></i></a></li>
                    </ul>
                </div>
                <ul class="nav navbar-nav float-right">
                    <li class="dropdown dropdown-user nav-item">
                        <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                            <div class="user-nav d-sm-flex d-none"><span class="user-name text-bold-600">{!! auth()->user()->name !!}</span></div>
                            <span>
                                @if (auth()->user()->image != '' && file_exists(uploadsDir('admin') . auth()->user()->image))
                                    <img class="round" src="{!! asset(uploadsDir('admin') . auth()->user()->image) !!}" alt="avatar" height="40" width="40">
                                @else
                                    <img class="round" src="{!! asset('assets/admin/app-assets/images/portrait/small/avatar-s-11.jpg') !!}" alt="avatar" height="40" width="40">
                                @endif
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#"><i class="feather icon-user"></i> Edit Profile</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="javascript:;" onclick="logout()"><i class="feather icon-power"></i> Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<!-- END: Header-->

@if(auth()->user()->hasRole('salesperson'))
    <!-- BEGIN: Main Menu for Salesperson -->
    <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto">
                    <a class="navbar-brand" href="#">
                        <div class="brand-logo">
                            <h1>ERP System</h1>
                        </div>
                    </a>
                </li>
                <li class="nav-item nav-toggle">
                    <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                        <i class="feather icon-x d-block d-xl-none font-medium-4 primary toggle-icon"></i>
                        <i class="toggle-icon feather icon-disc font-medium-4 d-none d-xl-block collapse-toggle-icon primary" data-ticon="icon-disc"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="shadow-bottom"></div>
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

                <li class="nav-item {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                    <a href="{{ url('/sales/dashboard') }}">
                        <i class="feather icon-home"></i>
                        <span class="menu-title" data-i18n="Dashboard">Dashboard</span>
                    </a>
                </li>

                <li class="navigation-header"><span>Modules</span></li>

                <li class="nav-item {{ request()->segment(2) == 'customers' ? 'active' : '' }}">
                    <a href="#"><i class="feather icon-user"></i><span class="menu-title" data-i18n="User">Customers</span></a>
                    <ul class="menu-content">
                        <li class="{{ request()->segment(2) == 'customers' && request()->segment(3) != 'create' ? 'active' : '' }}">
                            <a href="{{ route('sales.customers.index') }}"><i class="feather icon-list"></i><span class="menu-item">List</span></a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ request()->segment(2) == 'invoices' ? 'active' : '' }}"> <a href="#"><i class="feather icon-shopping-bag"></i><span class="menu-title" data-i18n="User">Invoice</span></a>
                    <ul class="menu-content">
                        <li class="{{ request()->segment(2) == 'invoices' && request()->segment(3) == 'create' ? 'active' : '' }}">
                            <a href="{{ route('sales.invoices.create') }}"><i class="feather icon-plus"></i><span class="menu-item" data-i18n="List">Add New</span></a>
                        </li>
                        <li class="{{ request()->segment(2) == 'invoices' && request()->segment(3) != 'create' ? 'active' : '' }}">
                            <a href="{{ route('sales.invoices.index') }}"><i class="feather icon-list"></i><span class="menu-item" data-i18n="View">List</span></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <!-- END: Main Menu for Salesperson -->

    {{-- admin Sidebar --}}
@elseif(auth()->user()->hasRole('admin'))
    @include('admin.layouts.partials.header')

    {{-- Manager Sidebar --}}
@elseif(auth()->user()->hasRole('manager'))
    @include('manager.layouts.partials.header')
@endif
