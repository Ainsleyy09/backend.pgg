<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{

    public function index()
    {
        $registration = Registration::with(['user', 'schedule'])->get();

        if ($registration->isEmpty()) {
            return response()->json([
                "success" => false,
                "message" => "Registration Not Found!"
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get All Registrations',
            'data' => $registration
        ], 200);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'schedule_id' => 'required|exists:schedules,id',
            'order_number' => 'required|unique:registrations,order_number',
            'name' => 'required|string|max:100',
            'region' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'instagram' => 'nullable|string|max:50',
            'status' => 'required|in:menunggu,dikonfirmasi,selesai,batal',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $uniqueCode = "PGG" . strtoupper(uniqid());

        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

    }


    public function show(string $id)
    {
        $registration = Registration::find($id);

        if (!$registration) {
            return response()->json([
                "success" => false,
                "message" => "Registration Not Found!"
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Detail Registration',
            'data' => $registration
        ], 200);
    }


    public function update(Request $request, Registration $registration)
    {
        //
    }

    public function destroy(Registration $registration)
    {
        //
    }
}
