@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <div class="sidebar">
        @include('agent.sidebar')
    </div>

    <div class="main-content">
        <h1 class="text-3xl font-semibold mb-6">Edit Client</h1>

        <form action="{{ \App\Helpers\RouteHelper::embeddedRoute('agent.updateClient', $client->id) }}" method="POST" class="bg-gray-800 text-white p-6 rounded-lg shadow-lg">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-gray-300 mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ $client->name }}" class="w-full p-2 bg-gray-700 text-white rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-gray-300 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ $client->email }}" class="w-full p-2 bg-gray-700 text-white rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-gray-300 mb-2">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ $client->phone }}" class="w-full p-2 bg-gray-700 text-white rounded-lg" required>
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                Update Client
            </button>
        </form>
    </div>
</div>
@endsection
