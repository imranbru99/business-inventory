@extends('layouts.app')
@section('title', 'Business Inventory')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Austin is where Kindredpoint put Business Inventory. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Inventory</h3><p>SKU, Bin, Expiry, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Inventory</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredpoint</h3><p>Currency, Late fee, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Inventory</h3><p>Supplier, Item, Supplier SKU, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredpoint</h3><p>Entry, Happened, Owner, Follow up</p></div></a></div>
</div></section>
@endsection
