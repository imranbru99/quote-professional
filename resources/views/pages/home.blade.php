@extends('layouts.app')
@section('title', 'Fablegate')
@section('meta_description', 'Fablegate in Addis Ababa: For professional services in Addis Ababa, Fablegate uses Quote Professional instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Professional services</p>
<h1>Quote Professional</h1>
<p>Fablegate in Addis Ababa: For professional services in Addis Ababa, Fablegate uses Quote Professional instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fablegate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fablegate keeps</h2>
<p class="lede">These six books are the operating record for Quote Professional. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quote Professional</h3><p>Quote number, Prospect, Margin percent, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quote Professional</h3><p>Account, Contact, Reference, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fablegate</h3><p>Money record, Money state, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Role title, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quote Professional</h3><p>Item, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fablegate</h3><p>Location, File reference, Cost impact, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fablegate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quote-professional.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quote-professional.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
