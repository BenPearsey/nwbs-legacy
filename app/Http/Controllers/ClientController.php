<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User; // For agent information
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // Display a list of clients
public function manageClients()
{
    $clients = Client::with('agent')->get(); // Assuming 'agent' relationship exists
    return view('admin.manageClients', compact('clients'));
}

public function addClient(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:clients,email',
        'phone' => 'required|string|max:255',
        'address' => 'nullable|string|max:255',
    ]);

    $client = new Client();
    $client->name = $request->name;
    $client->email = $request->email;
    $client->phone = $request->phone;
    $client->address = $request->address;
    $client->save();

    return redirect()->route('admin.manageClients')->with('success', 'Client added successfully!');
}

public function editClient($id)
{
    $client = Client::findOrFail($id);
    return view('admin.editClient', compact('client'));
}

public function updateClient(Request $request, $id)
{
    $client = Client::findOrFail($id);

    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:clients,email,' . $client->id,
        'phone' => 'required|string|max:255',
        'address' => 'nullable|string|max:255',
    ]);

    $client->name = $request->name;
    $client->email = $request->email;
    $client->phone = $request->phone;
    $client->address = $request->address;
    $client->save();

    return redirect()->route('admin.manageClients')->with('success', 'Client updated successfully!');
}

public function deleteClient($id)
{
    $client = Client::findOrFail($id);
    $client->delete();

    return redirect()->route('admin.manageClients')->with('success', 'Client deleted successfully!');
}
}