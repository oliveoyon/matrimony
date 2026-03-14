<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeatureController extends Controller
{
    public function index(): View
    {
        $features = Feature::latest()->get();

        return view('admin.features.index', compact('features'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateFeature($request);
        $feature = Feature::create($data);

        return response()->json([
            'message' => 'Feature created successfully.',
            'feature' => $feature,
        ], 201);
    }

    public function update(Request $request, Feature $feature): JsonResponse
    {
        $data = $this->validateFeature($request, $feature->id);
        $feature->update($data);

        return response()->json([
            'message' => 'Feature updated successfully.',
            'feature' => $feature->fresh(),
        ]);
    }

    public function destroy(Feature $feature): JsonResponse
    {
        if ($feature->users()->exists()) {
            return response()->json([
                'message' => 'This feature is assigned to members and cannot be deleted.',
            ], 422);
        }

        $feature->delete();

        return response()->json([
            'message' => 'Feature deleted successfully.',
        ]);
    }

    private function validateFeature(Request $request, ?int $featureId = null): array
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('features', 'name')->ignore($featureId),
            ],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'interest_limit' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'message_limit' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'gallery_limit' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'contact_view' => ['nullable', 'boolean'],
            'priority_listing' => ['nullable', 'boolean'],
        ], [
            'name.unique' => 'Feature name already exists.',
            'price.max' => 'Price is too large.',
        ]);

        $data['contact_view'] = $request->boolean('contact_view');
        $data['priority_listing'] = $request->boolean('priority_listing');

        return $data;
    }
}
