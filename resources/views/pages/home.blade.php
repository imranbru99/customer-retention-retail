@extends('layouts.app')
@section('title', 'Pioneerworks')
@section('meta_description', 'Istanbul is where Pioneerworks put Customer Retention Retail. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Retail</p>
<h1>Customer Retention Retail</h1>
<p>Istanbul is where Pioneerworks put Customer Retention Retail. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerworks keeps</h2>
<p class="lede">These six books are the operating record for Customer Retention Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Retention Retail</h3><p>Counter, SKU, Aisle, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Retention Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerworks</h3><p>Money record, Issued, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Person, Shift, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Retention Retail</h3><p>Supplier, Supplier SKU, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerworks</h3><p>Entry, Owner, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-retention-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-retention-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
