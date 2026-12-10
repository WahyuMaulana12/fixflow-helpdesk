<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Tiket {{ $ticket->ticket_number }} – FixFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600 flex items-center gap-2">
                &larr; Kembali ke Portal Utama
            </a>
            <span class="font-bold text-slate-900">FixFlow <span class="text-blue-600">Tracker</span></span>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-10">

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Header Tiket -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-lg">{{ $ticket->ticket_number }}</span>
                    <span class="text-xs text-slate-400">Dilaporkan pada {{ $ticket->created_at->format('d M Y, H:i') }}</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-2">{{ $ticket->subject }}</h1>
            </div>
            <div>
                @php
                    $statusStyles = [
                        'open' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'in_progress' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'closed' => 'bg-slate-100 text-slate-700 border-slate-200',
                    ];
                @endphp
                <span class="inline-block px-4 py-2 rounded-xl border text-xs font-bold tracking-wide {{ $statusStyles[$ticket->status] ?? '' }}">
                    STATUS: {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- Kolom Kiri: Detail Informasi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h2 class="font-bold text-slate-900 text-base border-b border-slate-100 pb-3">Informasi Laporan</h2>

                <div class="text-sm space-y-3">
                    <div>
                        <span class="text-slate-400 block text-xs">Pelapor</span>
                        <span class="font-semibold text-slate-800">{{ $ticket->requester_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-xs">Divisi / Departemen</span>
                        <span class="font-semibold text-slate-800">{{ $ticket->department->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-xs">Kategori Kendala</span>
                        <span class="font-semibold text-slate-800">{{ $ticket->category->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-xs">Tingkat Prioritas</span>
                        <span class="font-semibold uppercase text-slate-800">{{ $ticket->priority }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-xs">Teknisi Penanggung Jawab</span>
                        <span class="font-semibold text-blue-700">{{ $ticket->assignee->name ?? 'Menunggu penugasan teknisi' }}</span>
                    </div>
                </div>

                @if($ticket->attachment)
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-slate-400 block text-xs mb-2">Lampiran Foto</span>
                        <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank">
                            <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Lampiran Kendala" class="rounded-xl border border-slate-200 w-full object-cover max-h-48">
                        </a>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Riwayat Progres & Diskusi -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-900 text-base border-b border-slate-100 pb-3 mb-5">Riwayat Penanganan & Diskusi</h2>

                <div class="space-y-4 mb-6">
                    <!-- Pesan Awal Pelapor -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-bold text-slate-800">{{ $ticket->requester_name }} <span class="font-normal text-slate-400">(Pelapor)</span></span>
                            <span class="text-xs text-slate-400">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $ticket->description }}</p>
                    </div>

                    <!-- Daftar Balasan -->
                    @forelse($ticket->replies as $reply)
                        <div class="p-4 rounded-2xl border {{ $reply->sender_type === 'agent' ? 'bg-blue-50/60 border-blue-200 ml-0 sm:ml-6' : 'bg-slate-50 border-slate-200 mr-0 sm:mr-6' }}">
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold {{ $reply->sender_type === 'agent' ? 'text-blue-700' : 'text-slate-800' }}">
                                        {{ $reply->sender_name }}
                                    </span>
                                    @if($reply->sender_type === 'agent')
                                        <span class="text-[10px] font-bold bg-blue-600 text-white px-2 py-0.5 rounded-full">TIM IT</span>
                                    @endif
                                </div>
                                <span class="text-xs text-slate-400">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $reply->message }}</p>
                        </div>
                    @empty
                        <p class="text-center text-xs text-slate-400 py-4">Belum ada balasan dari Tim IT.</p>
                    @endforelse
                </div>

                <!-- Form Tambah Balasan Pelapor -->
                @if($ticket->status !== 'closed')
                    <form action="{{ route('tickets.reply', $ticket->ticket_number) }}" method="POST" class="border-t border-slate-100 pt-5">
                        @csrf
                        <label class="block text-xs font-bold text-slate-700 mb-2">Kirim Informasi Tambahan / Balasan ke Tim IT</label>
                        <textarea name="message" rows="3" required placeholder="Tulis pesan balasan Anda di sini..."
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none mb-3"></textarea>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-xl transition shadow-sm cursor-pointer">
                            Kirim Balasan
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </main>

</body>
</html>
