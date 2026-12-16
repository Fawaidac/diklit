@extends('layouts.guest')

@section('title', 'Masuk — Diklit RSD dr. Soebandi Jember')

@section('content')
    <section class="animate-enter rounded-xl overflow-hidden bg-light-surface-container-lowest shadow-card-hover grid grid-cols-1 lg:grid-cols-12">
        @include('auth.partials.brand-panel')
        @include('auth.partials.login-form')
    </section>
@endsection
