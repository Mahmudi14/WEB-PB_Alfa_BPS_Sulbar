@extends('layouts.admin')
@section('title', 'Tambah Pemain - Admin PB Alfa')
@section('page_title', 'Tambah Pemain')
@section('content')
@include('admin.players._form', ['editing' => false, 'player' => null])
@endsection