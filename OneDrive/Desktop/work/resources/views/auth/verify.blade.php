<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Verify Email</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
            <div class="text-center mb-8">
                <div class="text-indigo-500 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Verify Your Email</h1>
                <p class="text-gray-500 mt-2">Enter the 6-digit code sent to your email</p>
            </div>

            @if(session('message'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6">
                    {{ session('message') }}
                </div>
            @endif

            @if(session('verification_code'))
                <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg mb-6">
                    <span class="font-medium">Your verification code:</span> <strong class="text-2xl tracking-widest">{{ session('verification_code') }}</strong>
                </div>
            @elseif(app()->environment('local') && Auth::user()?->verification_code)
                <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg mb-6">
                    <span class="font-medium">Your verification code:</span> <strong class="text-2xl tracking-widest">{{ Auth::user()->verification_code }}</strong>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
                    {{ $errors->first('code') }}
                </div>
            @endif

            <form action="{{ route('verification.verify') }}" method="POST">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Verification Code</label>
                        <input type="text" id="code" name="code" placeholder="000000" maxlength="6" required autofocus class="w-full text-center text-2xl tracking-[0.5em] border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition">
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">Verify Email</button>
                </div>
            </form>

            <form action="{{ route('verification.resend') }}" method="POST" class="text-center mt-6">
                @csrf
                <p class="text-sm text-gray-500 mb-2">Didn't receive the code?</p>
                <button type="submit" class="text-indigo-600 hover:text-indigo-800 font-medium">Resend code</button>
            </form>
        </div>
    </div>
 @include('layouts.footer')
