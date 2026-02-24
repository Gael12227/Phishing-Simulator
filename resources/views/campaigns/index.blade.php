@extends('layouts.app') 
@section('content')
<div class="container">
    <h2>Phishing Campaigns</h2>
    @if(session('success'))
        <div class="alert alert-success" style="color: green; padding: 10px; border: 1px solid green;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="color: red; padding: 10px; border: 1px solid red;">
            {{ session('error') }}
        </div>
    @endif
    <a href="{{ route('campaigns.create') }}" class="btn btn-primary mb-3">Create Campaign</a>
    <ul>
        @foreach($campaigns as $campaign)
            <li>
                <strong>To:</strong> {{ $campaign->target_email }} | 
                <strong>Subject:</strong> {{ $campaign->subject }} | 
                <a href="{{ $campaign->phishing_link }}">Link</a>
            </li>
        @endforeach
    </ul>
</div>
@endsection
