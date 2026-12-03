@extends('layouts.app')
@section('title', 'Tool Rental')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Tool Rental is the operating desk Elmhall uses in Toronto for local business work: customers, stock, money, and the people on the desk.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tool Rental</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tool Rental</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmhall</h3><p>Currency, Late fee, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Phone, Hours this week, Active, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tool Rental</h3><p>Ships from, Tax number, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmhall</h3><p>Witness, Minutes, Cost impact, Follow up</p></div></a></div>
</div></section>
@endsection
