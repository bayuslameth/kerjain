<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(
            Service::with('freelancer:id,name,avatar')->where('is_active', 1)->latest()->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'category'    => 'required|string|max:100',
            'price'       => 'required|numeric|min:0',
        ]);

        $service = Service::create([
            ...$request->only('title', 'description', 'category', 'price'),
            'freelancer_id' => auth()->id(),
        ]);

        return response()->json($service, 201);
    }

    public function show(Service $service)
    {
        return response()->json($service->load('freelancer:id,name,avatar,bio'));
    }

    public function update(Request $request, Service $service)
    {
        if ($service->freelancer_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $service->update($request->only('title', 'description', 'category', 'price', 'is_active'));
        return response()->json($service);
    }

    public function destroy(Service $service)
    {
        if ($service->freelancer_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $service->delete();
        return response()->json(['message' => 'Deleted']);
    }
}