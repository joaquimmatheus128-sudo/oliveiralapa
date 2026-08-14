<!DOCTYPE html>
<html lang="pt-br">

<head>
    @include('partials.head')
</head>

<body>
    @include('site.home.preloader')
    @include('site.home.magiccursor')

    @include('partials.topo')

    <main>
        @yield('content')
    </main>

    @include('partials.rodape')

    @include('site.home.scroolup')

    @include('partials.script')
</body>

</html>
