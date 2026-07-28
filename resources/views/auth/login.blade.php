@extends('layouts.guest')

@section('title', 'Log in')

@section('content')
    <x-ui.card>
        <x-slot:header>
            <h1 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Sign in to your account</h1>
        </x-slot:header>

        @if (session('status'))
            <x-ui.alert variant="success" class="mb-5">
                {{ session('status') }}
            </x-ui.alert>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
            @csrf

            <x-ui.input
                name="email"
                type="email"
                label="Email address"
                autocomplete="username"
                value="{{ old('email') }}"
                required
                autofocus
            />

            <x-ui.input
                name="password"
                type="password"
                label="Password"
                autocomplete="current-password"
                required
            />

            <x-ui.checkbox
                name="remember"
                label="Remember me"
                :checked="old('remember', false)"
            />

            <x-ui.button type="submit" class="w-full justify-center">
                Sign in
            </x-ui.button>
        </form>
    </x-ui.card>
@endsection
