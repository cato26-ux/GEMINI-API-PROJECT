<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeminiController extends Controller
{
    public function preguntar(Request $request)
    {

        $response = Http::post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key='.env('GEMINI_API_KEY'),
            [

                "contents"=>[
                    [
                        "parts"=>[
                            [
                                "text"=>$request->pregunta
                            ]
                        ]
                    ]
                ]

            ]
        );

        return response()->json([
            "respuesta"=>$response["candidates"][0]["content"]["parts"][0]["text"]
        ]);

    }
}