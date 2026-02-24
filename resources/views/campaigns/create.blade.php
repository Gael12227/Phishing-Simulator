@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2>Create Campaign</h2>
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
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('campaigns.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label>Subject:</label>
            <input type="text" class="form-control" name="subject" required>
        </div>
        <div class="form-group mb-3">
            <label>Target Email</label>
            <input type="email" class="form-control" name="target_email" required>
        </div>  
        <div class="form-group mb-3">
            <label>Email Body:</label>
            <textarea class="form-control" name="email_body" rows="5" required></textarea>
        </div>
        <div class="form-group mb-3">
            <label>Phishing Link</label>
            <input type="url" class="form-control" name="phishing_link" required>
        </div>
        <button type="submit" class="btn btn-success">Create Campaign</button>
        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
