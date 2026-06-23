@extends('layouts.master')

@section('title', 'Edit Pasien')
@section('meta-tag')
    <meta name="description" content="Edit data pasien">
@endsection

@section('subtitle', 'Edit informasi pasien dan simpan perubahan data pasien')

@section('content')
<section class="section">
    <div class="pas-form-hero mb-4">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <div style="width:42px;height:42px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-pencil-square fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5">Edit Pasien</div>
                    <div style="opacity:.75;font-size:.83rem">{{ $pasien->nama }}</div>
                </div>
            </div>
            <a href="{{ route('pasien.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-radius:8px;border:none">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="pas-form-card">
        <form action="{{ route('pasien.update', $pasien) }}" method="POST">
            @csrf
            @method('PUT')
            @include('pages.pasien._form')
        </form>
    </div>
</section>
@endsection

@push('styles')
<style>
    .pas-form-hero{
        background:linear-gradient(135deg,#0f2044 0%,#1d4ed8 60%,#0891b2 100%);
        border-radius:16px;padding:1.5rem 2rem;color:#fff;
        box-shadow:0 8px 32px rgba(15,32,68,.2);
    }
    .pas-form-card{
        border:1.5px solid #e2e8f0;border-radius:14px;
        background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.04);
        padding:1.75rem 2rem;
    }
</style>
@endpush
