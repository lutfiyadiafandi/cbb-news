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
                        <img src="{{asset('storage/'. $banner->news->thumbnail)}}"
                            alt="{{$banner->news->title}}"
                            class="zoom-img w-full h-full object-cover">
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
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestNews as $news)
            <a href="{{route('news.show', $news->slug)}}" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-[16/10]">
                        <img
                            src="{{asset('storage/'. $news->thumbnail)}}"
                            alt="{{$news->title}}"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>
                        <span
                            class="absolute top-3 right-3 category-badge text-white px-3 py-1 rounded uppercase {{$news->newsCategory->slug}}">
                            {{$news->newsCategory->title}}
                        </span>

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
@foreach($categories as $category)
<section class="py-12 {{$category->id % 2 == 0 ? 'bg-white' : 'bg-gray-50'}}">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold flex items-center">
                <span class="w-1 h-8 mr-3 category-badge {{$category->slug}}"></span>
                {{$category->title}}
            </h2>
            <a
                href="{{route('news.category', $category->slug)}}"
                class="text-gray-800 font-semibold hover:underline flex items-center">
                Lihat Semua {{$category->title}}
                <i class=" fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($category->news as $news)
            <a href="{{route('news.show', $news->slug)}}" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div class="relative zoom-container aspect-video">
                        <img src="{{asset('storage/'. $news->thumbnail)}}" alt="{{$news->title}}" class="zoom-img w-full h-full object-cover" />
                        <div class="absolute inset-0 gradient-overlay">
                        </div>

                        <!-- Content Inside Image -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                {{$news->title}}
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($news->created_at)->locale('id')->diffForHumans() }}
                                </span>
                                <span><i class="far fa-user mr-1"></i>{{$news->author->name}}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endforeach

@endsection