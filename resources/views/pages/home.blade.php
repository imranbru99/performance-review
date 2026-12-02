@extends('layouts.app')

@section('title', 'Reviewnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Reviewnote</h1>
        <p>Reviewnote is a review period, the person, the rating word, and the one ask.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Reviews</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Performance Review record.</li><li><strong>Period</strong> — stored on each Performance Review record.</li><li><strong>Rating</strong> — stored on each Performance Review record.</li><li><strong>One ask</strong> — stored on each Performance Review record.</li></ul>
    </div>
</section>
@endsection
