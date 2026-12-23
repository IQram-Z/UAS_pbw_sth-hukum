@extends('layouts.admin')

@section('title', 'Ubah Referensi Hukum')
@section('page-title', 'Ubah Dasar Hukum / Peraturan Rujukan')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.references.update', $legalReference) }}">
            @csrf
            @method('PUT')
            @include('admin.references._form')
        </form>
    </x-card>
@endsection
