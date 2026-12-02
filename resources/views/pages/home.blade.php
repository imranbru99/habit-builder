@extends('layouts.app')

@section('title', 'Cuehabit')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Cuehabit</h1>
        <p>Cuehabit designs a habit before you track it: the cue, the tiny action, and the reward.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Build</a>
        </div>
        <ul><li><strong>Habit</strong> — stored on each Habit Builder record.</li><li><strong>Cue</strong> — stored on each Habit Builder record.</li><li><strong>Tiny action</strong> — stored on each Habit Builder record.</li><li><strong>Reward</strong> — stored on each Habit Builder record.</li></ul>
    </div>
</section>
@endsection
