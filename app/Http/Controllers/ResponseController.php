<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\Responses;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function store(Request $request, Aspirasi $aspirasi){
        $request->validate(['feedback' => 'required']);
        if (Auth::user()->role == 'user' && $aspirasi->user_id !==Auth::id()){
            abort(403);
        }
        Responses::create([
            'aspirasi_id' => $aspirasi->id,
            'user_id' => Auth::id(),
            'feedback' => $request->feedback,
        ]);
        return redirect()->route('aspirasi.show', $aspirasi)->with('success', 'Balasan dikirim.');
    }

}
