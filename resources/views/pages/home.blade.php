@extends('layout.app')

@section('title', 'CBB News')

@section('content')
<!-- Headline Banner Slider -->
<section class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <div class="swiper bannerSwiper relative overflow-hidden rounded-lg shadow-xl">
            <div class="swiper-wrapper">
                @foreach ($banners as $banner)
                <div class="swiper-slide">
                    <a href="{{route('news.show', $banner->news->slug)}}" class="block relative h-[500px] zoom-container">
                        <img src="{{asset('storage/'. $banner->news->thumbnail)}}" alt="News" class="zoom-img w-full h-full object-cover">
                        <div class="absolute inset-0 gradient-overlay"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                            <span class="category-badge px-3 py-2 rounded uppercase {{$banner->news->newsCategory->slug}}">
                                {{$banner->news->newsCategory->title}}
                            </span>
                            <h1 class="text-3xl md:text-4xl font-bold mt-4 mb-3 leading-tight">
                                {{$banner->news->title}}
                            </h1>
                            <div class="text-lg max-w-5xl">
                                {!! \Str::limit($banner->news->content, 250) !!}
                            </div>
                            <div class="mt-4 flex items-center text-sm">
                                <span class="mr-4"><i class="far fa-clock mr-2"></i>
                                    {{ \Carbon\Carbon::parse($banner->news->created_at)->locale('id')->diffForHumans() }}
                                </span>
                                <span><i class="far fa-user mr-2"></i>{{$banner->news->author->name}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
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
            <!-- <a
                href="#"
                class="text-red-600 font-semibold hover:underline flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a> -->
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($news as $news)
            <a href="{{route('news.show', $news->slug)}}" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="{{asset('storage/'. $news->thumbnail)}}"
                            alt="News"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge text-white px-3 py-1 rounded uppercase {{$news->newsCategory->slug}}">{{$news->newsCategory->title}}</span>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-5 text-white">
                            <h3
                                class="text-xl font-bold mb-2 line-clamp-2">
                                {{$news->title}}
                            </h3>
                            <div
                                class="text-sm line-clamp-2 text-gray-200">
                                {!! \Str::limit($news->content, 60) !!}
                            </div>
                            <div
                                class="mt-3 flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($news->created_at)->locale('id')->diffForHumans() }}
                                </span>
                                <span><i class="far fa-user mr-1"></i>
                                    {{$news->author->name}}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach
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