@extends('layouts.app')
@section('title', 'Northroom')
@section('meta_description', 'Northroom\'s School Accounting is the education record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Education</p>
<h1>School Accounting</h1>
<p>Northroom\'s School Accounting is the education record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northroom keeps</h2>
<p class="lede">These six books are the operating record for School Accounting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>School Accounting</h3><p>Learner code, Course, Fee balance, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · School Accounting</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northroom</h3><p>Reference, Receipt sent, Currency, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Phone, Hired, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · School Accounting</h3><p>Currency, Pack quantity, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northroom</h3><p>Owner, Location, Witness, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@school-accounting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@school-accounting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
