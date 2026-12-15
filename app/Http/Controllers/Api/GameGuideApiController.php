<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameGuide;
use Illuminate\Http\Request;

class GameGuideApiController extends Controller
{
    public function index(Request $request)
    {
        $query = GameGuide::query();

        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }

        $guides = $query->get();

        return response()->json([
            'status' => 'success',
            'total'  => $guides->count(),
            'data'   => $guides
        ], 200);
    }

    public function show($id)
    {
        $guide = GameGuide::find($id);

        if (!$guide) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data panduan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $guide
        ], 200);
    }
}