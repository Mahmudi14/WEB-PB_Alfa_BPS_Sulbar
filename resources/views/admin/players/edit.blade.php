@extends('layouts.admin')
@section('title', 'Edit Pemain - Admin PB Alfa')
@section('page_title', 'Edit Pemain')
@section('content')
@include('admin.players._form', ['editing' => true])
@endsection