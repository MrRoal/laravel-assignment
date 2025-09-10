@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Contact</h1>
    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        <div class="form-group"><label>First name</label><input name="name" class="form-control" value="{{ old('first_name') }}"></div>
        <div class="form-group"><label>Email</label><input name="email" class="form-control" value="{{ old('email') }}"></div>
        <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="{{ old('phone') }}"></div>
        <div class="form-group"><label>Company</label><input name="company" class="form-control" value="{{ old('company') }}"></div>
        <div class="form-group"><label>Address</label><textarea name="address" class="form-control">{{ old('address') }}</textarea></div>
        <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control">{{ old('notes') }}</textarea></div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
