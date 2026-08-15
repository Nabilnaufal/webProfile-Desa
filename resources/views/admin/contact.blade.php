@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('active', 'contact')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.dashboard'),
        'backLabel' => '← Dashboard',
        'title' => 'Pesan Masuk',
    ])
@endsection

@section('content')
    <div
        class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem]">
        <div>
            <div class="kicker">Pengaduan & Pesan</div>
            <h1>Pesan Masuk</h1>
        </div>
    </div>
    <div class="card card-body p-(--panel-padding)">
        <div class="table-wrap overflow-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-12 text-center">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Waktu Kirim</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $index => $item)
                        <tr>
                            <td class="text-center font-medium">{{ $data->firstItem() + $index }}</td>
                            <td class="font-semibold text-gray-900">{{ $item->nama }}</td>
                            <td>
                                <a href="mailto:{{ $item->email }}" class="text-sky-600 hover:underline">
                                    {{ $item->email }}
                                </a>
                            </td>
                            <td class="max-w-md">
                                <p class="line-clamp-2 text-gray-700 whitespace-pre-line" title="{{ $item->pesan }}">
                                    {{ $item->pesan }}
                                </p>
                            </td>
                            <td class="whitespace-nowrap text-sm text-gray-500">
                                {{ $item->created_at->translatedFormat('d M Y H:i') }}
                                <small class="block text-xs text-gray-400">({{ $item->created_at->diffForHumans() }})</small>
                            </td>
                            <td class="text-right">
                                <form action="{{ route('admin.contact.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button title="Hapus Pesan" type="submit"
                                        class="w-8 h-8 inline-flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-lg transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">
                                <i class="fa-solid fa-inbox text-3xl mb-2 text-gray-300 block"></i>
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{-- Pagination --}}
            @if (isset($data) && $data->hasPages())
                <div class="mt-8">
                    {{ $data->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
