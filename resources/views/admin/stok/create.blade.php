@extends('layouts.dashboard')

@section('title', 'Catat Stok Masuk')
@section('page_title', 'Form Penerimaan Barang')

@section('content')
<form action="{{ route('admin.stok.store') }}" method="POST">
    @csrf
    @include('admin.stok._form_fields', ['inModal' => false])
</form>
@endsection
