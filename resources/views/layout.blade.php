<div style="background-color: red; width: 100%; height: 100px; margin-bottom: 10px;"></div>
@includeIf('header2');

<div class="layoutContainer" style="display: flex">
    @yield('content')
    @yield('sidebar')
</div>
<div style="background-color: green; width: 100%; height: 100px; margin-bottom: 10px;"></div>
