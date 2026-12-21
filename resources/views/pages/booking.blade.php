@extends('layouts.app', ['hideMobileBar' => true])
@php($c = config('hotel.contact'))

@section('title', 'Book Your Stay | Hotel Magnolia Tbilisi, Old Town')
@section('description', 'Check live availability and book Hotel Magnolia Tbilisi direct: Old Tbilisi, 5 Kirile Ukleba St. Best price when you book with us.')
@section('crumb', 'Book your stay')

@push('head')
<style>
#be-booking-form {
  width: 100%;
  max-width: 1312px;
  margin: 0 auto;
}

#tl-booking-cart {
  z-index: 1 !important;
}
</style>
@endpush

@section('content')
<section class="container" style="padding-top:64px;padding-bottom:24px">
<div class="stack" style="gap:14px">
<p class="eyebrow">Book direct</p>
<h1 class="display h1-page">Book your <em>stay.</em></h1>
<p class="lead" style="max-width:560px;font-size:16px">Choose your dates and room below. Live availability, our best rate, confirmed instantly.</p>
</div>
</section>

<section class="container" aria-label="Booking" style="padding-bottom:96px;min-height:480px">
<!-- start Exely booking form -->
<div id="be-booking-form"></div>
<!-- end Exely booking form -->
<noscript><p class="lead">To book online, please turn on JavaScript, or call us on <a href="tel:{{ $c['phone_tel'] }}">{{ $c['phone_display'] }}</a>.</p></noscript>
<p class="small" style="margin-top:24px">Questions about your booking? <a href="https://wa.me/{{ $c['whatsapp'] }}">WhatsApp us</a> or call <a href="tel:{{ $c['phone_tel'] }}">{{ $c['phone_display'] }}</a>.</p>
</section>
@endsection
