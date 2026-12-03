@extends('layouts.app')
@section('title', 'Elmforge')
@section('meta_description', 'Elmforge\'s Construction Accounting is the construction record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Construction</p>
<h1>Construction Accounting</h1>
<p>Elmforge\'s Construction Accounting is the construction record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmforge keeps</h2>
<p class="lede">These six books are the operating record for Construction Accounting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Accounting</h3><p>Job code, Site, Percent done, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Accounting</h3><p>Account, Contact, City, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmforge</h3><p>Payer, Due, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Role title, Phone, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Accounting</h3><p>Item, Last cost, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmforge</h3><p>Witness, Minutes, Happened, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-accounting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-accounting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
