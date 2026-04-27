@extends('layout')

@section('header', 'Profile')

@section('content')
<div class="max-w-2xl mx-auto bg-card border border-border rounded-xl shadow-sm p-8 transition-colors">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground tracking-tight">Account Settings</h3>
        <p class="text-sm text-muted-foreground mt-1">Update your personal details below.</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
        @csrf
        
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none text-foreground" for="name">
                Full Name
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-muted-foreground">
                    <i class="fa-regular fa-user w-4"></i>
                </div>
                <input type="text" name="name" id="name" class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 pl-10 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors" value="{{ old('name', Auth::user()->name) }}" required>
            </div>
            @error('name') <span class="text-destructive text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium leading-none text-foreground" for="email">
                Email Address
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-muted-foreground">
                    <i class="fa-regular fa-envelope w-4"></i>
                </div>
                <input type="email" name="email" id="email" class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 pl-10 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors" value="{{ old('email', Auth::user()->email) }}" required>
            </div>
            @error('email') <span class="text-destructive text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-border mt-6">
            <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-6 py-2 shadow-sm">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
