<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abdul Rafay - Web Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans flex flex-col min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-gray-800 border-b border-gray-700 px-6 py-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-indigo-400">Abdul Rafay</a>
            <div class="space-x-6">
                <a href="/" class="hover:text-indigo-400">Home</a>
                <a href="/projects" class="hover:text-indigo-400">Projects</a>
                <a href="/contact" class="hover:text-indigo-400">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Main Dynamic Content -->
    <main class="flex-grow max-w-5xl mx-auto w-full px-6 py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 border-t border-gray-700 text-center py-4 text-gray-400 text-sm">
        &copy; {{ date('Y') }} Abdul Rafay. Built with Laravel.
    </footer>

</body>
</html>
