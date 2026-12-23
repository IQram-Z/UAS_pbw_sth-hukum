@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('page-title', 'Ubah Data Pengguna Internal')

@section('content')
    <x-card accent padding="lg">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form')
        </form>
    </x-card>
@endsection
