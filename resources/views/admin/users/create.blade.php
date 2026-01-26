@extends('admin.layouts.app')

@section('title', 'Criar Novo Usuário')

@section('content')
    @include('admin.users.partials.breadcrumb')
    <div class="py-6">
        <h2 class="mb-4 text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Novo Usuário
        </h2>
    </div>

    {{-- @include('admin.includes.errors') --}}
    <x-alert />

    {{-- No longer needed as errors are shown per input field --}}
    <form action="{{ route('users.store') }}" method="POST">
        @include('admin.users.partials.form')
    </form>
 @endsection
