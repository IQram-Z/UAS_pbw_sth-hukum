@extends('layouts.admin')

@section('title', 'Ubah Kategori Hukum')
@section('page-title', 'Ubah Kategori Bidang Hukum')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.categories.update', $legalCategory) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </x-card>
@endsection
