@extends('layout.app')

@section('title', 'CBB News - ' . $news->title)

@section('content')
<!-- Article Content -->
<article class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Category Badge -->
            <div class="mb-4">
                <a href="{{route('news.category', $news->newsCategory->slug)}}" class="inline-block">
                    <span class="category-badge text-white px-4 py-2 rounded uppercase {{$news->newsCategory->slug}}">
                        {{$news->newsCategory->title}}
                    </span>
                </a>
            </div>

            <!-- Title -->
            <h1
                class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                {{$news->title}}
            </h1>

            <!-- Meta Information -->
            <div
                class="flex flex-wrap items-center gap-4 mb-8 pb-5 border-b border-gray-200">
                <div class="flex items-center text-gray-600">
                    <i class="far fa-clock mr-2"></i>
                    <span>
                        {{ \Carbon\Carbon::parse($news->created_at)->locale('id')->diffForHumans() }}
                    </span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="far fa-user mr-2"></i>
                    <span class="font-medium">
                        {{$news->author->name}}
                    </span>
                </div>
                <div class="flex items-center space-x-2 ml-auto">
                    <button
                        class="w-10 h-10 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                    <button
                        class="w-10 h-10 bg-sky-500 text-white rounded-full hover:bg-sky-600 transition">
                        <i class="fab fa-twitter"></i>
                    </button>
                    <button
                        class="w-10 h-10 bg-green-600 text-white rounded-full hover:bg-green-700 transition">
                        <i class="fab fa-whatsapp"></i>
                    </button>
                </div>
            </div>

            <!-- Featured Image -->
            <figure class="mb-8">
                <img
                    src="{{asset('storage/'. $news->thumbnail)}}"
                    alt="{{$news->title}}"
                    class="w-full rounded-lg aspect-[16/10] bg-cover" />
            </figure>

            <!-- Article Body -->
            <div class="article-content">
                {!!$news->content!!}
            </div>

            <!-- Tags -->
            <!-- <div
                class="flex flex-wrap gap-2 mt-8 pt-8 border-t border-gray-200">
                <span class="text-sm font-semibold text-gray-700">Tags:</span>
                <a
                    href="#"
                    class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-full text-sm text-gray-700 transition">DPR RI</a>
                <a
                    href="#"
                    class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-full text-sm text-gray-700 transition">Sidang Paripurna</a>
                <a
                    href="#"
                    class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-full text-sm text-gray-700 transition">RUU</a>
                <a
                    href="#"
                    class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-full text-sm text-gray-700 transition">Politik Indonesia</a>
                <a
                    href="#"
                    class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-full text-sm text-gray-700 transition">Kesejahteraan</a>
            </div> -->
        </div>
    </div>
</article>

<!-- Related News by Category -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold flex items-center">
                <span class="w-1 h-8 mr-3 category-badge {{$news->newsCategory->slug}}"></span>
                Berita {{$news->newsCategory->title}} Lainnya
            </h2>
            <a
                href="{{route('news.category', $news->newsCategory->slug)}}"
                class="text-gray-800 font-semibold hover:underline flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Related Article 1 -->
            @foreach($relatedByCategory as $relatedCategory)
            <a href="{{route('news.show', $relatedCategory->slug)}}" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="relative zoom-container aspect-video">
                        <img
                            src="{{asset('storage/'. $relatedCategory->thumbnail)}}"
                            alt="{{$relatedCategory->title}}"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                {{$relatedCategory->title}}
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($relatedCategory->created_at)->locale('id')->diffForHumans() }}
                                </span>
                                <span><i class="far fa-user mr-1"></i>{{$relatedCategory->author->name}}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Related News by Author -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold flex items-center">
                <span class="w-1 h-8 bg-gray-800 mr-3"></span>
                Berita Lainnya dari {{$news->author->name}}
            </h2>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Author Article 1 -->
            @foreach($relatedByAuthor as $relatedAuthor)
            <a href="{{route('news.show', $relatedAuthor->slug)}}" class="block group">
                <article
                    class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="relative zoom-container aspect-video">
                        <img
                            src="{{asset('storage/'. $relatedAuthor->thumbnail)}}"
                            alt="{{$relatedAuthor->title}}"
                            class="zoom-img w-full h-full object-cover" />
                        <div
                            class="absolute inset-0 gradient-overlay"></div>

                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white">
                            <h3 class="font-bold mb-2 line-clamp-2">
                                {{$relatedAuthor->title}}
                            </h3>
                            <div
                                class="flex items-center justify-between text-xs">
                                <span><i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($relatedAuthor->created_at)->locale('id')->diffForHumans() }}
                                </span>
                                <span><i class="far fa-user mr-1"></i>{{$relatedAuthor->author->name}}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection