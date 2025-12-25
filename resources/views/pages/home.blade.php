@extends('layout.app')

@section('title', 'CBB News')

@section('content')
<!-- Breaking News Ticker -->
<!-- <div class="bg-red-600 text-white py-2">
    <div class="container mx-auto px-4">
        <div
            class="flex flex-col md:flex-row items-center justify-center space-y-1 md:space-y-0 md:space-x-4">
            <span
                class="font-bold text-sm bg-white text-red-600 px-3 py-1">BREAKING</span>
            <div class="overflow-hidden">
                <p class="text-sm font-medium text-center">
                    Berita terkini: Update terbaru dari seluruh dunia -
                    Ikuti perkembangan berita terkini di CBB News
                </p>
            </div>
        </div>
    </div>
</div> -->

<!-- Headline Banner Slider -->
<section class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <div class="swiper bannerSwiper relative overflow-hidden rounded-lg shadow-xl">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <a href="#" class="block relative h-[500px] zoom-container">
                        <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=1200" alt="News" class="zoom-img w-full h-full object-cover">
                        <div class="absolute inset-0 gradient-overlay"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                            <span class="category-badge bg-red-600 px-3 py-1 rounded uppercase">Politik</span>
                            <h1 class="text-3xl md:text-4xl font-bold mt-4 mb-3 leading-tight">Pertemuan Tingkat Tinggi Membahas Isu Ekonomi Global</h1>
                            <p class="text-lg mb-4 max-w-3xl">Para pemimpin dunia berkumpul untuk membahas strategi pemulihan ekonomi pasca pandemi dan tantangan inflasi global.</p>
                            <div class="flex items-center text-sm">
                                <span class="mr-4"><i class="far fa-clock mr-2"></i>2 jam yang lalu</span>
                                <span><i class="far fa-user mr-2"></i>Redaksi CBB</span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <a href="#" class="block relative h-[500px] zoom-container">
                        <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1200" alt="News" class="zoom-img w-full h-full object-cover">
                        <div class="absolute inset-0 gradient-overlay"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                            <span class="category-badge bg-blue-600 px-3 py-1 rounded uppercase">Teknologi</span>
                            <h1 class="text-4xl md:text-5xl font-bold mt-4 mb-3 leading-tight">Terobosan Baru dalam Teknologi AI Mengubah Industri</h1>
                            <p class="text-lg mb-4 max-w-3xl">Inovasi terbaru dalam kecerdasan buatan membuka peluang baru di berbagai sektor industri global.</p>
                            <div class="flex items-center text-sm">
                                <span class="mr-4"><i class="far fa-clock mr-2"></i>5 jam yang lalu</span>
                                <span><i class="far fa-user mr-2"></i>Tim Teknologi</span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <a href="#" class="block relative h-[500px] zoom-container">
                        <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=1200" alt="News" class="zoom-img w-full h-full object-cover">
                        <div class="absolute inset-0 gradient-overlay"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                            <span class="category-badge bg-green-600 px-3 py-1 rounded uppercase">Olahraga</span>
                            <h1 class="text-4xl md:text-5xl font-bold mt-4 mb-3 leading-tight">Tim Nasional Raih Kemenangan Gemilang di Turnamen Internasional</h1>
                            <p class="text-lg mb-4 max-w-3xl">Prestasi membanggakan ditorehkan dalam pertandingan dramatis yang berlangsung malam tadi.</p>
                            <div class="flex items-center text-sm">
                                <span class="mr-4"><i class="far fa-clock mr-2"></i>1 jam yang lalu</span>
                                <span><i class="far fa-user mr-2"></i>Desk Olahraga</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Pagination Dots -->
            <div class="swiper-pagination"></div>

            <!-- Navigation Arrows -->
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</section>

