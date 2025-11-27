@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto mt-10">

    <!-- Header Game -->
    <div class="bg-white p-6 rounded-xl shadow-md mb-8 flex items-center space-x-4">
        <img src="{{ asset('uploads/games/'.$game->image) }}" class="w-20 h-20 rounded-lg object-cover">
        
        <div>
            <h1 class="text-2xl font-bold">{{ $game->title }}</h1>
            <p class="text-gray-600">{{ $game->description }}</p>
        </div>
    </div>

    <!-- Pilih Nominal -->
    <div class="bg-white p-6 rounded-xl shadow-md mb-8">
        <h2 class="text-xl font-semibold mb-4">2. Pilih Nominal Top-Up</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @foreach($game->denominations as $item)
            <div 
                class="p-4 rounded-lg border hover:bg-blue-600 hover:text-white cursor-pointer transition"
                onclick="selectPackage('{{ $item['id'] }}', '{{ $item['price'] }}')"
            >
                <p class="font-semibold">{{ $item['id'] }} {{ $game->title }} Diamonds</p>
                <p class="text-yellow-500 font-bold">IDR {{ number_format($item['price'],0,',','.') }}</p>
            </div>
            @endforeach

        </div>
    </div>

    <!-- Checkout -->
    <div class="bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-xl font-semibold mb-4">Checkout</h2>

        <p><strong>Paket:</strong> <span id="selectedPackage">Belum dipilih</span></p>
        <p><strong>Total:</strong> IDR <span id="selectedPrice">0</span></p>

        <button class="mt-4 px-6 py-2 bg-blue-500 text-white rounded-lg">Beli Sekarang</button>
    </div>

</div>

<script>
function selectPackage(id, price) {
    document.getElementById("selectedPackage").textContent = id + " Diamonds";
    document.getElementById("selectedPrice").textContent = Number(price).toLocaleString();
}
</script>

@endsection
