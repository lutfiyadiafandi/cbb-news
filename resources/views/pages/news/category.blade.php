@extends('layout.app')

@section('title', 'CBB News - '. $category->title)

@section('content')
<!-- Category Banner Section -->
<section
    class="category-banner py-20 {{$category->slug}}">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center text-white">
            <h1 class="text-5xl md:text-6xl font-bold mb-4">{{$category->title}}</h1>
        </div>
    </div>
</section>

<!-- News List Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto space-y-6">
            @foreach($category->news as $news)
            <a href="{{route('news.show', $news->slug)}}" class="block group">
                <article
                    class="bg-white border border-gray-200 rounded-lg overflow-hidden transition-shadow duration-300">
                    <div class="flex flex-col md:flex-row">
                        <!-- Image Section -->
                        <div class="md:w-2/5 zoom-container">
                            <img
                                src="{{asset('storage/'. $news->thumbnail)}}"
                                alt="{{$news->title}}"
                                class="zoom-img w-full h-64 md:h-full object-cover aspect-[16/10]" />
                        </div>

                        <!-- Content Section -->
                        <div
                            class="md:w-3/5 p-6 flex flex-col justify-center">
                            <h2
                                class="text-2xl md:text-3xl font-bold mb-3 group-hover:text-red-600 transition line-clamp-2">
                                {{$news->title}}
                            </h2>
                            <div class="text-gray-600 mb-4 line-clamp-3">
                                {!! \Str::limit($news->content, 150) !!}
                            </div>
                            <div
                                class="flex items-center text-sm text-gray-500 space-x-4">
                                <span><i class="far fa-clock mr-2"></i>
                                    {{ \Carbon\Carbon::parse($news->created_at)->locale('id')->diffForHumans() }}</span>
                                <span><i class="far fa-user mr-2"></i>{{$news->author->name}}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <!-- <div class="flex justify-center mt-12">
            <nav class="flex items-center space-x-2">
                <button
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button
                    class="px-4 py-2 bg-red-600 text-white rounded-lg">
                    1
                </button>
                <button
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    2
                </button>
                <button
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    3
                </button>
                <button
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    4
                </button>
                <button
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    5
                </button>
                <button
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </nav>
        </div> -->
    </div>
</section>
@endsection