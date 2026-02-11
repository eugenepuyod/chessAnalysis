<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        {{-- <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" /> --}}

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
            $boardBgImage = "";
            $boardBgImage = url('img/200.png');
            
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
        {{-- <div class="min-h-screen bg-gray-100 dark:bg-gray-900"> --}}
        <div class="min-h-screen" style="background-color:#312e2b">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="bg-[#312e2b] overflow-hidden min-h-screen">
                {{ $slot }}
            </main>
        </div>
        @livewireScripts
    </body>

</html>
