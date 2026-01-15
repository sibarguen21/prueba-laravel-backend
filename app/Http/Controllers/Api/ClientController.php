<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index()
    {
        return Client::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:clients,email',
            'document_number' => 'required|string'
        ]);

        return Client::create($validated);
    }

    public function show($id)
    {
        return Client::with('orders')->findOrFail($id);
    }


    public function getSummary() {
    // Consumiendo la Vista
    return DB::table('v_client_summaries')->get();
}

public function bulkUpdate(Request $request, $id) {
    // Consumiendo el Procedimiento Almacenado
    DB::select('CALL sp_update_order_status(?, ?)', [$id, $request->status]);
    return response()->json(['message' => 'Órdenes actualizadas']);
}
}
