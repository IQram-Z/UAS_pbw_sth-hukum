@extends('layouts.admin')

@section('title', 'Tambah Layanan / Artikel')
@section('page-title', 'Tambah Layanan atau Artikel Hukum')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.legal-services.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.legal-services._form')
        </form>
    </x-card>
@endsection
