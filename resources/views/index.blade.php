@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
            <div class="container py-5">
                <h1 class="mb-3">The week starts on the track</h1>
                <p>Sporty is a neighborhood athletic club for runners, lifters, and court players who want a serious session and a reason to come back tomorrow.</p>
                <p>See the week</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">On the floor</h2>
                <div class="row gy-4">
                    <div class="col-md-6">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
                        <h3 class="h4">Track intervals</h3>
                        <p>Repeat the bend until the pace feels quiet. Dawn lanes stay open for members before the city fills in.</p>
                    </div>
                    <div class="col-md-6">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/strength.jpg') }}" alt="">
                        <h3 class="h4">Strength room</h3>
                        <p>Bars, racks, and open hours with a coach on the floor. Bring a plan or follow the board by the door.</p>
                    </div>
                    <div class="col-md-6">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/second.jpg') }}" alt="">
                        <h3 class="h4">Court nights</h3>
                        <p>Basketball after the workday, lights on until late. Sign the sheet and take a side.</p>
                    </div>
                    <div class="col-md-6">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/third.jpg') }}" alt="">
                        <h3 class="h4">Open gym</h3>
                        <p>Drop in, warm up, and leave the session finished. Tennis courts sit beside the track when the nets are up.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/court.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">A place that stays open</h2>
                        <p>Morning laps, lunchtime lifting, and evening courts share one address. Members keep a regular hour. Guests can try a single session before they join.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Choose a rhythm</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <h3 class="h4">Day pass</h3>
                        <p>One session, any room that is open that day.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Monthly</h3>
                        <p>Unlimited track, strength, and courts for the month.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Squad</h3>
                        <p>A fixed block for a team that trains together.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Come by the gate</h2>
                <p>The track opens at dawn. The strength room follows. Courts take the evening.</p>
            </div>
        </section>
    </div>

@endsection
