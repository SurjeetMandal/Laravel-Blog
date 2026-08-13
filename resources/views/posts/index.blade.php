@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <div class="flex justify-between items-end mb-10 pb-4 border-b-2 border-[#211F1A]">
        <h1 class="font-[Fraunces] text-3xl font-semibold">Manuscript Room</h1>
        <a href="{{ route('posts.create') }}" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-4 py-2 bg-[#5B6B4F] text-white hover:bg-[#46543E] transition">
            + New Entry
        </a>
    </div>

    <div class="space-y-4">
        @forelse ($posts as $post)
            <div class="flex items-center justify-between bg-white border border-[#E2DFD3] px-6 py-4">
                <div>
                    <h2 class="font-[Fraunces] text-xl font-medium">
                        <a href="{{ route('posts.show', $post) }}" class="hover:text-[#5B6B4F] transition">
                            {{ $post->title }}
                        </a>
                    </h2>
                    <p class="font-[JetBrains_Mono] text-xs text-[#5B6B4F] mt-1 uppercase tracking-wide">
                        by {{ $post->user->name }} &middot; {{ $post->created_at->diffForHumans() }}
                    </p>
                </div>

                <div class="flex gap-2 shrink-0 ml-6">
                    <a href="{{ route('posts.edit', $post) }}" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-3 py-2 border border-[#211F1A] hover:bg-[#211F1A] hover:text-white transition">
                        Edit
                    </a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-3 py-2 border border-[#B8863B] text-[#B8863B] hover:bg-[#B8863B] hover:text-white transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-[#5B6B4F] font-[JetBrains_Mono] text-sm">Nothing written yet.</p>
        @endforelse
    </div>
@endsection
