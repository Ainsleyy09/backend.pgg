<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedback = Feedback::with('user')->get();

        if ($feedback->isEmpty()) {
            return response()->json([
                "success" => false,
                "message" => "Feedback Not Found!"
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get All Feedbacks',
            'data' => $feedback
        ], 200);
    }

    public function show(string $id)
    {
        $feedback = Feedback::find($id);

        if (!$feedback) {
            return response()->json([
                "success" => false,
                "message" => "Feedback Not Found!"
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Detail Feedback',
            'data' => $feedback
        ], 200);
    }

    public function destroy($id)
    {
        $feedback = Feedback::find($id);

        if (!$feedback) {
            return response()->json([
                "success" => false,
                "message" => "Feedback Not Found!"
            ]);
        }

        $feedback->delete();

        return response()->json([
            'success' => true,
            'message' => 'Feedback Deleted Successfully!',
            'data' => $feedback,
        ], 200);
    }
}
