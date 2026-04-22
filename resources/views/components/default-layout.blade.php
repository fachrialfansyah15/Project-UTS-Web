@props(['title', 'section_title' => 'Menu'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Sistem Manajemen Buku & Kategori</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src ="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel= "stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/phospor-icons@1.4.1/src/regular/style.css"/>
    <link rel= "stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/phospor-icons@1.4.1/src/fill/style.css"/>
</head>
<body class="bg-zinc-100">
    <nav x-data="{ open : false }">
        <div class = "flex items-center justify-between justify-start gap-8 bg-white border-b border-zinc-300 sticky top-0 px-3 sm:px-8 py-4">

            <h2 class ="text-lg font-bold">Sistem Manajemen Buku & Kategori</h2>
            <ul class="hidden sm:flex">
                <li>
                    <a href="{{ route('dashboard')}}"
                        class="{{request()->is('dashboard') > 'tetx-black' : 'tetx-zinc-500'}}
                        block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                         Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('books.index')}}"
                        class="{{request()->is('books') > 'tetx-black' : 'tetx-zinc-500'}}
                        block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                         Books
                    </a>
                </li>
                 <li>
                    <a href="{{ route('categories.index')}}"
                        class="{{request()->is('categories') > 'tetx-black' : 'tetx-zinc-500'}}
                        block px-2 py-1 rounded font-semibold hover:text-black text-sm">
                         Categories
                    </a>
                </li>
            </ul>
        </div>    
    </nav>
    <section class="px-3 sm:px-8 py-4 flex flex-col gap-6">
        <h1 class="text-x1 font-bold">{{ $section_title }}</h1>
        {{ $slot }}
    </section>
</body>
</html>