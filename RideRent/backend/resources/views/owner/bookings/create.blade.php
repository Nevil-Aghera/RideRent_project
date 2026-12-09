@extends('owner.layouts.app')

@section('title', 'Booking')
@section('header_title', 'Booking')

@section('content')
    @include('partials.offline-booking-wizard', [
        'vehicles' => $vehicles,
        'cities' => $cities,
        'hubs' => $hubs,
        'storeUrl' => route('user.bookings.store'),
        'indexUrl' => route('user.bookings.index'),
    ])
@endsection
