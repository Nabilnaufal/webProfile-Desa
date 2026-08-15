@extends('layouts.public')

@section('title', 'Kontak — Desa Marindal 2')
@section('active', 'contact')

@section('content')
    <div
        class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
        <a href="{{ route('home') }}">Home</a>
        / Kontak
    </div>
    <section class="page-hero" data-aos="fade-up">
        <div class="container">
            <div class="kicker">
                Mari terhubung</div>
            <h1>Kontak {{ $data_desa->nama_desa }}</h1>
            <p>Kami siap mendengar, membantu, dan tumbuh bersama warga.</p>
        </div>
    </section>
    <section class="section py-24 max-[640px]:py-13">
        <div
            class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-5.5 min-[641px]:gap-7.5">
            <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                <div class="kicker">
                    Kirim pesan</div>
                <h2>Bagaimana kami bisa membantu?</h2>
                @if (session('success'))
                    <div class="mb-5 p-4 rounded-xl text-emerald-800 bg-emerald-50 border border-emerald-200 text-sm font-medium flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form class="mt-6" action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
                        <div class="form-field">
                            <label class="label" for="name">Nama lengkap</label>
                            <input class="input" id="name" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-field">
                            <label class="label" for="email">Email</label>
                            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-field full col-span-full">
                            <label class="label" for="message">Pesan</label>
                            <textarea class="textarea" id="message" name="pesan" required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <button class="btn mt-5" type="submit">Kirim pesan</button>
                </form>
            </div>
            <aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static">
                <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                    <h3>Kantor Desa</h3>
                    <p class="mt-3.5">
                        {{ $appSettings->alamat }}
                    </p>
                    <p class="mt-3.5">
                        <strong>(0265) 123-456</strong>
                        <br>
                        halo@desamarindal2.id
                    </p>
                    <p class="mt-3.5">Senin–Jumat
                        <br>
                        08.00–15.00 WIB
                    </p>
                </div>
                <div class="map mt-5" data-aos="zoom-in">
                    <a href="https://maps.app.goo.gl/VC4ghhyhDdp3YJbQ6"> <img src="{{ asset('images/kantor_desa.jpeg') }}"
                            class="map" alt=""></a>
                </div>
            </aside>
        </div>
    </section>
@endsection

@section('after_main')
    <div class="toast" data-toast>
        Terima kasih, pesan Anda siap dikirim.</div>
@endsection
