@php
    $hide_footer = true;
@endphp

@extends('layouts.app')

@section('title', 'Register')

@section('content')

<style>
    /* Use the global .neon-title from layout for the purple site accent */

    .card-register {
        background: rgba(7, 11, 10, 0.86);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(26, 36, 33, 0.45);
    }

    .input-glow {
        border-color: rgba(26,36,33,0.6);
        transition: box-shadow .18s ease, border-color .12s ease;
    }

    .input-glow::placeholder { color: rgba(255,255,255,0.45); }

    .input-glow:focus {
        border-color: #0aff7a !important;
        box-shadow: 0 6px 18px rgba(10,255,122,0.06), 0 0 12px rgba(10,255,122,0.12);
        outline: none;
    }

    .register-btn {
        box-shadow: 0 14px 28px rgba(236,72,153,0.18), 0 6px 12px rgba(236,72,153,0.12);
        transition: transform .14s ease, box-shadow .14s ease;
    }

    .register-btn:hover { transform: translateY(-2px); box-shadow: 0 20px 36px rgba(236,72,153,0.24); }

    .password-wrapper { 
        position: relative; 
        display: flex;
        align-items: center;
    }
    .password-wrapper input {
        padding-right: 40px;
    }
    .toggle-password {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: #0aff7a;
        cursor: pointer;
        font-size: 16px;
        padding: 4px 6px;
        transition: color .2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .toggle-password:hover { color: #26ff9a; }

</style>

<div class="min-h-[70vh] flex items-center justify-center">
        <div class="w-full max-w-md card-register text-[#d4ffea] 
            p-8 rounded-3xl shadow-2xl">

    <h1 class="text-4xl font-extrabold text-center mb-6 neon-title uppercase tracking-wider">
        Buat Akun
    </h1>

    @if ($errors->any())
        <div class="bg-red-900 border border-red-600 p-3 mb-5 text-red-200 rounded-lg text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-5">
            <label class="block font-semibold mb-1 text-gray-200">Full Name</label>
            <input 
                type="text" 
                name="name" 
                class="w-full bg-[#0b0f0e] border border-[#1a2421] p-3 rounded-lg 
                outline-none input-glow"
                placeholder="Your Name"
                required>
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1 text-gray-200">Email</label>
            <input 
                type="email" 
                name="email" 
                class="w-full bg-[#0b0f0e] border border-[#1a2421] p-3 rounded-lg 
                outline-none input-glow"
                placeholder="example@mail.com"
                required>
        </div>

        <div class="mb-5">
            <label class="block font-semibold mb-1 text-gray-200">Password</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    name="password" 
                    id="passwordInput"
                    class="w-full bg-[#0b0f0e] border border-[#1a2421] p-3 rounded-lg 
                    outline-none input-glow"
                    placeholder="*******"
                    required>
                <button 
                    type="button" 
                    class="toggle-password" 
                    onclick="togglePassword('passwordInput')">
                    👁️
                </button>
            </div>
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-1 text-gray-200">Confirm Password</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="confirmPasswordInput"
                    class="w-full bg-[#0b0f0e] border border-[#1a2421] p-3 rounded-lg 
                    outline-none input-glow"
                    placeholder="*******"
                    required>
                <button 
                    type="button" 
                    class="toggle-password" 
                    onclick="togglePassword('confirmPasswordInput')">
                    👁️
                </button>
            </div>
        </div>

        <button class="w-full bg-gradient-to-r from-[#ec4899] to-[#f472b6] hover:from-[#f472b6] hover:to-[#ec4899] 
                       text-white font-semibold p-3 rounded-lg 
                       transition-all duration-200 register-btn">
            Register
        </button>
    </form>

    <p class="mt-6 text-center text-gray-300">
        Sudah punya akun?  
        <a href="{{ route('login') }}" class="text-[#ec4899] hover:text-[#f472b6] font-semibold">
            Login Disini
        </a>
    </p>

    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const btn = event.target;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '👁️‍🗨️';
    } else {
        input.type = 'password';
        btn.textContent = '👁️';
    }
}
</script>

@endsection
