<style>
    nav {
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    ul li a {
        display: block;
        padding: 0.5rem 1.5rem;
        color: #fff;
        border-radius: 50px;
        transition: all 0.3s;
    }

    ul li a:hover {
        background: rgba(255,255,255,0.2);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    ul li a.active {
        background: linear-gradient(to right, #ec4899, #a855f7); /* gradasi pink ke ungu */
        color: #fff;
        border-radius: 50px;
    }
    </style>

    <nav style="font-family: 'Poppins', sans-serif;" class="fixed top-0 left-0 w-full z-50 shadow-lg transition-all duration-300">
      <div class="container flex flex-wrap items-center justify-between mx-auto px-5 py-3">

        <!-- Logo -->
        <a href="/" class="flex items-center space-x-2">
          <span class="self-center text-2xl font-extrabold text-white tracking-wide">SCNT Parfum</span>
        </a>

        <!-- Tombol Toggle (Mobile) -->
        <button data-collapse-toggle="navbar-default" type="button"
          class="inline-flex items-center justify-center w-10 h-10 text-white rounded-full bg-pink-500/30 hover:bg-pink-600/50 focus:ring-2 focus:ring-white focus:outline-none md:hidden"
          aria-controls="navbar-default" aria-expanded="false">
          <span class="sr-only">Open main menu</span>
          <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M1 1h15M1 7h15M1 13h15" />
          </svg>
        </button>

        <!-- Menu -->
        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
          <ul class="font-medium flex flex-col p-4 mt-4 border border-pink-300/40 rounded-2xl bg-pink-500/10 md:flex-row md:space-x-6 md:mt-0 md:border-0 md:bg-transparent transition-all">
            <li>
              <a href="#" class="active">
                Beranda
              </a>
            </li>
            <li>
              <a href="#">
                Keranjang
              </a>
            </li>
            <li>
              <a href="#">
                Pesanan
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

