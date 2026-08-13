@extends('layouts.app')

@section('title',  'Edit Post')

@section('content')
<h1 class="text-3xl font-bold mb-6">Edit Post</h1>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $post->title) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Body</label>
            <textarea
                name="body"
                rows="10"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >{{ old('body', $post->body) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition">
                Update Post
            </button>
            <a href="{{ route('posts.show', $post) }}" class="px-5 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>
@endsection
