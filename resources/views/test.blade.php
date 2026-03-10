@php
    $fruits = ['Apple', 'Banana', 'Grapes', 'Mango'];
@endphp

<script>
    let data = @json($fruits); //This is how we pass data to Javascript through laravel

    // We can also send data using blade template
    // let data = {{ Js::from($fruits) }};
    // console.log(data);
    data.forEach(element => {
        console.log(element);
    });
</script>
