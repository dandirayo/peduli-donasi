<?php

namespace App\Http\Controllers;

use App\Models\ApprovalYayasan;
use App\Models\KategoriDonasiYayasan;
use App\Models\Notification;
use App\Models\Yayasan;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ApprovalController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showYayasan(Request $request)
    {
        $id = $request->get('id');
        $approvalYayasan = ApprovalYayasan::find($id);

        if($approvalYayasan === null) abort(404);

        return view('adminYayasanDetail', [
            'approvalYayasan' => $approvalYayasan
        ]);
    }

    public function daftarYayasan(Request $request)
    {
        $user = $request->user();
        $yayasan = Yayasan::where('user_id', $user->id)->first();

        if($yayasan) return redirect()->route('profileYayasan');

        $pendingApprovalYayasan = ApprovalYayasan::where('user_id', $user->id)
            ->where('status', 'new')->first();

        $disapprovedApproval = ApprovalYayasan::where('user_id', $user->id)
            ->where('status', 'disapproved')->latest()->first();

        $kategoriDonasi = \App\Models\KategoriDonasi::all();

        return view('daftarYayasan', [
            'pendingApprovalYayasan' => $pendingApprovalYayasan,
            'disapprovedApproval' => $disapprovedApproval,
            'kategoriDonasi' => $kategoriDonasi,
        ]);
    }

    public function storeDaftarYayasan(Request $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL;

        $user = $request->user();

        if($user === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $yayasan = Yayasan::where('user_id', $user->id)->first();
            if($yayasan) $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL_EXIST;
            else {
                $approvalYayasan = ApprovalYayasan::where([

        $user = $request->user();

        if($user === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $yayasan = Yayasan::where('user_id', $user->id)->first();
            if($yayasan) $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL_EXIST;
            else {
                $approvalYayasan = ApprovalYayasan::where([
                    ['user_id', '=', $user->id],
                    ['status', '=', 'new']
                ])->first();

                if($approvalYayasan) $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL_EXIST_APPROVAL;
                else {
                    $validatedData = $request->validate([
                        'name' => ['required', 'string', 'max:255'],
                        'city' => ['required', 'string', 'max:255'],
                        'address' => ['required', 'string', 'max:255'],
                        'contact' => ['required', 'string', 'max:255'],
                        'bank_name' => ['required', 'string', 'max:255'],
                        'bank_number' => ['required', 'string', 'max:255'],
                        'bank_owner' => ['required', 'string', 'max:255'],
                        'description' => ['required', 'string', 'max:255'],
                        'donation_purposes' => ['required', 'string', 'max:255'],
                        'logo' => ['required', 'mimetypes:image/jpeg,image/png', 'max:4096'],
                        'categories' => ['required', 'array', 'min:1'],
                        'categories.*' => ['exists:kategori_donasi,id'],
                        'yayasan_documents' => ['required', 'mimetypes:application/pdf', 'file', 'max:8192']
                    ]);
                    $validatedData['user_id'] = $user->id;
                    $validatedData['status'] = 'new';
                    $validatedData['logo'] = $request->file('logo')->store('logo', 'public');
                    $validatedData['yayasan_documents'] = $request->file('yayasan_documents')->store('documents', 'private');
                    $categories = $validatedData['categories'];
                    unset($validatedData['categories']);

                    try {
                        DB::transaction(function () use ($validatedData, $categories, &$retSuccess, &$retMessage) {
                            $newApprovalYayasan = ApprovalYayasan::create($validatedData);
                            if($newApprovalYayasan) {
                                foreach($categories as $catId) {
                                    DB::table('approval_yayasan_categories')->insert([
                                        'approval_yayasan_id' => $newApprovalYayasan->id,
                                        'kategori_donasi_id' => $catId,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                }
                                $retSuccess = true;
                                $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_BERHASIL;
                            }
                        });
                    } catch (\Exception $e) {
                        Log::error('Gagal daftar yayasan', ['message' => $e->getMessage()]);
                        $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL_INSERT;
                    }
                }
            }
        }

        if($retSuccess) return redirect()->route('daftarYayasan')->withSuccess($retMessage);
        else return redirect()->route('daftarYayasan')->withError($retMessage);
    }

    public function approveYayasan(Request $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_GAGAL;

        try {
            DB::transaction(function () use ($request, &$retSuccess, &$retMessage) {
                $approvalYayasan = ApprovalYayasan::where('id', $request->id)->lockForUpdate()->first();
                
                if($approvalYayasan === null) {
                    $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_TIDAK_DITEMUKAN;
                } else if($approvalYayasan->status != 'new') {
                    $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_GAGAL_NOT_NEW;
                } else {
                    $yayasan_exist = Yayasan::where('user_id', $approvalYayasan->user_id)->first();
                    if ($yayasan_exist) {
                        $retMessage = PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL_EXIST;
                    } else {
                        $yayasan = Yayasan::create([
                        'user_id' => $approvalYayasan->user_id,
                        'name' => $approvalYayasan->name,
                        'city' => $approvalYayasan->city,
                        'address' => $approvalYayasan->address,
                        'contact' => $approvalYayasan->contact,
                        'bank_name' => $approvalYayasan->bank_name,
                        'bank_number' => $approvalYayasan->bank_number,
                        'bank_owner' => $approvalYayasan->bank_owner,
                        'description' => $approvalYayasan->description,
                        'donation_purposes' => $approvalYayasan->donation_purposes,
                        'logo' => $approvalYayasan->logo
                    ]);

                    if($yayasan) {
                        $categories = DB::table('approval_yayasan_categories')
                            ->where('approval_yayasan_id', $approvalYayasan->id)
                            ->pluck('kategori_donasi_id');
                            
                        foreach($categories as $catId) {
                            KategoriDonasiYayasan::create([
                                'yayasan_id' => $yayasan->id,
                                'kategori_donasi_id' => $catId
                            ]);
                        }

                        $approvalYayasan->status = 'approved';
                        $approvalYayasan->approved_at = now();
                        $approvalYayasan->save();

                        Notification::create([
                            'user_id' => $approvalYayasan->user_id,
                            'title' => 'Registrasi Yayasan Anda Telah Disetujui',
                            'detail' => 'Yayasan anda dengan nama ' . $yayasan->name . ' telah disetujui!'
                        ]);

                        $user = User::find($approvalYayasan->user_id);
                        if ($user) {
                            $user->role_id = 3; // Upgrade to yayasan role
                            $user->save();
                        }

                        $retSuccess = true;
                        $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_BERHASIL;
                    }
                    } // close yayasan_exist else
                }
            });
        } catch (\Exception $e) {
            Log::error('Gagal menyetujui yayasan.', [
                'approval_yayasan_id' => $request->id,
                'message' => $e->getMessage(),
            ]);

            $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_GAGAL_INSERT;
        }

        return response()->json([
            'success' => $retSuccess,
            'message' => $retMessage
        ]);
    }

    public function disapproveYayasan(Request $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_TOLAK_GAGAL;

        try {
            DB::transaction(function () use ($request, &$retSuccess, &$retMessage) {
                $approvalYayasan = ApprovalYayasan::where('id', $request->id)->lockForUpdate()->first();
                
                if($approvalYayasan === null) {
                    $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_TIDAK_DITEMUKAN;
                } else if($approvalYayasan->status !== 'new') {
                    $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_GAGAL_NOT_NEW;
                } else {
                    $comment = $request->input('comment') ?: 'Dokumen atau data yayasan belum memenuhi persyaratan.';
                    $approvalYayasan->status = 'disapproved';
                    $approvalYayasan->comment = $comment;
                    $approvalYayasan->rejected_at = now();
                    $approvalYayasan->save();

                    Notification::create([
                        'user_id' => $approvalYayasan->user_id,
                        'title' => 'Pengajuan Yayasan Ditolak',
                        'detail' => 'Pengajuan pendaftaran yayasan ' . $approvalYayasan->name . ' ditolak. Alasan: ' . $comment,
                    ]);

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::APPROVAL_YAYASAN_TOLAK_BERHASIL;
                }
            });
        } catch (\Exception $e) {
            Log::error('Gagal menolak yayasan.', [
                'approval_yayasan_id' => $request->id,
                'message' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => $retSuccess,
            'message' => $retMessage
        ]);
    }
}
