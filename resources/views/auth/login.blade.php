@php 
    $hide_footer = true;
@endphp

@extends('layouts.app')

@section('title', 'Login')

@section('content')

<style>
    /* reuse register styles: translucent blurred card, green input glow, pink button */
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
    <div class="w-full max-w-md card-register text-[#d4ffea] p-8 rounded-3xl shadow-2xl">

    <h1 class="text-4xl font-extrabold text-center mb-6 neon-title uppercase tracking-wider">Login Akun</h1>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="bg-red-900 border border-red-600 p-3 mb-5 text-red-200 rounded-lg text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- EMAIL --}}
        <div class="mb-5">
            <label class="block font-semibold mb-1 text-gray-200">Email</label>
            <input 
                type="email" 
                name="email"
                class="input-glow w-full bg-[#0b0f0e] border border-[#1d2a26] p-3 rounded-lg outline-none transition-all"
                required>
        </div>

        {{-- PASSWORD --}}
        <div class="mb-6">
            <label class="block font-semibold mb-1 text-gray-200">Password</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    name="password"
                    id="passwordInput"
                    class="input-glow w-full bg-[#0b0f0e] border border-[#1d2a26] p-3 rounded-lg outline-none transition-all"
                    required>
                <button 
                    type="button" 
                    class="toggle-password" 
                    id="togglePasswordBtn"
                    onclick="togglePassword()">
                    👁️
                </button>
            </div>
        </div>

        {{-- BUTTON LOGIN --}}
        <button 
            class="register-btn w-full bg-gradient-to-r from-[#ec4899] to-[#f472b6] hover:from-[#f472b6] hover:to-[#ec4899] text-white font-semibold p-3 rounded-lg transition-all duration-200">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-gray-300">
        Belum punya akun?  
        <a href="{{ route('register') }}" class="text-[#ec4899] hover:text-[#f472b6] font-semibold transition-all">
            Register
        </a>
    </p>

    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const btn = document.getElementById('togglePasswordBtn');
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

