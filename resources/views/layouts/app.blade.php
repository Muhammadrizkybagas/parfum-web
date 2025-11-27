<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{$title}}</title>

	@vite('resources/css/app.css')
	@livewireStyles
</head>
<body>
    @if (!request()->routeIs('home'))
        <x-navbar />
    @endif

	@yield('content')

    <style>
        footer.footer {
            background: linear-gradient(to right, #ec4899, #a855f7);
            color: #ffffff;
        }

        footer.footer a {
            color: #ffffff;
            text-decoration: none;
            transition: all 0.3s;
        }

        footer.footer a:hover {
            text-decoration: underline;
            color: #ffe6f0;
        }

        footer.footer ul li a {
            color: #ffffff;
        }

        footer.footer hr {
            border-color: rgba(255,255,255,0.3);
        }
        </style>

        <footer class="footer w-full">
            <div class="container mx-auto p-4 md:py-8">
                <div class="sm:flex sm:items-center sm:justify-between">
                    <a href="#" class="flex items-center mb-4 sm:mb-0 space-x-3 rtl:space-x-reverse">
                        <span class="self-center text-2xl font-semibold whitespace-nowrap">SCNT Parfum</span>
                    </a>
                    <ul class="flex flex-wrap items-center mb-6 text-sm font-medium sm:mb-0">
                        <li>
                            <a href="#" class="hover:underline me-4 md:me-6">Beranda</a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline me-4 md:me-6">Keranjang</a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline me-4 md:me-6">Pesanan</a>
                        </li>
                    </ul>
                </div>
                <hr class="my-6 sm:mx-auto lg:my-8" />
                <span class="block text-sm sm:text-center">© 2025 <a href="#" class="hover:underline">SCNT Parfum</a>. All Rights Reserved.</span>
            </div>
        </footer>



	@vite('resources/js/app.js')
	@livewireScripts
	<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
