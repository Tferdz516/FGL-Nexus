@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    <x-ui.page-heading
        title="Dashboard"
        subtitle="Overview of Marina Operations"
    />
@endsection

@section('content')
    {{--
        Placeholder metrics below. No marina-specific business data
        (occupancy, revenue, vessel counts, etc.) has been specified yet,
        so this section intentionally ships as a structural shell.
        Replace these values with real data once the corresponding
        Services/Actions and Eloquent models are defined.
    --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.stat-card label="Active Berths" value="—" icon="anchor" />
        <x-ui.stat-card label="Vessels in Marina" value="—" icon="anchor" />
        <x-ui.stat-card label="Active Contracts" value="—" icon="chart" />
        <x-ui.stat-card label="Registered Clients" value="—" icon="users" />
    </div>

    <div class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-sm font-semibold text-gray-900">Getting started</h2>
        <p class="mt-2 text-sm text-gray-500">
            This dashboard is the entry point for the FGL Nexus platform. Marina Operations
            modules (Berths, Vessels, Contracts, Billing, Clients) will be added here as
            they are implemented, following the same layout and component structure.
        </p>
    </div>
@endsection
