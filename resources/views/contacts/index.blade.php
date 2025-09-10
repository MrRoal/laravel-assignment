@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Contacts</h1>

    <a href="{{ route('contacts.create') }}">Add Contact</a>

    <h3>Bulk Import from XML</h3>
    <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="xml_file" required>
        <button type="submit">Import</button>
    </form>

    @if(session('success'))
        <div style="color: green; margin-top: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="6" cellspacing="0" style="margin-top: 20px; width: 100%;">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($contacts as $contact)
            <tr>
                <td>{{ $contact->name }} {{ $contact->last_name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->phone }}</td>
                <td>
                    <a href="{{ route('contacts.show', $contact) }}">View</a> |
                    <a href="{{ route('contacts.edit', $contact) }}">Edit</a> |
                    <form action="{{ route('contacts.destroy', $contact) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this contact?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No contacts found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>
@endsection
