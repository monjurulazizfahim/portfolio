<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Monjurul Aziz Fahim | Portfolio' }}</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-950 text-white">

    <!-- ================= NAVBAR ================= -->

    <nav class="fixed top-0 left-0 w-full bg-slate-950/90 backdrop-blur-md border-b border-slate-800 z-50">

        <div class="max-w-7xl mx-auto px-8 py-5 flex items-center">

            <!-- Logo -->

            <h1 class="text-4xl font-extrabold text-cyan-400">

                Fahim<span class="text-white">.</span>

            </h1>

            <!-- Menu -->

            <ul class="flex items-center gap-10 ml-auto font-semibold text-lg">

                <li>
                    <a href="#" class="hover:text-cyan-400 duration-300">
                        Home
                    </a>
                </li>

                <li>
                    <a href="#about" class="hover:text-cyan-400 duration-300">
                        About
                    </a>
                </li>

                <li>
                    <a href="#skills" class="hover:text-cyan-400 duration-300">
                        Skills
                    </a>
                </li>

                <li>
                    <a href="#projects" class="hover:text-cyan-400 duration-300">
                        Projects
                    </a>
                </li>

                <li>
                    <a href="#contact" class="hover:text-cyan-400 duration-300">
                        Contact
                    </a>
                </li>

            </ul>

        </div>

    </nav>

    <main class="pt-24">

        @yield('content')

    </main>

</body>

</html>