@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 card shadow-lg p-4 bg-white rounded">

            <h2 class="mb-1 fw-bold">Add New Hotel</h2>
            <p class="text-muted mb-4">Fill in the details to register a new hotel.</p>

            <form action="{{ route('hotels.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Hotel Name</label>
                    <input type="text"
                           class="form-control"
                           id="name"
                           name="name"
                           value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email"
                           class="form-control"
                           id="email"
                           name="email"
                           value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label for="option" class="form-label fw-semibold">Hotel Type</label>
                    <select class="form-select" id="option" name="option">
                        <option value="" selected disabled>Choose an option</option>
                        <option value="luxury" {{ old('option') == 'luxury' ? 'selected' : '' }}>Luxury</option>
                        <option value="boutique" {{ old('option') == 'boutique' ? 'selected' : '' }}>Boutique</option>
                        <option value="budget" {{ old('option') == 'budget' ? 'selected' : '' }}>Budget / Economy</option>
                        <option value="resort" {{ old('option') == 'resort' ? 'selected' : '' }}>Resort</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="address" class="form-label fw-semibold">Full Address</label>
                    <textarea class="form-control"
                              id="address"
                              name="address"
                              rows="3">{{ old('address') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Save Hotel</button>
                    <a href="{{ route('hotels.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
