@extends('layouts.app')

@section('content')

<!-- ================= HERO ================= -->
<section class="max-w-7xl mx-auto px-6 min-h-screen flex items-center">

    <div class="grid lg:grid-cols-2 gap-20 items-center w-full">

        <!-- Left -->
        <div>

            <p class="text-cyan-400 text-2xl mb-4 font-semibold">
                Hello, I'm
            </p>

            <h1 class="text-6xl lg:text-7xl font-black leading-tight">
                {{ $about->name }}
            </h1>

            <h2 class="text-4xl mt-6 font-bold text-blue-500">
                {{ $about->designation }}
            </h2>

            <p class="mt-8 text-lg text-gray-400 leading-8 max-w-xl">
                {{ $about->short_bio }}
            </p>

            <!-- Buttons -->
            <div class="flex gap-5 mt-10">

                @if($about->resume)
                <a href="{{ asset('storage/'.$about->resume) }}"
                   target="_blank"
                   class="bg-cyan-500 hover:bg-cyan-600 text-black font-bold px-8 py-4 rounded-xl transition duration-300 shadow-lg">
                    Download CV
                </a>
                @endif

                <a href="#contact"
                   class="border-2 border-cyan-500 text-cyan-400 hover:bg-cyan-500 hover:text-black font-bold px-8 py-4 rounded-xl transition duration-300">
                    Hire Me
                </a>

            </div>

            <!-- Social Icons -->
            <div class="flex gap-5 mt-10">

                @if($about->github)
                <a href="{{ $about->github }}"
                   target="_blank"
                   class="w-12 h-12 rounded-full border border-slate-700 flex items-center justify-center text-xl hover:bg-cyan-500 hover:text-black transition">
                    <i class="fab fa-github"></i>
                </a>
                @endif

                @if($about->facebook)
                <a href="{{ $about->facebook }}"
                   target="_blank"
                   class="w-12 h-12 rounded-full border border-slate-700 flex items-center justify-center text-xl hover:bg-blue-600 transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
                @endif

                @if($about->linkedin)
                <a href="{{ $about->linkedin }}"
                   target="_blank"
                   class="w-12 h-12 rounded-full border border-slate-700 flex items-center justify-center text-xl hover:bg-sky-600 transition">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                @endif

                @if($about->youtube)
                <a href="{{ $about->youtube }}"
                   target="_blank"
                   class="w-12 h-12 rounded-full border border-slate-700 flex items-center justify-center text-xl hover:bg-red-600 transition">
                    <i class="fab fa-youtube"></i>
                </a>
                @endif

            </div>

        </div>

        <!-- Right Image -->
        <div class="flex justify-center">

            @if($about->profile_photo)

            <div class="relative">

                <div class="absolute inset-0 rounded-full bg-cyan-500 blur-3xl opacity-20"></div>

                <img
                    src="{{ asset('storage/'.$about->profile_photo) }}"
                    alt="{{ $about->name }}"
                    class="relative w-[430px] h-[430px] rounded-full object-cover border-[10px] border-cyan-500 shadow-[0_0_80px_rgba(6,182,212,.35)]">

            </div>

            @endif

        </div>

    </div>

</section>

<!-- ================= ABOUT ================= -->
<section id="about" class="py-24 bg-slate-900">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-4xl font-bold text-center mb-16">
            About Me
        </h2>

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <div>

                @if($about->profile_photo)
                    <img
                        src="{{ asset('storage/'.$about->profile_photo) }}"
                        class="rounded-3xl shadow-2xl">
                @endif

            </div>

            <div>

                <h3 class="text-3xl font-bold mb-6">
                    {{ $about->name }}
                </h3>

                <div class="text-gray-300 leading-8">
                    {!! $about->about !!}
                </div>

                <div class="grid grid-cols-2 gap-6 mt-10">

                    <div>
                        <h4 class="text-cyan-400 font-bold">Email</h4>
                        <p>{{ $about->email }}</p>
                    </div>

                    <div>
                        <h4 class="text-cyan-400 font-bold">Phone</h4>
                        <p>{{ $about->phone }}</p>
                    </div>

                    <div>
                        <h4 class="text-cyan-400 font-bold">Address</h4>
                        <p>{{ $about->address }}</p>
                    </div>

                    <div>
                        <h4 class="text-cyan-400 font-bold">Website</h4>
                        <p>{{ $about->website }}</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- এখানে নিচে তোমার Skills, Projects, Contact এবং Footer আগের মতো থাকবে -->
 <!-- ================= SKILLS ================= -->

<section id="skills" class="py-24 bg-slate-950">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-5xl font-bold text-center mb-16">
            My <span class="text-cyan-400">Skills</span>
        </h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($skills as $skill)

                <div class="bg-slate-800/80 backdrop-blur-md border border-slate-700 rounded-xl p-5 hover:border-cyan-400 hover:-translate-y-1 hover:shadow-lg hover:shadow-cyan-500/20 transition-all duration-300">

                    <div class="flex items-center justify-between mb-3">

                        <h3 class="text-lg font-semibold text-white">
                            {{ $skill->name }}
                        </h3>

                        <span class="text-cyan-400 text-sm font-bold">
                            {{ $skill->percentage }}%
                        </span>

                    </div>

                    <div class="w-full bg-slate-700 rounded-full h-2">

                        <div
                            class="bg-gradient-to-r from-cyan-400 to-blue-500 h-2 rounded-full transition-all duration-700"
                            style="width: {{ $skill->percentage }}%">
                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-3 text-center text-gray-400">
                    No skills added yet.
                </div>

            @endforelse

        </div>

    </div>

</section>
<section id="projects" class="py-24 bg-slate-900">

<div class="max-w-7xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-16">
Projects
</h2>

<p class="text-center text-gray-400">
Projects will be added from the Admin Panel.
</p>

</div>

</section>
<section id="contact" class="py-24">

<div class="max-w-4xl mx-auto text-center px-6">

<h2 class="text-4xl font-bold mb-8">
Contact Me
</h2>

<p class="mb-3">
📧 {{ $about->email }}
</p>

<p class="mb-3">
📞 {{ $about->phone }}
</p>

<p>
📍 {{ $about->address }}
</p>

</div>

</section>
<footer class="border-t border-slate-700 py-8">

<div class="max-w-7xl mx-auto text-center text-gray-400">

© {{ date('Y') }} {{ $about->name }}

</div>

</footer>

@endsection