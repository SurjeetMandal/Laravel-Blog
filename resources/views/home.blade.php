@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1 class="font-[Fraunces] text-3xl font-semibold mb-10">Latest Entries</h1>

    <div class="space-y-8">
        @forelse ($posts as $post)
            <article class="relative flex bg-white border border-[#E2DFD3]">
                <div class="flex items-center justify-center w-10 bg-[#5B6B4F] text-white">
                    <span class="font-[JetBrains_Mono] text-[10px] uppercase tracking-widest [writing-mode:vertical-rl] rotate-180 py-3">
                        {{ max(1, ceil(str_word_count($post->body) / 200)) }} min read
                    </span>
                </div>
                <div class="p-6 flex-1">
                    <h2 class="font-[Fraunces] text-2xl font-medium mb-2">
                        <a href="{{ route('posts.show', $post) }}" class="hover:text-[#5B6B4F] transition">
                            {{ $post->title }}
                        </a>
                    </h2>
                    <p class="text-[#211F1A]/80 leading-relaxed">{{ Str::limit($post->body, 160) }}</p>
                    <p class="font-[JetBrains_Mono] text-xs text-[#5B6B4F] mt-4 uppercase tracking-wide">
                        {{ $post->user->name }} &middot; {{ $post->created_at->diffForHumans() }}
                    </p>
                </div>
            </article>
        @empty
            <p class="text-[#5B6B4F] font-[JetBrains_Mono] text-sm">No entries yet. The first page is always the hardest.</p>
        @endforelse
    </div>
@endsection
