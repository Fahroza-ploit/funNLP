<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortLink;
use Carbon\Carbon;

class ApiShortLinkController extends Controller
{
    public function create(Request $req)
    {
        $req->validate([
            'target_url' => 'required|url',
            'custom_code' => 'nullable|alpha_dash|unique:short_links,short_code',
            'expired_days' => 'nullable|integer|min:1',
        ]);

        $code = $req->custom_code ?? substr(str_shuffle('abcdefghijklmnopqrstuvwxyz1234567890'), 0, 6);

        $expiredAt = null;
        if ($req->expired_days != null) {
            $expiredAt = Carbon::now()->addDays($req->expired_days);
        }

        $data = ShortLink::create([
            'target_url' => $req->target_url,
            'short_code' => $code,
            'expired_days' => $req->expired_days,
            'expired_at' => $expiredAt,
        ]);

        return response()->json([
            "status" => "success",
            "short_url" => url($data->short_code),
            "expired_at" => $data->expired_at,
        ]);
    }
}
