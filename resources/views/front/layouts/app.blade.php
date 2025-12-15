<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Bina.az</title>
    <link rel="stylesheet" href="{{asset('front/assets/css/style.css')}}" />
    <link rel="stylesheet" href="{{asset('front/assets/css/pr-detail.css')}}">
    <link rel="stylesheet" href="{{asset('front/assets/css/ag-detail.css')}}">
    <link rel="stylesheet" href="{{asset('front/assets/css/complex-detail.css')}}">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/regular.min.css" rel="stylesheet">

</head>
<body>

@include('front.partials.nav')
@include('front.partials.category')

@yield('content')

@include('front.partials.footer')

<script src="{{ asset('front/assets/js/favorite.js') }}"></script>
<script src="{{ asset('front/assets/js/image-carousel.js') }}"></script>

</body>
</html>