<!-- Latest News Section - Revised -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold">Berita Terbaru</h2>
            <a
                href="#"
                class="text-red-600 font-semibold hover:underline flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- News Card 1 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=600"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge bg-purple-600 text-white px-3 py-1 rounded uppercase">Kesehatan</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                Penelitian Baru Ungkap Manfaat Olahraga
                                Rutin untuk Kesehatan Mental
                            </h3>
                            <p
                                class="text-sm mb-3 line-clamp-2 text-gray-200">
                                Studi terbaru menunjukkan bahwa
                                aktivitas fisik teratur dapat
                                meningkatkan kesehatan mental dan
                                mengurangi risiko depresi.
                            </p>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>3
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Dr.
                                    Amanda</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- News Card 2 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?w=600"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge bg-orange-600 text-white px-3 py-1 rounded uppercase">Bisnis</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                Startup Lokal Raih Pendanaan 50 Miliar
                                dari Investor Global
                            </h3>
                            <p
                                class="text-sm mb-3 line-clamp-2 text-gray-200">
                                Perusahaan rintisan teknologi asal
                                Indonesia berhasil menarik perhatian
                                investor internasional dengan inovasi
                                terbarunya.
                            </p>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>4
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Budi Santoso</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- News Card 3 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge bg-yellow-600 text-white px-3 py-1 rounded uppercase">Hiburan</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                Film Indonesia Raih Penghargaan di
                                Festival Film Internasional
                            </h3>
                            <p
                                class="text-sm mb-3 line-clamp-2 text-gray-200">
                                Prestasi membanggakan diraih oleh sineas
                                tanah air dalam ajang bergengsi dunia
                                perfilman.
                            </p>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>6
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Siti Nurhaliza</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- News Card 4 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge bg-red-600 text-white px-3 py-1 rounded uppercase">Politik</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                Pemerintah Umumkan Kebijakan Baru untuk
                                Tingkatkan Ekonomi Digital
                            </h3>
                            <p
                                class="text-sm mb-3 line-clamp-2 text-gray-200">
                                Langkah strategis diambil untuk
                                mendorong pertumbuhan sektor digital dan
                                menciptakan lapangan kerja baru.
                            </p>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>7
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Ahmad Dhani</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- News Card 5 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge bg-blue-600 text-white px-3 py-1 rounded uppercase">Teknologi</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                Peluncuran Smartphone Terbaru dengan
                                Fitur Revolusioner
                            </h3>
                            <p
                                class="text-sm mb-3 line-clamp-2 text-gray-200">
                                Produsen teknologi terkemuka
                                memperkenalkan perangkat canggih dengan
                                berbagai inovasi yang mengejutkan pasar.
                            </p>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>8
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Rina Pratiwi</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- News Card 6 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="https://images.unsplash.com/photo-1517649763962-0c623066013b?w=600"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge bg-green-600 text-white px-3 py-1 rounded uppercase">Olahraga</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                Atlet Muda Indonesia Pecahkan Rekor
                                Nasional di Kejuaraan Asia
                            </h3>
                            <p
                                class="text-sm mb-3 line-clamp-2 text-gray-200">
                                Prestasi luar biasa diraih oleh generasi
                                penerus olahraga Indonesia dalam
                                kompetisi tingkat regional.
                            </p>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>9
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Eko
                                    Yuli</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
        </div>
    </div>
</section>

<!-- Category Sections -->
<!-- Politik Section -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold flex items-center">
                <span class="w-1 h-8 bg-red-600 mr-3"></span>
                Politik
            </h2>
            <a
                href="/category/politik"
                class="text-red-600 font-semibold hover:underline flex items-center">
                Lihat Semua Politik
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Category Card 1 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?w=400"
                            alt="Politik"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                Sidang Paripurna DPR Bahas RUU Penting
                                untuk Kesejahteraan Rakyat
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>2
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Joko Widodo</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- Category Card 2 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?w=400"
                            alt="Politik"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                Menteri Sampaikan Laporan Kinerja
                                Tahunan di Hadapan Presiden
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>4
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Andi Wijaya</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- Category Card 3 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1555421689-d68471e189f2?w=400"
                            alt="Politik"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                Pemilihan Kepala Daerah Digelar Serentak
                                di 38 Provinsi
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>5
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Sinta Dewi</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- Category Card 4 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=400"
                            alt="Politik"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                Kebijakan Baru Pemerintah Daerah
                                Tingkatkan Investasi
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>6
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Bambang S</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
        </div>
    </div>
</section>

<!-- Teknologi Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold flex items-center">
                <span class="w-1 h-8 bg-blue-600 mr-3"></span>
                Teknologi
            </h2>
            <a
                href="/category/teknologi"
                class="text-blue-600 font-semibold hover:underline flex items-center">
                Lihat Semua Teknologi
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Category Card 1 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=400"
                            alt="Tech"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                AI Generatif Mengubah Industri Kreatif
                                dan Media Digital
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>1
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Rudi Tech</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- Category Card 2 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?w=400"
                            alt="Tech"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                Laptop Gaming Terbaru dengan Performa
                                Maksimal
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>3
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Lisa Gamer</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- Category Card 3 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1535223289827-42f1e9919769?w=400"
                            alt="Tech"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                5G Resmi Diluncurkan di Seluruh
                                Indonesia
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>5
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Dedi Network</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>

            <!-- Category Card 4 -->
            <a href="#" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img
                            src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400"
                            alt="Tech"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                Keamanan Siber Menjadi Prioritas Utama
                                Perusahaan
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>7
                                    jam lalu</span>
                                <span><i class="far fa-user mr-1"></i>Alex Security</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
        </div>
    </div>
</section>
@endsection