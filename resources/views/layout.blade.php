<div style="background-color: red; width: 100%; height: 100px; margin-bottom: 10px;"></div>
@includeIf('header2');

<div class="layoutContainer" style="display: flex">
    @yield('content')
    @yield('sidebar')

    {{-- we can also give a default value , for eg 
    @yield('footer', '<div style="background-color: green; width: 100%; height: 100px; margin-bottom: 10px;"></div>')
    now , if the yield couldnt find the footer file, it will use the default value to make footer 
    --}}

    {{-- Errorfree way to do the same:
    @hasSection('content')
        yield('content') 
    else
        <div> NO content found </div>
    @endif --}}
</div>
<div style="background-color: green; width: 100%; height: 100px; margin-bottom: 10px;"></div>
