@extends('layouts.master')

@section('title', 'Tambah Pasien')
@section('meta-tag')
    <meta name="description" content="Tambah data pasien">
@endsection

@section('subtitle', 'Isi informasi pasien baru')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Pasien</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('pasien.store') }}" method="POST">
                    @csrf
                    @include('pages.pasien._form')
                </form>
            </div>
        </div>
    </section>
@endsection
