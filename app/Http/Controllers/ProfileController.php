<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Application\UseCases\CreateProfileUseCase;
use App\Application\UseCases\GetProfileUseCase;
use App\Application\UseCases\GetAllProfilesUseCase;
use App\Application\UseCases\DeleteProfileUseCase;
use App\Application\DTOs\CreateProfileDTO;

class ProfileController extends Controller
{
    public function store(Request $request, CreateProfileUseCase $useCase)
    {
        if (!$request->name) {
            return response()->json([
                "status" => "error",
                "message" => "Missing name"
            ], 400);
        }

        $result = $useCase->execute(new CreateProfileDTO($request->name));

        if ($result['exists']) {
            return response()->json([
                "status" => "success",
                "message" => "Profile already exists",
                "data" => $result['profile']
            ]);
        }

        return response()->json([
            "status" => "success",
            "data" => $result['profile']
        ], 201);
    }

    public function show($id, GetProfileUseCase $useCase)
    {
        $profile = $useCase->execute($id);

        if (!$profile) {
            return response()->json([
                "status" => "error",
                "message" => "Profile not found"
            ], 404);
        }

        return response()->json([
            "status" => "success",
            "data" => $profile
        ]);
    }

    public function index(Request $request, GetAllProfilesUseCase $useCase)
    {
        $profiles = $useCase->execute($request->all());

        return response()->json([
            "status" => "success",
            "count" => count($profiles),
            "data" => $profiles
        ]);
    }

    public function destroy($id, DeleteProfileUseCase $useCase)
    {
        $useCase->execute($id);

        return response()->noContent(); // 204
    }
}
