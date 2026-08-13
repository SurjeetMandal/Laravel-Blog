@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <h1 class="font-[Fraunces] text-3xl font-semibold mb-10 pb-4 border-b-2 border-[#211F1A]">
        Your Profile
    </h1>

    <div class="space-y-10">

        {{-- Update Profile Information --}}
        <section class="bg-white border border-[#E2DFD3] p-8">
            <h2 class="font-[Fraunces] text-xl font-medium mb-1">Profile Information</h2>
            <p class="font-[JetBrains_Mono] text-xs text-[#5B6B4F] mb-6">Your name and email address.</p>

            @if ($errors->updateProfileInformation ?? false)
                <div class="mb-6 border-l-4 border-[#B8863B] bg-[#F7F5EF] px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->updateProfileInformation->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Literata] text-lg focus:outline-none focus:border-[#5B6B4F]">
                </div>

                <div>
                    <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Literata] text-lg focus:outline-none focus:border-[#5B6B4F]">
                </div>

                <button type="submit" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-6 py-3 bg-[#5B6B4F] text-white hover:bg-[#46543E] transition">
                    Save
                </button>

                @if (session('status') === 'profile-updated')
                    <span class="font-[JetBrains_Mono] text-xs text-[#5B6B4F] ml-3">Saved.</span>
                @endif
            </form>
        </section>

        {{-- Update Password --}}
        <section class="bg-white border border-[#E2DFD3] p-8">
            <h2 class="font-[Fraunces] text-xl font-medium mb-1">Update Password</h2>
            <p class="font-[JetBrains_Mono] text-xs text-[#5B6B4F] mb-6">Use a long, random password to stay secure.</p>

            @if ($errors->updatePassword ?? false)
                <div class="mb-6 border-l-4 border-[#B8863B] bg-[#F7F5EF] px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->updatePassword->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Current Password</label>
                    <input type="password" name="current_password"
                        class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Literata] text-lg focus:outline-none focus:border-[#5B6B4F]">
                </div>

                <div>
                    <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">New Password</label>
                    <input type="password" name="password"
                        class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Literata] text-lg focus:outline-none focus:border-[#5B6B4F]">
                </div>

                <div>
                    <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Literata] text-lg focus:outline-none focus:border-[#5B6B4F]">
                </div>

                <button type="submit" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-6 py-3 bg-[#5B6B4F] text-white hover:bg-[#46543E] transition">
                    Update Password
                </button>
            </form>
        </section>

        {{-- Delete Account --}}
        <section class="bg-white border border-[#B8863B] p-8">
            <h2 class="font-[Fraunces] text-xl font-medium mb-1 text-[#B8863B]">Delete Account</h2>
            <p class="font-[JetBrains_Mono] text-xs text-[#5B6B4F] mb-6">
                This permanently deletes your account and all your posts. There is no undo.
            </p>

            <button type="button" onclick="document.getElementById('confirm-deletion').classList.remove('hidden')"
                class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-6 py-3 border border-[#B8863B] text-[#B8863B] hover:bg-[#B8863B] hover:text-white transition">
                Delete Account
            </button>

            <form id="confirm-deletion" method="POST" action="{{ route('profile.destroy') }}" class="hidden mt-6 space-y-4 border-t border-[#E2DFD3] pt-6">
                @csrf
                @method('DELETE')

                <div>
                    <label class="block font-[JetBrains_Mono] text-xs uppercase tracking-wide text-[#5B6B4F] mb-2">Confirm with your password</label>
                    <input type="password" name="password"
                        class="w-full border-b-2 border-[#E2DFD3] bg-transparent px-1 py-2 font-[Literata] text-lg focus:outline-none focus:border-[#B8863B]">
                </div>

                <button type="submit" class="font-[JetBrains_Mono] text-xs uppercase tracking-wide px-6 py-3 bg-[#B8863B] text-white hover:bg-[#96702F] transition">
                    Confirm Deletion
                </button>
            </form>
        </section>

    </div>
@endsection
