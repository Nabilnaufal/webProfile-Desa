{{-- Partial Template Flash Message Admin --}}
@if (session('success') || session('succes'))
    <div class="alert alert-success" role="alert" id="flash-alert-success">
        <div class="alert-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="alert-content">
            <div class="alert-title">Berhasil</div>
            <div class="alert-message">{{ session('success') ?? session('succes') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('danger') || session('error'))
    <div class="alert alert-danger" role="alert" id="flash-alert-danger">
        <div class="alert-icon">
            <i class="fa-solid fa-circle-exclamation"></i>
        </div>
        <div class="alert-content">
            <div class="alert-title">Gagal</div>
            <div class="alert-message">{{ session('danger') ?? session('error') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning" role="alert" id="flash-alert-warning">
        <div class="alert-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div class="alert-content">
            <div class="alert-title">Peringatan</div>
            <div class="alert-message">{{ session('warning') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('info') || session('status'))
    <div class="alert alert-info" role="alert" id="flash-alert-info">
        <div class="alert-icon">
            <i class="fa-solid fa-circle-info"></i>
        </div>
        <div class="alert-content">
            <div class="alert-title">Informasi</div>
            <div class="alert-message">{{ session('info') ?? session('status') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="this.closest('.alert').remove()" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif
