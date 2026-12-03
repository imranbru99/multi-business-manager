@extends('layouts.app')
@section('title', 'Pioneerpoint')
@section('meta_description', 'Pioneerpoint in Auckland: For local business in Auckland, Pioneerpoint uses Multi Business Manager instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Local business</p>
<h1>Multi Business Manager</h1>
<p>Pioneerpoint in Auckland: For local business in Auckland, Pioneerpoint uses Multi Business Manager instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerpoint keeps</h2>
<p class="lede">These six books are the operating record for Multi Business Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Business Manager</h3><p>Job title, Booked for, Charge, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Business Manager</h3><p>Account, Phone, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerpoint</h3><p>Reference, Chase on, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Person, Role title, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Business Manager</h3><p>Supplier, Item, Supplier SKU, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerpoint</h3><p>Entry, Happened, Time, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-business-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-business-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
