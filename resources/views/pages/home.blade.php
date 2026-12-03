@extends('layouts.app')
@section('title', 'Kindredpoint')
@section('meta_description', 'Austin is where Kindredpoint put Business Inventory. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Local business</p>
<h1>Business Inventory</h1>
<p>Austin is where Kindredpoint put Business Inventory. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Inventory. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Inventory</h3><p>SKU, Bin, Expiry, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Inventory</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredpoint</h3><p>Currency, Late fee, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Inventory</h3><p>Supplier, Item, Supplier SKU, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredpoint</h3><p>Entry, Happened, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-inventory.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-inventory.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
