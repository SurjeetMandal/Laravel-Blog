@extends('layouts.app')

@section('title', 'New Post')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Write a New Post</h1>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST" class="bg-white border border-[#E2DFD3] p-8 space-y-6">
    @csrf

    <div>
        <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Title</label>
        <input
            type="text"
            name="title"
            value="{{ old('title') }}"
            class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Fraunces] text-2xl focus:outline-none focus:border-[#5B6B4F]"
            placeholder="Untitled"
        >
    </div>

    <div>
        <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Body</label>
        <textarea
            name="body"
            rows="12"
            class="w-full border border-[#E2DFD3] px-4 py-3 font-[Literata] text-lg leading-relaxed focus:outline-none focus:border-[#5B6B4F]"
            placeholder="Begin writing..."
        >{{ old('body') }}</textarea>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-6 py-3 bg-[#5B6B4F] text-white hover:bg-[#46543E] transition">
            Publish
        </button>
        <a href="{{ route('posts.index') }}" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-6 py-3 border border-[#211F1A] hover:bg-[#211F1A] hover:text-white transition">
            Cancel
        </a>
    </div>
</form>
@endsection
