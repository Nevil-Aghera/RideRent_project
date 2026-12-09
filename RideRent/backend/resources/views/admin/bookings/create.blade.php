@extends('admin.layouts.app')

@section('title', 'New Booking')
@section('header_title', 'Create Booking')

@section('content')
    @include('partials.offline-booking-wizard', [
        'vehicles' => $vehicles,
        'cities' => $cities,
        'hubs' => $hubs,
        'storeUrl' => request()->routeIs('super-admin.*') ? route('super-admin.bookings.store') : route('admin.bookings.store'),
        'indexUrl' => request()->routeIs('super-admin.*') ? route('super-admin.bookings.index') : route('admin.bookings.index'),
    ])
@endsection
