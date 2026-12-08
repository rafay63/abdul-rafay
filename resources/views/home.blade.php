@extends('app')

@section('content')
    <div class="text-center py-16">
        <h1 class="text-5xl font-extrabold mb-4">Hi, I'm <span class="text-indigo-400">Abdul Rafay</span></h1>
        <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-8">
            Full-Stack Web Developer specializing in Laravel, PHP, and modern web applications.
        </p>
        <div class="space-x-4">
            <a href="/projects" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-lg font-semibold">View My Work</a>
            <a href="/contact" class="border border-gray-500 hover:border-white px-6 py-3 rounded-lg font-semibold">Hire Me</a>
        </div>
    </div>
@endsection
