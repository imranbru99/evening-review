@extends('layouts.app')

@section('title', 'Dusknote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Dusknote</h1>
        <p>Dusknote closes the day with what finished, what slipped, and one line for tomorrow.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Evening</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Evening Review record.</li><li><strong>Finished</strong> — stored on each Evening Review record.</li><li><strong>Slipped</strong> — stored on each Evening Review record.</li><li><strong>Tomorrow</strong> — stored on each Evening Review record.</li><li><strong>Closed</strong> — stored on each Evening Review record.</li></ul>
    </div>
</section>
@endsection
