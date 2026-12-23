@extends('layouts.admin')

@section('title', 'Tambah Kategori Hukum')
@section('page-title', 'Tambah Kategori Bidang Hukum')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form')
        </form>
    </x-card>
@endsection
