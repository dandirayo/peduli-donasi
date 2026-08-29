<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Donation;
use App\Models\ApprovalYayasan;

class FileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showPrivateFile($type, $filename)
    {
        $path = '';
        if ($type === 'documents') {
            $path = 'documents/' . $filename;
            
            // Basic authorization check
            $user = Auth::user();
            if ($user->role_id !== 1) { // Not admin
                $approval = ApprovalYayasan::where('yayasan_documents', $path)->first();
                if (!$approval || $approval->user_id !== $user->id) {
                    abort(403, 'Unauthorized access to this document.');
                }
            }
        } elseif ($type === 'donations') {
            $path = 'images/donations/' . $filename;
            
            $user = Auth::user();
            if ($user->role_id !== 1) { // Not admin
                $donation = Donation::where('image1', $path)
                                    ->orWhere('image2', $path)
                                    ->orWhere('image3', $path)
                                    ->first();
                if (!$donation) {
                    abort(404);
                }
                
                $isOwner = $donation->user_id === $user->id;
                $isReceiver = false;
                if ($user->role_id === 3) {
                    // Check if yayasan belongs to user
                    if ($donation->yayasan && $donation->yayasan->user_id === $user->id) {
                        $isReceiver = true;
                    }
                }
                
                if (!$isOwner && !$isReceiver) {
                    abort(403, 'Unauthorized access to this image.');
                }
            }
        } else {
            abort(404);
        }

        if (!Storage::disk('private')->exists($path)) {
            abort(404);
        }

        return response()->file(storage_path('app/private/' . $path));
    }
}
