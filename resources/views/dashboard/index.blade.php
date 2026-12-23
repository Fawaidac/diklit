@extends('layouts.app')

@section('title', 'Dashboard — Diklit RSD dr. Soebandi Jember')

@section('page-header')
    <div class="animate-enter stagger-1 flex flex-col gap-gutter-xs">
        <h1 data-design-text-token="display-lg"
            class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
            Dashboard
        </h1>
    </div>
@endsection

@section('content')
    <!-- Main Dashboard Grid -->
    <main class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
        @include('dashboard.partials.revenue-overview')
        @include('dashboard.partials.revenue-breakdown')
    </main>

    @include('dashboard.partials.program-stats')

    @include('dashboard.partials.pendidikan-charts')
@endsection
