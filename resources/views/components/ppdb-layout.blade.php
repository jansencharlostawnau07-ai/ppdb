@props(['title' => 'PPDB'])

@section('title', $title)

@extends('layouts.ppdb')

@section('content')
    {{ $slot }}
@endsection
