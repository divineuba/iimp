<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel=icon href={{ asset('public/assets/images/favicon.ico') }}>

    <title>IITA IIMP</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('public/assets/styles/css/themes/lite-purple.min.css')}}">
</head>

<body>
    <div class="auth-layout-wrap" style="background-image: url({{asset('/public/assets/images/photo-wide-4.jpg')}})">

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>

<script src="{{asset('public/assets/js/common-bundle-script.js')}}"></script>

<script src="{{asset('public/assets/js/script.js')}}"></script>
</html>
