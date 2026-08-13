@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <a href="{{ route('home') }}" class="font-[JetBrains_Mono] text-xs uppercase tracking-widest text-[#5B6B4F] hover:text-[#211F1A] transition">
        &larr; Back to entries
    </a>

    <article class="mt-6">
        <h1 class="font-[Fraunces] text-4xl font-semibold leading-tight mb-3">{{ $post->title }}</h1>
        <p class="font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-10 pb-6 border-b border-[#E2DFD3]">
            {{ $post->user->name }} &middot; {{ $post->created_at->diffForHumans() }} &middot;
            {{ max(1, ceil(str_word_count($post->body) / 200)) }} min read
        </p>

        <div class="prose max-w-none text-lg leading-loose whitespace-pre-line">
            {{ $post->body }}
        </div>

        @if (auth()->check() && auth()->id() === $post->user_id)
            <div class="flex gap-3 mt-12 pt-6 border-t border-[#E2DFD3]">
                <a href="{{ route('posts.edit', $post) }}" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-4 py-2 border border-[#211F1A] hover:bg-[#211F1A] hover:text-white transition">
                    Edit
                </a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-4 py-2 border border-[#B8863B] text-[#B8863B] hover:bg-[#B8863B] hover:text-white transition">
                        Delete
                    </button>
                </form>
            </div>
        @endif
    </article>
@endsection
