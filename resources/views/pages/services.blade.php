@extends('layouts.app')
@section('title', 'Wholesale Survey')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Copperdock\'s Wholesale Survey is the wholesale record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Survey</h3><p>Order number, Account, Channel, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Survey</h3><p>Account, Contact, Channel, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperdock</h3><p>Currency, Money note, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Badge, Emergency contact, Shift, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Survey</h3><p>Supplier SKU, Preferred, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperdock</h3><p>Owner, Location, Follow up, What happened</p></div></a></div>
</div></section>
@endsection
