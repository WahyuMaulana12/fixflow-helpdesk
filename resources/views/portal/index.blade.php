<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixFlow – IT Helpdesk & Ticketing Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                    F
                </div>
                <div>
                    <span class="font-bold text-slate-900 text-lg tracking-tight">FixFlow</span>
                    <span class="hidden sm:inline-block text-xs font-medium bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full ml-1.5">IT Helpdesk</span>
                </div>
            </a>
            <div class="flex items-center gap-4">
                <a href="#buat-tiket" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Buat Laporan</a>
                <a href="/admin" class="inline-flex items-center gap-1.5 text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 px-4 py-2 rounded-lg transition shadow-sm">
                    Login Tim IT &rarr;
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section & Pelacakan Tiket -->
    <header class="bg-gradient-to-b from-blue-50/80 via-white to-slate-50 border-b border-slate-200/60 py-14 sm:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100/80 text-blue-700 mb-4">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                Layanan Dukungan Teknis Internal
            </span>
            <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 tracking-tight leading-tight">
                Ada Kendala Perangkat atau Jaringan? <span class="text-blue-600">Laporkan ke Tim IT</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
                Kirim tiket keluhan tanpa perlu login dan pantau progres penanganannya secara real-time menggunakan nomor tiket Anda.
            </p>

            <!-- Search Box Lacak Tiket -->
            <form action="{{ route('tickets.search') }}" method="GET" class="mt-8 max-w-xl mx-auto">
                <div class="flex flex-col sm:flex-row gap-2 p-2 bg-white rounded-2xl shadow-md border border-slate-200">
                    <input
                        type="text"
                        name="ticket_number"
                        placeholder="Masukkan Nomor Tiket (Contoh: HD-2026-001)"
                        required
                        class="flex-1 px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none rounded-xl"
                    >
                    <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl transition shadow-sm cursor-pointer">
                        Lacak Status
                    </button>
                </div>
                @if(session('error'))
                    <p class="mt-3 text-sm text-rose-600 font-medium bg-rose-50 border border-rose-200 rounded-lg py-2 px-3">
                        {{ session('error') }}
                    </p>
                @endif
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main id="buat-tiket" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            <!-- Kolom Kiri (2 Kolom): Form Pembuatan Tiket -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="border-b border-slate-100 pb-5 mb-6">
                    <h2 class="text-xl font-bold text-slate-900">Buat Tiket Kendala Baru</h2>
                    <p class="text-sm text-slate-500 mt-1">Lengkapi detail di bawah ini agar tim teknis dapat segera menangani kendala Anda.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap Pelapor <span class="text-rose-500">*</span></label>
                            <input type="text" name="requester_name" value="{{ old('requester_name') }}" required placeholder="Contoh: Budi Santoso"
                                class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Kantor (Opsional)</label>
                            <input type="email" name="requester_email" value="{{ old('requester_email') }}" placeholder="budi@perusahaan.com"
                                class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Divisi / Bagian <span class="text-rose-500">*</span></label>
                            <select name="department_id" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                                <option value="">-- Pilih Divisi --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Masalah <span class="text-rose-500">*</span></label>
                            <select name="category_id" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tingkat Urgensi <span class="text-rose-500">*</span></label>
                            <select name="priority" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                                <option value="low">Low (Tidak Mendesak)</option>
                                <option value="medium" selected>Medium (Normal)</option>
                                <option value="high">High (Mendesak)</option>
                                <option value="urgent">Urgent (Darurat / Operasional Berhenti)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul / Ringkasan Kendala <span class="text-rose-500">*</span></label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Printer kasir tidak terdeteksi di komputer"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi Detail Masalah <span class="text-rose-500">*</span></label>
                        <textarea name="description" rows="4" required placeholder="Jelaskan kronologi kendala, pesan error yang muncul, atau lokasi perangkat..."
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Lampiran Foto / Screenshot (Maks. 2MB)</label>
                        <input type="file" name="attachment" accept="image/*"
                            class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-sm transition cursor-pointer">
                            Kirim Tiket Laporan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kolom Kanan (1 Kolom): Info SLA & Tiket Terbaru -->
            <div class="space-y-6">
                <!-- Kartu Target SLA -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h3 class="font-bold text-slate-900 text-base mb-3">Target Waktu Respon (SLA)</h3>
                    <div class="space-y-3 text-sm">
                        @foreach($categories as $cat)
                            <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                                <span class="text-slate-600">{{ $cat->name }}</span>
                                <span class="font-semibold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-md">&le; {{ $cat->sla_hours }} Jam</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kartu Aktivitas Tiket Terbaru -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h3 class="font-bold text-slate-900 text-base mb-3">Status Tiket Terkini</h3>
                    <div class="space-y-3">
                        @foreach($recentTickets as $item)
                            <a href="{{ route('tickets.track', $item->ticket_number) }}" class="block p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/30 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-bold text-blue-600">{{ $item->ticket_number }}</span>
                                    @php
                                        $badgeColors = [
                                            'open' => 'bg-blue-50 text-blue-700',
                                            'in_progress' => 'bg-amber-50 text-amber-700',
                                            'resolved' => 'bg-emerald-50 text-emerald-700',
                                            'closed' => 'bg-slate-100 text-slate-600',
                                        ];
                                    @endphp
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $badgeColors[$item->status] ?? 'bg-slate-100' }}">
                                        {{ strtoupper(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </div>
                                <p class="text-sm font-medium text-slate-800 line-clamp-1">{{ $item->subject }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $item->department->name }} &bull; {{ $item->created_at->diffForHumans() }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 mt-12">
        <div class="max-w-6xl mx-auto px-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} FixFlow IT Helpdesk System. Dibangun dengan Laravel & Filament.
        </div>
    </footer>

</body>
</html>
