<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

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
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen" style="background-color:#312e2b">
            <main>
                {{ $slot }}
            </main>
        </div>
        @livewireScripts
    </body>
</html>
