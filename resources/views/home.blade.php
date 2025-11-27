<?php
$backgroundImage = asset('images/thumbnail.png');
?>

@extends('layouts.app')

@section('content')

{{-- ✅ Inline style + Poppins --}}
<style>
  * {
    font-family: 'Poppins', sans-serif;
  }

  .btn-gradient {
    background: linear-gradient(135deg, #ec4899, #9500ac);
    color: white;
    border-radius: 50px;
    padding: 12px 32px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    justify-content: center;
  }

  .btn-gradient:hover {
    opacity: 0.9;
    transform: translateY(-2px);
  }

  .section-gradient {
    background: linear-gradient(135deg, #ffd0ea 0%, #e1c4ff);
  }

  .input-focus {
    transition: all 0.3s ease;
  }

  .input-focus:focus {
    border-color: #ec4899 !important;
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.3);
  }

  .title-gradient {
    background: linear-gradient(to right, #ec4899, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  h1 .text-pink{
    background: linear-gradient(to right, #ec4899, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  h1 .title{
    line-height: 10px
  }

label{
    font-size: 1em;
    color: #a00085;
    font-weight: 600;
}

input {
    border: none;
    border-radius: 50px;
    background-color: rgba(255, 255, 255, 0.411);
    color: #000;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

select {
    border: none;
    border-radius: 50px;
    background-color: rgba(255, 255, 255, 0.411);
    color: #000;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

p .not-found{
    background: linear-gradient(to right, #ec4899, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 600;
}

</style>

{{-- ✅ Hero Section --}}
<section @class(["bg-gray-700 bg-blend-multiply relative lg:h-screen bg-center bg-no-repeat"]) style="background-image: url('{{ $backgroundImage }}');">
  <x-home-navbar />

  <div class="px-4 mx-auto text-center py-64 lg:py-90">
    <img src="" alt="">
    <h1 class="title mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl drop-shadow-lg">
        Luxury in <span class="text-pink">Every Drop</span>
    </h1>
    <p class="mb-8 text-lg font-normal text-white lg:text-xl sm:px-16 lg:px-48">
        TEMUKAN AROMA KHAS YANG MENCERMINKAN KEPRIBADIAN ANDA
    </p>
    <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
      <a href="#products" class="btn-gradient">
        PRODUK KAMI
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
          stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M15.75 17.25 12 21m0 0-3.75-3.75M12 21V3" />
        </svg>
      </a>
    </div>
  </div>
</section>

{{-- ✅ Produk Section --}}
<section class="section-gradient min-h-screen py-12" id="products">
  <div class="container mx-auto">
    <h2 class="text-center text-3xl md:text-4xl font-bold mb-8 pt-8 title-gradient">PRODUK KAMI</h2>

    <form class="mx-auto grid md:grid-cols-[1fr_1fr_auto] items-end gap-4 mb-10 max-w-4xl bg-white/70 backdrop-blur-sm p-6 rounded-2xl shadow-md"
      action="#products">

      <div>
        <label for="product_name" class="block mb-2 text-sm font-medium text-gray-700">Nama produk</label>
        <input type="search" name="product_name" id="product_name"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pink-300 focus:border-pink-500 block w-full p-2.5 input-focus"
          value="{{ request('product_name') }}" placeholder="Cari nama parfum..." />
      </div>

      <div>
        <label for="category" class="block mb-2 text-sm font-medium text-gray-700">Kategori</label>
        <select id="category" name="category_slug"
          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pink-300 focus:border-pink-500 block w-full p-2.5 input-focus">
          <option value="0" {{ request('category_slug') === 0 ? 'selected' : '' }}>Semua kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category['slug'] }}" {{ request('category_slug') === $category['slug'] ? 'selected' : '' }}>
              {{ $category['name'] }}
            </option>
          @endforeach
        </select>
      </div>

      <button type="submit" class="btn-gradient flex items-center justify-center h-10 md:h-[42px] text-sm px-4 md:px-6 mt-2 md:mt-0">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
          stroke-width="1.5" stroke="currentColor" class="w-5 h-5 md:w-6 md:h-6">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <span class="ml-2 hidden sm:inline">Cari</span>
      </button>


    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3">
        @empty($products)
        <div class="flex flex-col items-center justify-center w-full h-[12rem] md:h-[16rem] col-span-1 sm:col-span-2 md:col-span-3 xl:col-span-4">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-16 md:size-24 text-slate-700 mb-3">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>

            <p class="not-found text-center text-lg text-slate-700">Tidak ada produk yang ditemukan</p>
        </div>
        @else
        @foreach ($products as $product)
            <x-product-card :product="$product" />
        @endforeach
        @endempty
    </div>
</div>
</section>
@endsection

