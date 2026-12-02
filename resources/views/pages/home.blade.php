@extends('layouts.app')

@section('title', 'Planroom')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Planroom</h1>
        <p>Planroom writes the outcome, the first week, and the risk before work starts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Plans</a>
        </div>
        <ul><li><strong>Project</strong> — stored on each Project Planner record.</li><li><strong>Outcome</strong> — stored on each Project Planner record.</li><li><strong>First week</strong> — stored on each Project Planner record.</li><li><strong>Risk</strong> — stored on each Project Planner record.</li></ul>
    </div>
</section>
@endsection
