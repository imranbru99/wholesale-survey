@extends('layouts.app')
@section('title', 'Copperdock')
@section('meta_description', 'Copperdock\'s Wholesale Survey is the wholesale record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Wholesale</p>
<h1>Wholesale Survey</h1>
<p>Copperdock\'s Wholesale Survey is the wholesale record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Survey</h3><p>Order number, Account, Channel, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Survey</h3><p>Account, Contact, Channel, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperdock</h3><p>Currency, Money note, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Badge, Emergency contact, Shift, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Survey</h3><p>Supplier SKU, Preferred, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperdock</h3><p>Owner, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
