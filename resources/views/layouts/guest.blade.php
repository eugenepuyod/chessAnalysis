<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="/css/chessboard-1.0.0.min.css" />
        <style>
            #arrows {
                transition: opacity 0.5s ease;
                opacity: 1;
            }
            #arrows.hidden {
                opacity: 0;
                pointer-events: none; /* Prevent interaction when hidden */
            }
        </style>
        <?php 
            // $boardBgImage = url('img/200.png');
            $boardBgImage = "";
            if(!empty($boardBgImage)){
                echo "<style>
                    .white-1e1d7 {
                        background-color: unset;
                    }
                    .black-3c85d {
                        background-color: unset;
                    }
                </style>";
            }
        ?>

        <script>
            var boardBgImage = "{{ $boardBgImage }}";
            var boardBgUrl = "";
            var boardBgClasses = [];
            if(boardBgImage){
                boardBgUrl = "url('"+boardBgImage+"')";
                boardBgClasses = [
                    'bg-contain',
                    'bg-center',
                    'bg-no-repeat'
                ];
            }
            
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
            <div>
                <a href="/" wire:navigate>
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
