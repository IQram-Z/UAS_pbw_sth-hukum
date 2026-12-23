@extends('layouts.admin')

@section('title', 'Ubah Layanan / Artikel')
@section('page-title', 'Ubah Layanan atau Artikel Hukum')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.legal-services.update', $legalService) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.legal-services._form')
        </form>
    </x-card>
@endsection
