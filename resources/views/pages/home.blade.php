@extends('layouts.app')
@section('title', 'Clearhall')
@section('meta_description', 'In Auckland, Clearhall runs Moving Company as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Local business</p>
<h1>Moving Company</h1>
<p>In Auckland, Clearhall runs Moving Company as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Clearhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Clearhall keeps</h2>
<p class="lede">These six books are the operating record for Moving Company. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Moving Company</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Moving Company</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Clearhall</h3><p>Reference, Approved, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Phone, Hired, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Moving Company</h3><p>Supplier contact, Minimum order, Quality ok, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Clearhall</h3><p>Location, What happened, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Clearhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@moving-company-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@moving-company-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
