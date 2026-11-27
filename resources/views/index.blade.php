@extends('layouts.master')

@section('js_after')
    
@endsection

@section('content')

<!-- Home Section -->
<section id="home" class="home-section clearfix">
    @include('bio')
</section>
<!-- /Home Section -->

<!-- Our Day Section -->
<section id="wedding-day" class="wedding-day section-boxed">
    @include('ourDay')
</section>
<!-- /Our Day Section -->

<!-- Our Story Section -->
<section id="story" class="our-story section-boxed section-bg-color">
    @include('story')
</section>
<!-- /Our Story Section -->

<!-- Wedding Events Section -->
<section id="events" class="our-story section-boxed">
    @include('event')
</section>
<!-- /Wedding Events Section -->

<!-- Gallery Section -->
<section id="gallery" class="gallery section-boxed section-bg-color">
    @include('gallery')    
</section>
<!-- /Gallery Section -->

<!-- Hotels Section -->
<section id="hotels" class="our-story section-boxed">
    @include('hotels')
</section>
<!-- /Hotels Events Section -->

<!-- RSVP Section -->
<section id="rsvp" class="rsvp section-boxed section-bg-color">
    @include('rsvp')
</section>
<!-- /RSVP Section -->

<!-- Footer (Thank You block) -->
<footer id="thanks" class="footer">
    <div id="footer-image-block" class="footer-image-block" style="background-image: url({{ asset("img/thank-you.jpg") }}); background-attachment: fixed; background-position: 50%;" data-stellar-background-ratio="0.3">
        <div class="footer-mask"></div>
    </div>

    <div class="footer-title">
        <h2>¡Gracias!</h2>
    </div>
</footer>
<!-- /Footer (Thank You block) -->

@endsection
