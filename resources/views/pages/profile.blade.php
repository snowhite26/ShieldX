@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Mon Profil" />

    @if (session('success'))
    <div class="mb-5 rounded-lg border border-success-200 bg-success-50 p-4 dark:border-success-500/20 dark:bg-success-500/10">
        <p class="text-sm text-success-600 dark:text-success-400">{{ session('success') }}</p>
    </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
        <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">Profil</h3>
        <x-profile.profile-card :user="$user" />
        <x-profile.personal-info-card :user="$user" />
    </div>
@endsection
