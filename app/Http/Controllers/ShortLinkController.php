<?php

namespace App\Http\Controllers;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\Png;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use Illuminate\Http\Request;
use App\Models\ShortLink;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ShortLinkController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function store(Request $req)
    {
        $req->validate([
            'target_url' => 'required|url',
            'custom_code' => 'nullable|alpha_dash|unique:short_links,short_code',
            'expired_days' => 'nullable|integer|min:1',
        ]);

        // jika custom ada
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

        return view('result', compact('data'));
    }

    public function confirm($code)
    {
        $data = ShortLink::where('short_code', $code)->firstOrFail();

        // cek expired
        if ($data->expired_at && $data->expired_at < Carbon::now()) {
            abort(410, "Link expired");
        }

        return view('confirm', compact('data'));
    }

    public function redirect($code)
    {
        $data = ShortLink::where('short_code', $code)->firstOrFail();

        // cek expired
        if ($data->expired_at && $data->expired_at < Carbon::now()) {
            abort(410, "Link expired");
        }

        return redirect()->away($data->target_url);
    }

public function downloadQR($code)
{
    $data = ShortLink::where('short_code', $code)->firstOrFail();

    // Generator QR 100% tanpa Imagick
    $renderer = new Png();
    $renderer->setHeight(300);
    $renderer->setWidth(300);
    
    $writer = new Writer($renderer);

    $qrImage = $writer->writeString(url($data->short_code)); // ini hasil PNG mentah
    
    return response($qrImage)
        ->header('Content-Type', 'image/png')
        ->header('Content-Disposition', 'attachment; filename="'.$code.'.png"');
}
}
