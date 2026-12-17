
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Training Institute' }}</title>
</head>

<body class="min-h-screen flex flex-col bg-slate-50 text-gray-800">

    {{-- Navigation Bar --}}
    @include('components.navbar')

    {{-- Main Content --}}
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-6 rounded-md border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}

    </main>

    {{-- Footer --}}
    @include('components.footer')

</body>

</html>
