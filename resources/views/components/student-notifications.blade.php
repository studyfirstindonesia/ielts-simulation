<details class="group relative" data-header-popup>
    <summary
        class="relative grid size-11 cursor-pointer list-none place-items-center rounded-full text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b72]"
        aria-label="Notifikasi{{ $unreadCount > 0 ? ', ' . $unreadCount . ' belum dibaca' : '' }}"
    >
        <x-heroicon-o-bell class="size-5" aria-hidden="true" />
        @if ($unreadCount > 0)
            <span class="absolute right-0.5 top-0.5 grid min-h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1 text-xs font-bold leading-none text-white" aria-hidden="true">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </summary>

    <section class="absolute right-0 top-full z-40 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl sm:w-96" aria-label="Daftar notifikasi">
        <header class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Notifikasi</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $unreadCount > 0 ? $unreadCount . ' belum dibaca' : 'Semua sudah dibaca' }}
                </p>
            </div>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('student.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="rounded-md px-2 py-1 text-sm font-semibold text-[#126b72] hover:bg-teal-50 hover:underline">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </header>

        <ul class="max-h-[min(26rem,calc(100vh-8rem))] divide-y divide-slate-100 overflow-y-auto">
            @forelse ($notifications as $notification)
                <li>
                    <form method="POST" action="{{ route('student.notifications.open', $notification->id) }}">
                        @csrf
                        <button type="submit" class="flex w-full gap-3 px-5 py-4 text-left hover:bg-slate-50">
                            <span @class([
                                'mt-2 size-2.5 shrink-0 rounded-full',
                                'bg-[#126b72]' => $notification->read_at === null,
                                'bg-transparent' => $notification->read_at !== null,
                            ]) aria-hidden="true"></span>
                            <span class="min-w-0 flex-1">
                                <span @class([
                                    'block text-base text-slate-800',
                                    'font-semibold' => $notification->read_at === null,
                                    'font-medium' => $notification->read_at !== null,
                                ])>
                                    {{ $notification->data['title'] ?? 'Pemberitahuan' }}
                                </span>
                                <span class="mt-1 block text-sm leading-6 text-slate-600">
                                    {{ $notification->data['message'] ?? '' }}
                                </span>
                                <span class="mt-1.5 block text-xs text-slate-400">
                                    <x-local-time :value="$notification->created_at" format="d M Y, H:i" />
                                </span>
                            </span>
                        </button>
                    </form>
                </li>
            @empty
                <li class="px-5 py-10 text-center">
                    <x-heroicon-o-bell-alert class="mx-auto size-8 text-slate-400" aria-hidden="true" />
                    <p class="mt-3 text-base font-semibold text-slate-700">Belum ada notifikasi</p>
                    <p class="mt-1 text-sm text-slate-500">Info paket dan hasil ujianmu akan muncul di sini.</p>
                </li>
            @endforelse
        </ul>
    </section>
</details>
