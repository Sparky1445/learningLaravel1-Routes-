<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users File</title>
</head>

<body>
    {!! $code !!}
    <h1>{{ $username }}</h1>
    <h1>{{ $age }}</h1>
    @foreach ($names as $id => $details)
        <h3>{{ $id }} : {{ $details['name'] }} , {{ $details['age'] }} , {{ $details['city'] }} </h3>
        <a href="{{ route('view.user', $id) }}">View User</a>
    @endforeach
</body>

</html>
