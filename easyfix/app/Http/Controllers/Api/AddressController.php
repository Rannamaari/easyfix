<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();

        return response()->json([
            'data' => $addresses->map(fn (UserAddress $address) => self::present($address))->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'label' => ['required', 'in:home,work,other'],
            'custom_label' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
        ], [
            'address.required' => 'Please enter the address.',
        ]);

        $user = $request->user();
        $address = $user->addresses()->create([
            'label' => $data['label'],
            'custom_label' => $data['label'] === 'other' ? ($data['custom_label'] ?? null) : null,
            'address' => $data['address'],
            'is_default' => $user->addresses()->count() === 0,
        ]);

        return response()->json(['data' => self::present($address)], 201);
    }

    public static function present(UserAddress $address): array
    {
        return [
            'id' => $address->id,
            'label' => $address->displayLabel(),
            'address' => $address->address,
            'is_default' => (bool) $address->is_default,
        ];
    }
}
