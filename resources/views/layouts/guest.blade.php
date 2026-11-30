{{-- Esta es una plantilla base que utilizan otros archivo como login/register todos archivos de la carpeta auth
para que el contenido de esos archivose ancle a traves del socket "$slot", es un contenedor dinamico de contenido --}}
{{-- Plantilla base adaptada a Bootstrap 5 vía CDN --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://bunny.net">
    <link href="https://bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light text-dark" style="font-family: 'Figtree', sans-serif;">
    <div class="min-vh-100 d-flex flex-column justify-content-sm-center align-items-center pt-4 pt-sm-0">
        <div>
            <a href="/">
                <x-application-logo class="text-secondary" style="width: 80px; height: 80px; fill: currentColor;" />
            </a>
        </div>

        <div class="w-100 mt-4 px-4 py-3 bg-white shadow-sm overflow-hidden rounded-3" style="max-width: 28rem;">
            {{ $slot }}
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN (incluye Popper) -->
    <script src="https://jsdelivr.net" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>
