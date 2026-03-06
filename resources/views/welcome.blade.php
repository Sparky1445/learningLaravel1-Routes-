<h1>Home: First Project</h1>

{{ 5 + 9 }}

<br><br>

{!! '<h1>Hello World! </h1>' !!}

{{-- This is a comment in blade template --}}

@php
    $user = ['Atharwa', 'Rahul', 'Rahil', 'Somnath'];
    $value = 4;
@endphp


<ul>
    @foreach ($user as $item)
        <li> {{ $loop->iteration }} - {{ $item }}</li>
    @endforeach
</ul>

@if ($value > 5)
    <h1>Value is greater than 5</h1>
@elseif($value == 5)
    <h1>The value is exactly 5</h1>
@else
    <h1>Value is less than 5</h1>
@endif

@for ($i = 0; $i <= 5; $i++)
    <button> {{ $i }} </button>
@endfor

@switch($value)
    @case(1)
        <button> 1 </button>
    @case(4)
        <button> Thats my Boy! </button>
    @endswitch




    @isset($value)
        <h1>This is a isset checker!</h1>
    @endisset

    @empty($value)
        <h1>This is empty checker! </h1>
    @endempty

    @forelse ($user as $item)
        <h2>{{ $item }}</h2>
    @empty
        <p> No user!</p>
    @endforelse
