@extends('layouts.app')
@section('content')

<div class="max-w-3xl mx-auto py-10 px-4">
    <div class="mb-4">
        <a href="{{ route('transactions.index') }}" class="inline-block px-4 py-2 bg-gradient-to-r from-[#a855f7] to-[#c084fc] text-white rounded-md shadow">← Kembali ke Transaksi</a>
    </div>

    <div class="bg-[#1a0b2e]/60 p-6 rounded-xl border border-purple-500/30 shadow-lg shadow-purple-500/10">
        <div class="flex items-center space-x-4 mb-4">
            @php
                // image finder (search uploads and uploads/games with alias support)
                function find_game_image_local(array $keys) {
                    $dirs = [public_path('uploads/games'), public_path('uploads')];
                    $allFiles = [];
                    foreach ($dirs as $dir) {
                        if (!is_dir($dir)) continue;
                        $files = array_values(array_filter(scandir($dir), function($f) use ($dir) {
                            return is_file($dir . DIRECTORY_SEPARATOR . $f) && !in_array($f, ['.', '..']);
                        }));
                        foreach ($files as $f) { $allFiles[] = ['dir'=>$dir,'file'=>$f]; }
                    }
                    $normalize = function($s){ $s=(string)$s; $s=mb_strtolower($s); $s=preg_replace('/\.[a-z0-9]{1,5}$/i','',$s); $s=preg_replace('/[^a-z0-9]+/u','',$s); return $s; };
                    $normKeys = array_map($normalize,$keys);
                    foreach ($allFiles as $entry) {
                        $n = pathinfo($entry['file'], PATHINFO_FILENAME); $nn = $normalize($n);
                        foreach ($normKeys as $k) { if ($k==='') continue; if ($nn===$k || strpos($nn,$k)!==false || strpos($k,$nn)!==false) return asset(str_replace(public_path(),'',$entry['dir']).'/'.$entry['file']); }
                    }
                    // alias simple checks
                    $alias = ['minecraft'=>'minecraft','battlefield'=>'battlefield','blackmyth'=>'black myth','gta'=>'gta'];
                    foreach ($allFiles as $entry) {
                        $n = pathinfo($entry['file'], PATHINFO_FILENAME); $nn = $normalize($n);
                        foreach ($alias as $aKey => $aVal) {
                            if (strpos($nn, preg_replace('/[^a-z0-9]+/','', $aVal)) !== false) {
                                return asset(str_replace(public_path(),'',$entry['dir']).'/'.$entry['file']);
                            }
                        }
                    }
                    return null;
                }

                $img = $tx->game->image ?? '';
                $imgUrl = null;
                if ($img && file_exists(public_path($img))) {
                    $imgUrl = asset($img);
                } elseif ($img && file_exists(public_path('uploads/games/'.basename($img)))) {
                    $imgUrl = asset('uploads/games/'.basename($img));
                }
                if (! $imgUrl) {
                    $imgUrl = find_game_image_local([$tx->game->code ?? '', $tx->game->title ?? '', (string)($tx->game->id ?? '')]);
                }
                if (! $imgUrl) {
                    $imgUrl = asset('uploads/games/placeholder.svg');
                }
            @endphp
            <img src="{{ $imgUrl }}" alt="{{ $tx->game->title ?? '-' }}" class="w-20 h-20 rounded-lg object-cover border border-purple-500/30">
            <div>
                <h1 class="text-2xl font-bold text-[#c084fc]">{{ $tx->game->title ?? '-' }}</h1>
                <p class="text-gray-300">{{ $tx->game->description ?? '' }}</p>
            </div>
            <div class="ml-auto text-right">
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    @if($tx->status=='success') bg-green-500/20 text-green-300
                    @elseif($tx->status=='pending') bg-yellow-500/20 text-yellow-300
                    @else bg-red-500/20 text-red-300 @endif">
                    {{ ucfirst($tx->status) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="text-gray-300">
                <div class="mb-2"><strong>Order ID:</strong> <span class="font-mono">{{ $tx->order_id }}</span></div>
                <div class="mb-2"><strong>Player ID:</strong> {{ $tx->player_id }}</div>
                @if(!empty($tx->meta['server_id']))
                    <div class="mb-2"><strong>Server ID:</strong> {{ $tx->meta['server_id'] }}</div>
                @endif
                @if(!empty($tx->meta['buyer_email']))
                    <div class="mb-2"><strong>Email:</strong> {{ $tx->meta['buyer_email'] }}</div>
                @endif
                <div class="mb-2"><strong>Metode Pembayaran:</strong> {{ $tx->payment_method ?? $tx->metode ?? '-' }}</div>
                <div class="mb-2"><strong>Paket / Nominal:</strong> IDR {{ number_format($tx->nominal ?? $tx->amount,0,',','.') }}</div>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold text-[#f472b6]">IDR {{ number_format($tx->amount,0,',','.') }}</div>
                <div class="text-sm text-gray-400 mt-2">{{ $tx->created_at->format('d M Y, H:i') }}</div>
                <div class="mt-4 text-xs text-gray-400">Status sistem: <code class="bg-[#0F0F23]/60 p-1 rounded">{{ $tx->status }}</code></div>
            </div>
        </div>

        {{-- Additional meta details hidden from user-facing view (kept for backend) --}}

        {{-- Payment instructions based on chosen method --}}
        @php
            $method = strtolower($tx->payment_method ?? $tx->metode ?? '');
        @endphp
        <div class="mt-6 bg-[#0F0F23]/60 p-6 rounded-lg border border-purple-500/20">
            <h3 class="text-lg font-semibold text-white mb-3">Instruksi Pembayaran</h3>

            @if(in_array($method, ['dana','ovo','shopeepay']))
                <div class="text-gray-200 mb-4">
                    <p class="mb-2">Metode: <strong class="text-white">{{ strtoupper($method) }}</strong></p>
                    <p class="mb-2">Silakan lakukan pembayaran menggunakan aplikasi e-wallet Anda ke nomor/perangkat tujuan berikut:</p>
                    <ul class="list-disc ml-5 text-gray-300">
                        <li>Nomor / Akun: <strong class="text-white">0812-xxxx-xxxx (akun merchant)</strong></li>
                        <li>Jumlah: <strong class="text-white">IDR {{ number_format($tx->amount,0,',','.') }}</strong></li>
                    </ul>
                    <p class="mt-3 text-sm text-gray-400">Setelah membayar, kembali ke halaman transaksi ini dan unggah bukti atau tunggu konfirmasi otomatis jika sistem mendeteksi pembayaran.</p>
                </div>

            @elseif($method === 'qris')
                <div class="text-gray-200 mb-4">
                    <p class="mb-2">Metode: <strong class="text-white">QRIS</strong></p>
                    <p class="mb-2">Scan QR di bawah ini menggunakan aplikasi pembayaran Anda:</p>
                    <div class="mt-4 mb-2">
                        {{-- Try meta qris_image, then fallback to common upload locations --}}
                        @php
                            $qrisImg = null;
                            if (!empty($tx->meta['qris_image'])) {
                                $qrisImg = asset($tx->meta['qris_image']);
                            } elseif (file_exists(public_path('uploads/qris.png'))) {
                                $qrisImg = asset('uploads/qris.png');
                            } elseif (file_exists(public_path('uploads/games/qris.png'))) {
                                $qrisImg = asset('uploads/games/qris.png');
                            }
                        @endphp

                        @if($qrisImg)
                            <img src="{{ $qrisImg }}" alt="QRIS" class="w-44 h-44 object-contain mx-auto rounded-md">
                        @else
                            <div class="w-44 h-44 bg-gray-800 mx-auto rounded-md flex items-center justify-center text-gray-400">QRIS</div>
                        @endif
                    </div>
                    <p class="mt-3 text-sm text-gray-400">Jumlah yang harus dibayar: <strong class="text-white">IDR {{ number_format($tx->amount,0,',','.') }}</strong></p>
                </div>

            @elseif(in_array($method, ['bca','mandiri']))
                <div class="text-gray-200 mb-4">
                    <p class="mb-2">Metode: <strong class="text-white">{{ strtoupper($method) }}</strong></p>
                    <p class="mb-2">Silakan transfer ke rekening berikut:</p>
                    <ul class="list-disc ml-5 text-gray-300">
                        @if($method === 'bca')
                            <li>Bank: <strong class="text-white">BCA</strong></li>
                            <li>Nomor Rekening: <strong class="text-white">1234567890</strong></li>
                            <li>Atas Nama: <strong class="text-white">TOPUP KUU</strong></li>
                        @else
                            <li>Bank: <strong class="text-white">Mandiri</strong></li>
                            <li>Nomor Rekening: <strong class="text-white">0987654321</strong></li>
                            <li>Atas Nama: <strong class="text-white">TOPUP KUU</strong></li>
                        @endif
                    </ul>
                    <p class="mt-3 text-sm text-gray-400">Jumlah transfer harus sama dengan total transaksi: <strong class="text-white">IDR {{ number_format($tx->amount,0,',','.') }}</strong>. Setelah transfer, unggah bukti transfer dari halaman profil atau hubungi admin untuk konfirmasi.</p>
                </div>

            @else
                <div class="text-gray-200 mb-4">
                    <p>Metode pembayaran: <strong class="text-white">{{ strtoupper($method ?: '-') }}</strong></p>
                    <p class="text-sm text-gray-400">Instruksi pembayaran tidak tersedia untuk metode ini. Silakan hubungi dukungan atau cek detail tambahan pada bagian <em>Detail Tambahan</em>.</p>
                </div>
            @endif

        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ url('/topup/' . $tx->game->id) }}" class="px-4 py-2 bg-gradient-to-r from-[#ec4899] to-[#f472b6] rounded text-white">Beli Lagi</a>
            @if($tx->status === 'success')
                <a href="{{ route('transactions.success', $tx) }}" class="px-4 py-2 bg-green-500/20 border border-green-400 text-white rounded">Lihat Halaman Sukses</a>
            @endif
        </div>

    </div>
</div>

@endsection
