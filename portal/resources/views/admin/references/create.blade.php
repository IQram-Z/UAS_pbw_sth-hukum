@extends('layouts.admin')

@section('title', 'Tambah Referensi Hukum')
@section('page-title', 'Tambah Dasar Hukum / Peraturan Rujukan')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.references.store') }}">
            @csrf
            @include('admin.references._form')
        </form>
    </x-card>
@endsection
