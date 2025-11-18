<!doctype html>
<html lang="{{ config('app.locale') }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ config('app.name') }} | @yield('title')</title>
    <meta name="description" content="@yield('description')">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preload" href="{{  \Illuminate\Support\Facades\URL::asset('js/app.js') }}" as="script">
</head>
<body>
    <div id="app"></div>
    <script>
        window.credits = @php echo $credits; @endphp
    </script>

    <script src="{{  \Illuminate\Support\Facades\URL::asset('js/app.js') }}" ></script>
</body>




