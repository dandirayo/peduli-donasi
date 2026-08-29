<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteYayasanActivityRequest;
use App\Http\Requests\DeleteYayasanProgramRequest;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\StoreYayasanActivityRequest;
use App\Http\Requests\StoreYayasanProgramRequest;
use App\Http\Requests\UpdateDonationStatusRequest;
use App\Http\Requests\UpdateYayasanAboutRequest;
use App\Http\Requests\UpdateYayasanActivityRequest;
use App\Http\Requests\UpdateYayasanContactRequest;
use App\Http\Requests\UpdateYayasanInfoRequest;
use App\Http\Requests\UpdateYayasanProgramRequest;
use App\Models\ActivityYayasan;
use App\Models\Donation;
use App\Models\KategoriDonasi;
use App\Models\Notification;
use App\Models\ProgramYayasan;
use App\Models\Yayasan;
use App\Services\KurirSimulatorService;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class YayasanController extends Controller
{
    private $kurirSimulatorService;

    public function __construct(KurirSimulatorService $kurirSimulatorService)
    {
        $this->kurirSimulatorService = $kurirSimulatorService;
    }

    public function index(Request $request)
    {
        $yayasan = Yayasan::with([
            'kategoriDonasiYayasan' => function($q) {
                $q->orderBy('yayasan_id', 'ASC')
                    ->orderBy('kategori_donasi_id', 'ASC');
            },
            'kategoriDonasiYayasan.kategoriDonasi'
        ])->filter($request->only(['search', 'category']));

        return view('yayasanList', [
            'yayasan' => $yayasan->paginate(6)->withQueryString(),
            'kategoriList' => KategoriDonasi::orderBy('name')->get(),
            'selectedCategory' => $request->get('category'),
            'search' => $request->get('search'),
        ]);
    }

    public function show(Request $request)
    {
        $id = $request->get('id');
        $yayasan = Yayasan::with([
            'kategoriDonasiYayasan' => function($q) {
                $q->orderBy('yayasan_id', 'ASC')
                    ->orderBy('kategori_donasi_id', 'ASC');
            },
            'kategoriDonasiYayasan.kategoriDonasi',
            'programYayasan',
            'activityYayasan'
        ])->find($id);
        if($yayasan === null) abort(404);

        return view('yayasanDetail', [
            'yayasan' => $yayasan
        ]);
    }

    public function donateYayasan(StoreDonationRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::DONASI_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $validatedData['user_id'] = $request->user()->id;
            $validatedData['nama_kurir'] = null;
            $validatedData['resi_kurir'] = null;
            $validatedData['status'] = PeduliDonasiConstants::DONASI_STATUS_KURIR_PENDING;

            $yayasan = Yayasan::find($validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                $validatedData['image1'] = $request->file('image1')->store('images/donations', 'private');
                if ($request->file('image2') == null) $validatedData['image2'] = null;
                else $validatedData['image2'] = $request->file('image2')->store('images/donations', 'private');
                if ($request->file('image3') == null) $validatedData['image3'] = null;
                else $validatedData['image3'] = $request->file('image3')->store('images/donations', 'private');

                try {
                    DB::transaction(function () use ($validatedData, $yayasan, &$retSuccess, &$retMessage) {
                        $newDonation = Donation::create($validatedData);
                        if(!$newDonation) return;
                        
                        // Log initial history
                        DB::table('donation_status_history')->insert([
                            'donation_id' => $newDonation->id,
                            'status' => $newDonation->status,
                            'changed_by' => $validatedData['user_id'],
                            'notes' => 'Donation created',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        // Dispatch queue job instead of direct API call
                        \App\Jobs\CreateShipmentJob::dispatch($newDonation->id, $yayasan->id);

                        $retMessage = PeduliDonasiConstants::DONASI_BERHASIL_KURIR_PENDING;
                        $retSuccess = true;
                    });
                } catch (\Throwable $e) {
                    Log::error('Gagal menyimpan donasi.', [
                        'message' => $e->getMessage(),
                    ]);

                    $retMessage = PeduliDonasiConstants::DONASI_GAGAL_INSERT_DATA_DONASI;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function donateYayasanUpdateStatus(UpdateDonationStatusRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::DONASI_TIDAK_DITEMUKAN;

        if($request->user() === null) {
            return [
                'success' => false,
                'message' => PeduliDonasiConstants::LOGIN_DAHULU
            ];
        }

        $validatedData = $request->validated();

        $donation = Donation::with(['user'])->find($validatedData['donation_id']);
        if($donation) {
            if(!Gate::forUser($request->user())->allows('update', $donation)) $retMessage = PeduliDonasiConstants::DONASI_BUKAN_MILIKMU;
            else if($this->isWaitingForResi($donation->status)) return $this->donateYayasanResiSubmission($request, $donation);
            else if($donation->status === PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_PICKUP) {
                $donation->status = PeduliDonasiConstants::DONASI_STATUS_SEDANG_DALAM_PENGIRIMAN;
                $donation->save();
                $retSuccess = true;
                $retMessage = PeduliDonasiConstants::DONASI_STATUS_UPDATE_BERHASIL;
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    private function donateYayasanResiSubmission(UpdateDonationStatusRequest $request, Donation $donation)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::DONASI_INPUT_RESI_GAGAL;

        $validatedData = $request->validated();

        if(!Gate::forUser($request->user())->allows('update', $donation)) {
            return [
                'success' => false,
                'message' => PeduliDonasiConstants::DONASI_BUKAN_MILIKMU
            ];
        }

        try {
            $donation->nama_kurir = $validatedData['nama_kurir'];
            $donation->resi_kurir = $validatedData['resi_kurir'];
            
            $statusService = new \App\Services\DonationStatusService();
            $statusService->transition(
                $donation,
                \App\Services\DonationStatusService::STATE_WAITING_PICKUP,
                $request->user()->id,
                'Donatur inputted resi manually'
            );

            $retSuccess = true;
            $retMessage = PeduliDonasiConstants::DONASI_INPUT_RESI_BERHASIL;
        } catch (\Exception $e) {
            Log::warning('Gagal menyimpan resi donasi.', [
                'donation_id' => $validatedData['donation_id'],
                'message' => $e->getMessage(),
            ]);
        }


        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function showProfileYayasan(Request $request)
    {
        $user = $request->user();
        $yayasan = Yayasan::with([
            'programYayasan',
            'activityYayasan'
        ])->where('user_id', $user->id)->first();

        if($yayasan === null) return redirect()->route('daftarYayasan')->withErrors('Anda belum memiliki yayasan, silahkan daftarkan terlebih dahulu!');

        $donationCount = Donation::where('yayasan_id', $yayasan->id)->count();
        $pendingDonationCount = Donation::where('yayasan_id', $yayasan->id)
            ->whereIn('status', [
                PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI,
                PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI_LEGACY,
                PeduliDonasiConstants::DONASI_STATUS_KURIR_PENDING,
                PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_PICKUP,
            ])
            ->count();

        return view('yayasanProfile', [
            'yayasan' => $yayasan,
            'donationCount' => $donationCount,
            'pendingDonationCount' => $pendingDonationCount,
        ]);
    }

    public function updateProfileYayasan(UpdateYayasanInfoRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                try {
                    if($request->logo === null) $validatedData['logo'] = $yayasan->logo;
                    else $validatedData['logo'] = $request->file('logo')->store('logo', 'public');

                    $yayasan->logo = $validatedData['logo'];
                    $yayasan->name = $validatedData['name'];
                    $yayasan->save();

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_BERHASIL;
                } catch (\Exception $e) {
                    Log::warning('Gagal memperbarui info yayasan.', [
                        'yayasan_id' => $validatedData['yayasan_id'],
                        'message' => $e->getMessage(),
                    ]);

                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_GAGAL_INSERT;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function updateProfileYayasanAbout(UpdateYayasanAboutRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                try {
                    $yayasan->description = $validatedData['description'];
                    $yayasan->save();

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_BERHASIL;
                } catch (\Exception $e) {
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_GAGAL_INSERT;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function updateProfileYayasanContact(UpdateYayasanContactRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                try {
                    $yayasan->address = $validatedData['address'];
                    $yayasan->contact = $validatedData['contact'];
                    $yayasan->bank_name = $validatedData['bank_name'];
                    $yayasan->bank_number = $validatedData['bank_number'];
                    $yayasan->bank_owner = $validatedData['bank_owner'];
                    $yayasan->save();

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_BERHASIL;
                } catch (\Exception $e) {
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_UPDATE_GAGAL_INSERT;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function storeProgramYayasan(StoreYayasanProgramRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_STORE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                try {
                    $validatedData['image'] = $request->file('image')->store('images/program', 'public');
                    $validatedData['yayasan_id'] = $yayasan->id;

                    ProgramYayasan::create($validatedData);

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_STORE_BERHASIL;
                } catch (\Exception $e) {
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_STORE_GAGAL_INSERT;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function updateProgramYayasan(UpdateYayasanProgramRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_UPDATE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                $programYayasan = $this->getOwnedProgram($yayasan, $validatedData['id']);

                if($programYayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
                else {
                    try {
                        if($request->image === null) $validatedData['image'] = $programYayasan->image;
                        else $validatedData['image'] = $request->file('image')->store('images/program', 'public');

                        $programYayasan->image = $validatedData['image'];
                        $programYayasan->title = $validatedData['title'];
                        $programYayasan->description = $validatedData['description'];

                        $programYayasan->save();

                        $retSuccess = true;
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_UPDATE_BERHASIL;
                    } catch (\Exception $e) {
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_UPDATE_GAGAL_INSERT;
                    }
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function deleteProgramYayasan(DeleteYayasanProgramRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_DELETE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                $programYayasan = $this->getOwnedProgram($yayasan, $validatedData['id']);

                if($programYayasan === null) $retMessage = PeduliDonasiConstants::PROGRAM_YAYASAN_TIDAK_DITEMUKAN;
                else {
                    try {
                        $programYayasan->delete();

                        $retSuccess = true;
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_DELETE_BERHASIL;
                    } catch (\Exception $e) {
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_PROGRAM_DELETE_GAGAL_DELETE;
                    }
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function storeActivityYayasan(StoreYayasanActivityRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_STORE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                try {
                    $validatedData['image'] = $request->file('image')->store('images/activity', 'public');
                    $validatedData['yayasan_id'] = $yayasan->id;

                    ActivityYayasan::create($validatedData);

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_STORE_BERHASIL;
                } catch (\Exception $e) {
                    $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_STORE_GAGAL_INSERT;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function updateActivityYayasan(UpdateYayasanActivityRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_UPDATE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                $activityYayasan = $this->getOwnedActivity($yayasan, $validatedData['id']);

                if($activityYayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
                else {
                    try {
                        if($request->image === null) $validatedData['image'] = $activityYayasan->image;
                        else $validatedData['image'] = $request->file('image')->store('images/activity', 'public');

                        $activityYayasan->image = $validatedData['image'];
                        $activityYayasan->title = $validatedData['title'];
                        $activityYayasan->description = $validatedData['description'];

                        $activityYayasan->save();

                        $retSuccess = true;
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_UPDATE_BERHASIL;
                    } catch (\Exception $e) {
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_UPDATE_GAGAL_INSERT;
                    }
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function deleteActivityYayasan(DeleteYayasanActivityRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_DELETE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();

            $yayasan = $this->getOwnedYayasan($request, $validatedData['yayasan_id']);
            if($yayasan === null) $retMessage = PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN;
            else {
                $activityYayasan = $this->getOwnedActivity($yayasan, $validatedData['id']);

                if($activityYayasan === null) $retMessage = PeduliDonasiConstants::ACTIVITY_YAYASAN_TIDAK_DITEMUKAN;
                else {
                    try {
                        $activityYayasan->delete();

                        $retSuccess = true;
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_DELETE_BERHASIL;
                    } catch (\Exception $e) {
                        $retMessage = PeduliDonasiConstants::PROFILE_YAYASAN_ACTIVITY_DELETE_GAGAL_DELETE;
                    }
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function indexDonatur(Request $request)
    {
        if($request->ajax() || $request->wantsJson()) {
            $yayasan = Yayasan::where('user_id', $request->user()->id)->first();

            if($yayasan === null) {
                return response()->json([
                    'data' => []
                ]);
            }

            if($request->filled('yayasanId') && (int) $request->get('yayasanId') !== (int) $yayasan->id) {
                return response()->json([
                    'data' => []
                ], 403);
            }

            $donationList = Donation::with(['user'])->where('yayasan_id', $yayasan->id)->latest()->get();
            $data = [];
            foreach($donationList as $donation) {

                array_push($data, array(
                    'id' => $donation->id,
                    'gambar' => $donation->image1,
                    'image1' => $donation->image1,
                    'image2' => $donation->image2,
                    'image3' => $donation->image3,
                    'deskripsi_barang' => $donation->deskripsi_barang,
                    'kondisi' => $donation->kondisi_barang,
                    'jumlah' => $donation->jumlah_barang,
                    'nama_pengirim' => $donation->nama_pengirim,
                    'alamat_pengirim' => $donation->alamat_pengirim,
                    'no_tlp_pengirim' => $donation->no_tlp_pengirim,
                    'tujuan_donasi' => $donation->tujuan_donasi,
                    'kurir' => $donation->nama_kurir,
                    'resi' => $donation->resi_kurir,
                    'status' => $donation->status,
                    'created_at' => optional($donation->created_at)->format('d M Y H:i'),
                ));
            }

            return response()->json([
                'data' => $data
            ]);
        }

        return abort(404);
    }

    public function confirmDonationReceived(Request $request)
    {
        $yayasan = Yayasan::where('user_id', $request->user()->id)->first();
        if ($yayasan === null) {
            return response()->json([
                'success' => false,
                'message' => PeduliDonasiConstants::YAYASAN_TIDAK_DITEMUKAN,
            ], 404);
        }

        $donation = Donation::where('yayasan_id', $yayasan->id)->find($request->input('donation_id'));
        if ($donation === null) {
            return response()->json([
                'success' => false,
                'message' => PeduliDonasiConstants::DONASI_TIDAK_DITEMUKAN,
            ], 404);
        }

        try {
            $statusService = new \App\Services\DonationStatusService();
            $statusService->transition(
                $donation,
                \App\Services\DonationStatusService::STATE_COMPLETED,
                $request->user()->id,
                'Yayasan confirmed reception'
            );
            
            Notification::create([
                'user_id' => $donation->user_id,
                'title' => 'Donasi Barang Telah Diterima',
                'detail' => 'Donasi barang Anda untuk ' . $yayasan->name . ' telah dikonfirmasi dan diterima dengan baik. Terima kasih atas kepedulian Anda!',
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Donasi berhasil dikonfirmasi selesai.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    private function getOwnedYayasan(Request $request, $yayasanId)
    {
        $yayasan = Yayasan::find($yayasanId);

        if($yayasan === null || !Gate::forUser($request->user())->allows('update', $yayasan)) {
            return null;
        }

        return $yayasan;
    }

    private function getOwnedProgram(Yayasan $yayasan, $programId)
    {
        $program = ProgramYayasan::with('yayasan')->where('yayasan_id', $yayasan->id)->find($programId);

        if($program === null || !Gate::allows('manage', $program)) {
            return null;
        }

        return $program;
    }

    private function getOwnedActivity(Yayasan $yayasan, $activityId)
    {
        $activity = ActivityYayasan::with('yayasan')->where('yayasan_id', $yayasan->id)->find($activityId);

        if($activity === null || !Gate::allows('manage', $activity)) {
            return null;
        }

        return $activity;
    }

    private function isWaitingForResi($status)
    {
        return in_array($status, [
            PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI,
            PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI_LEGACY,
            PeduliDonasiConstants::DONASI_STATUS_KURIR_PENDING,
        ], true);
    }
}
