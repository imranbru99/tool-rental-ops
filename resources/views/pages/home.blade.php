@extends('layouts.app')
@section('title', 'Elmhall')
@section('meta_description', 'Tool Rental is the operating desk Elmhall uses in Toronto for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Toronto · Local business</p>
<h1>Tool Rental</h1>
<p>Tool Rental is the operating desk Elmhall uses in Toronto for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmhall keeps</h2>
<p class="lede">These six books are the operating record for Tool Rental. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tool Rental</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tool Rental</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmhall</h3><p>Currency, Late fee, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Phone, Hours this week, Active, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tool Rental</h3><p>Ships from, Tax number, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmhall</h3><p>Witness, Minutes, Cost impact, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tool-rental-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tool-rental-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
