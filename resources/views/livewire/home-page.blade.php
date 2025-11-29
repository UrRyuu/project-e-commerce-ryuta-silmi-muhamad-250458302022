<div>
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center my-16 lg:my-24">

            <div class="text-center lg:text-left">
                <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                    <span id="typed"></span>
                </h1>
                <p class="text-gray-600 text-lg mt-6 mb-8 max-w-md mx-auto lg:mx-0">
                    Temukan gaya yang sempurna dengan koleksi eksklusif kami yang dirancang untuk Anda yang menghargai
                    kualitas dan kenyamanan.
                </p>
                <div  class="max-w-3xl" >
                    <a href="#"
                        class="relative inline-block font-semibold text-[15px] uppercase 
        text-white px-8 py-4 rounded-xl border-2 border-black
        bg-black transition-all duration-150
        hover:-translate-y-1 active:translate-y-2
        before:content-[''] before:absolute before:inset-0 before:rounded-xl 
        before:bg-neutral-700 before:-z-10 before:shadow-[0_0_0_2px_black,0_10px_0_0_#444]
        hover:before:shadow-[0_0_0_2px_black,0_8px_0_0_#444]
        active:before:shadow-[0_0_0_2px_black,0_0_0_0_#444]
        before:transition-all before:duration-150">
                        GET IN TOUCH
                    </a>

                    <!-- Tombol EXPLORE CATALOG -->
                    <a href="/catalog" wire:navigate
                        class="relative inline-block font-semibold text-[15px] uppercase 
        text-black px-8 py-4 rounded-xl border-2 border-black
        bg-white transition-all duration-150
        hover:-translate-y-1 active:translate-y-2
        before:content-[''] before:absolute before:inset-0 before:rounded-xl 
        before:bg-gray-200 before:-z-10 before:shadow-[0_0_0_2px_black,0_10px_0_0_#d1d5db]
        hover:before:shadow-[0_0_0_2px_black,0_8px_0_0_#d1d5db]
        active:before:shadow-[0_0_0_2px_black,0_0_0_0_#d1d5db]
        before:transition-all before:duration-150">
                        EXPLORE CATALOG
                    </a>
                </div>
            </div>

            <div class="flex justify-center">
                <div
                    class="relative rounded-3xl p-1 bg-gradient-to-br from-gray-200 via-white to-gray-200 shadow-[0_8px_30px_rgba(0,0,0,0.06)]">
                    <div class="rounded-2xl bg-white/70 backdrop-blur-sm p-3 shadow-inner">
                        <img src="image/Virtualthreads (12).png" alt="{{ $bestSellers->first()->name }}"
                            class="rounded-xl h-80 w-80 object-cover shadow-sm">
                    </div>
                </div>
            </div>


        </div>
    </div>

    <div class="container mx-auto px-4 my-24 lg:my-32">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-2xl text-gray-900"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">Pengiriman Gratis</h3>
                <p class="text-gray-600">Untuk setiap pembelian di atas Rp 200.000.</p>
            </div>
            <div>
                <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-2xl text-gray-900"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">Jaminan Kualitas</h3>
                <p class="text-gray-600">Dibuat dengan bahan terbaik & lolos uji kualitas.</p>
            </div>
            <div>
                <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-undo-alt text-2xl text-gray-900"></i>
                </div>
                <h3 class="font-bold text-xl mb-2">Pengembalian Mudah</h3>
                <p class="text-gray-600">Garansi 30 hari uang kembali jika tidak puas.</p>
            </div>
        </div>
    </div>

    <!-- Carousel Wrapper -->


    <div id="default-carousel" class="relative w-full" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-full overflow-hidden rounded-base md:h-full">
            <!-- Carousel Modern -->
            <div id="hero-carousel" class="relative w-full mt-20" data-carousel="slide">
                <!-- Carousel Wrapper -->
                <div class="relative h-56 md:h-[420px] overflow-hidden rounded-2xl shadow-lg">

                    <!-- Slide 1 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <img src="image/GEN36.png" class="absolute block w-full h-full object-cover" alt="">
                    </div>

                    <!-- Slide 2 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="image/thank you.png" class="absolute block w-full h-full object-cover" alt="">
                    </div>

                    <!-- Slide 3 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="image/Gemini_Generated_Image_nhrbv7nhrbv7nhrb.png"
                            class="absolute block w-full h-full object-cover" alt="">
                    </div>

                </div>

                <!-- Indicators -->
                <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
                    <button type="button" class="w-3 h-3 rounded-full bg-white/70" data-carousel-slide-to="0"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/50" data-carousel-slide-to="1"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/50" data-carousel-slide-to="2"></button>
                </div>

                <!-- Controls -->
                <button type="button"
                    class="absolute top-1/2 left-4 -translate-y-1/2 z-30 flex items-center justify-center w-10 h-10 bg-white/30 hover:bg-white/60 rounded-full transition"
                    data-carousel-prev>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button type="button"
                    class="absolute top-1/2 right-4 -translate-y-1/2 z-30 flex items-center justify-center w-10 h-10 bg-white/30 hover:bg-white/60 rounded-full transition"
                    data-carousel-next>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>


        </div>


        <!-- PRODUK TERBARU -->
        <section class="bg-gray-50 py-20 border-t border-gray-100">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 tracking-tight">Our Products</h2>
                    <a href="/catalog?filter=new" wire:navigate
                        class="relative font-semibold text-[1.35rem] px-4 py-2 rounded-lg
    bg-[#f0f0f0] text-[#242424] cursor-pointer select-none
    shadow-[inset_0_1px_0_0_#f4f4f4,0_1px_0_0_#efefef,0_2px_0_0_#ececec,0_4px_0_0_#e0e0e0,0_5px_0_0_#dedede,0_6px_0_0_#dcdcdc,0_7px_0_0_#cacaca,0_7px_8px_0_#cecece]
    transition-all duration-150 active:translate-y-[0.225em]
    active:shadow-[inset_0_0.03em_0_0_#f4f4f4,0_0.03em_0_0_#efefef,0_1px_0_0_#ececec,0_2px_0_0_#e0e0e0,0_2px_0_0_#dedede,0_3px_0_0_#dcdcdc,0_3px_0_0_#cacaca,0_3px_6px_0_#cecece]">
                        preview all
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($newProducts as $product)
                        <div
                            class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">
                            <span
                                class="absolute top-4 right-4 bg-red-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">
                                BARU
                            </span>
                            <div class="relative h-64 overflow-hidden">
                                @if ($product->image_url)
                                    <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="flex items-center justify-center h-full bg-gray-100">
                                        <i class="fas fa-image text-4xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="text-xs uppercase tracking-wide text-gray-500 font-semibold mb-1">
                                    {{ $product->category->name }}
                                </div>
                                <h3 class="font-semibold text-lg text-gray-900 mb-3 leading-snug truncate">
                                    {{ $product->name }}
                                </h3>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-900 font-bold text-lg">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <a href="/product/{{ $product->product_id }}" wire:navigate
                                        class="text-sm font-medium text-gray-900 border border-gray-300 px-4 py-2 rounded-lg hover:bg-gray-900 hover:text-white transition">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- ABOUT SECTION -->
        <section id="about" class="bg-white py-24 border-t border-gray-100">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                    <div>
                        <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 leading-tight mb-6">
                            BEKHOIR
                        </h2>
                        <p class="text-gray-600 text-lg mb-6">
                            BEKHOIR adalah brand fashion untuk anak muda yang menghadirkan gaya modern,
                            simple, dan penuh karakter. Setiap desain kami dibuat agar kamu bisa tampil
                            percaya diri sekaligus nyaman dalam menjalani aktivitas sehari-hari.
                        </p>

                        <p class="text-gray-600 text-lg mb-6">
                            Nama <span class="font-semibold">BEKHOIR</span> terinspirasi dari sebuah
                            nama angkatan yang memiliki dua makna. Dalam bahasa Inggris,
                            <span class="font-semibold">“Be Khoir”</span> berarti
                            <span class="italic">“jadilah yang lebih baik”</span>, sementara dalam bahasa Arab,
                            <span class="font-semibold">“Bikhoir”</span> berarti
                            <span class="italic">“dengan kebaikan”</span>.
                        </p>

                        <p class="text-gray-600 text-lg mb-8">
                            Filosofi ini kami bawa ke dalam setiap produk: membuat fashion yang bukan hanya
                            tampil keren, tetapi juga mengajak anak muda untuk menjadi pribadi yang lebih baik
                            dan menyebarkan kebaikan melalui gaya.
                        </p>

                    </div>

                    <div class="flex justify-center">
                        <div class="rounded-2xl overflow-hidden shadow-lg">
                            <img src="image/Gemini_Generated_Image_mfbqw6mfbqw6mfbq.png" alt="Tentang BEKHOIR"
                                class="w-full h-80 object-cover">
                        </div>
                    </div>

                </div>
            </div>
        </section>




        <script>
            document.addEventListener("DOMContentLoaded", function() {
                new Typed('#typed', {
                    strings: [
                        "Cool Fashion for Youth",
                        "Simple and Minimalist Style",
                        "Modern Streetwear Trends",
                        "WE ARE NOT KHOIR",
                        "BUT WE TRY TO BE KHOIR",

                    ],
                    typeSpeed: 50,
                    backSpeed: 40,
                    backDelay: 5000, // jeda 5 detik
                    loop: true
                });
            });
        </script>


    </div>
