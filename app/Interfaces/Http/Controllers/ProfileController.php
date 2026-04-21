<?php

namespace App\Interfaces\Http\Controllers;

use App\Application\UseCases\CreateProfileUseCase;
use App\Application\DTOs\CreateProfileDTO;
use Illuminate\Http\Request;

class ProfileController
{
    public function store(Request $request, CreateProfileUseCase $useCase)
    {
        if (!$request->name) {
            return response()->json([
                "status"=>"error","message"=>"Missing name"
            ],400);
        }

        try {
            $result = $useCase->execute(new CreateProfileDTO($request->name));

            if ($result['exists']) {
                return response()->json([
                    "status"=>"success",
                    "message"=>"Profile already exists",
                    "data"=>$result['profile']
                ]);
            }

            return response()->json([
                "status"=>"success",
                "data"=>$result['profile']
            ],201);

        } catch (\Exception $e) {
            return response()->json([
                "status"=>"error",
                "message"=>$e->getMessage()." returned an invalid response"
            ],502);
        }
    }
}