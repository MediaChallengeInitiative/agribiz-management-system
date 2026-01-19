<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

@include('layouts.partials.admin-head')

<body data-theme="light" class="font-nunito">
<div id="wrapper" class="theme-cyan">

    {{-- Page Loader --}}
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="m-t-30">
                <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg">
                    <i class="fas fa-seedling text-white text-2xl"></i>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>

    @include('layouts.partials.admin-navbar')

    @include('layouts.partials.admin-sidebar')

    {{-- Quick actions sidebar --}}
    <div class="right_icon_bar" role="complementary" aria-label="Quick actions">
        <ul>
            <li><a href="{{ route('farmers.index') }}" aria-label="Farmers"><i class="fa fa-users"></i></a></li>
            <li><a href="{{ route('loans.index') }}" aria-label="Loans"><i class="fa fa-hand-holding-usd"></i></a></li>
            <li><a href="{{ route('purchases.index') }}" aria-label="Purchases"><i class="fa fa-shopping-cart"></i></a></li>
            <li><a href="{{ route('sales.index') }}" aria-label="Sales"><i class="fa fa-cash-register"></i></a></li>
            <li><a href="{{ route('inventory.index') }}" aria-label="Inventory"><i class="fa fa-warehouse"></i></a></li>
            <li><a href="{{ route('employees.index') }}" aria-label="Employees"><i class="fa fa-user-tie"></i></a></li>
            <li><a href="{{ route('settings.index') }}" aria-label="Settings"><i class="fa fa-cog"></i></a></li>
            <li><a href="javascript:void(0);" aria-label="Add new"><i class="fa fa-plus"></i></a></li>
            <li><a href="javascript:void(0);" class="right_icon_btn" aria-label="Toggle sidebar"><i class="fa fa-angle-right"></i></a></li>
        </ul>
    </div>

    {{-- Main page content body part --}}
    <div id="main-content">
        <div class="container-fluid">
            @yield('content')
         </div>
    </div>

</div>

{{-- Include Global Modals --}}
@include('layouts.partials.admin-modals')

@include('layouts.partials.admin-scripts')

</body>
</html>