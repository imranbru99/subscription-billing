@extends('layouts.app')

@section('title', 'Subbill')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Subbill</h1>
        <p>Subbill is a subscriber, the plan, the next bill date, and the amount.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Subscriptions</a>
        </div>
        <ul><li><strong>Subscriber</strong> — stored on each Subscription Billing record.</li><li><strong>Plan</strong> — stored on each Subscription Billing record.</li><li><strong>Next bill</strong> — stored on each Subscription Billing record.</li><li><strong>Amount</strong> — stored on each Subscription Billing record.</li></ul>
    </div>
</section>
@endsection
