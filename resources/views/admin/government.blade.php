@extends('layouts.admin')

@section('title', 'Pemerintahan')
@section('active', 'government')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.dashboard'),
        'backLabel' => '← Dashboard',
        'title' => 'Pemerintahan',
    ])
@endsection

@section('content')
    <div class="w-full">
        <div
            class="section-header flex items-end justify-between gap-6 mb-6 max-[640px]:block max-[640px]:mb-5 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
            <div>
                <div class="kicker">
                    Perangkat desa</div>
                <h1>Pemerintahan</h1>
            </div>
            <a class="btn" href="{{ route('admin.government.form') }}">+ Tambah perangkat</a>
        </div>
        <div class="card card-body p-4 sm:p-5 w-full">
            <div class="table-wrap overflow-auto w-full">
                <table class="table table-compact w-full">
                    <thead>
                        <tr>
                            <th class="w-16 text-center">Foto</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th class="w-24 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kabinet as $kabinet)
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <td class="w-16 py-2.5 text-center">
                                    <div
                                        class="w-20 h-20 rounded-full bg-gray-200 overflow-hidden flex items-center justify-center border border-gray-200 mx-auto shrink-0 shadow-xs">
                                        <img src="{{ asset('images/' . $kabinet->foto) }}"
                                            alt="{{ $kabinet->nama_lengkap }}" class="w-full h-full object-cover">
                                    </div>
                                </td>
                                <td class="font-medium text-gray-900 text-sm py-2.5">{{ $kabinet->nama_lengkap }}</td>
                                <td class="text-sm text-gray-600 py-2.5">{{ $kabinet->jabatan }}</td>
                                <td class="text-right py-2.5 w-24">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.government.edit', $kabinet) }}" title="Edit Data"
                                            class="w-8 h-8 inline-flex items-center justify-center text-blue-600 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 rounded-lg transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.government.destroy', $kabinet) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button title="Hapus Data" type="submit"
                                                class="w-8 h-8 inline-flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-lg transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
