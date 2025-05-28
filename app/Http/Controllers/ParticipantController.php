<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Prize;
use App\Models\Registration;
use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ParticipantController extends Controller
{

    public function index()
    {
        $events = Event::with([
            'registrations' => function ($query) {
                $query->where('status', 'active')->whereDoesntHave('prizeWinner')
                    ->with('participant');
            }
        ])
            ->where('status', 'onGoing')
            ->get();

        if ($events->isEmpty()) {
            return response()->json(['event' => 'nothing']);
        }

        $prizes = Prize::whereHas('event', function ($query) {
            $query->where('status', 'onGoing');
        })
            ->with([
                'event',
                'winners.registration.participant'
            ])
            ->get();

        return response()->json(['event' => $events, 'prizes' => $prizes]);
    }



    // POST /registration/{id} - Daftar atau update participant dan register ke event
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'fullname' => 'required|string',
            'nik' => 'required|string',
            'address' => 'required|string',
            'phone_number' => 'required|string'
        ]);

        // Bungkus seluruh proses dalam transaksi database
        $result = DB::transaction(function () use ($validated, $id) {
            // Lock peserta berdasarkan NIK agar tidak terjadi race condition
            $participant = Participant::where('nik', $validated['nik'])->lockForUpdate()->first();

            if ($participant) {
                $participant->update([
                    'address' => $validated['address'],
                    'phone_number' => $validated['phone_number']
                ]);
            } else {
                $participant = Participant::create($validated);
            }

            // Cek jika sudah pernah registrasi di event ini, juga dengan lock
            $existing = Registration::where('participant_id', $participant->id)
                ->where('event_id', $id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return [
                    'status' => 'existing',
                    'participant' => $participant,
                    'registration' => $existing
                ];
            }

            // Generate kupon unik
            do {
                $coupon = strtoupper(Str::random(6));
            } while (Registration::where('coupon_code', $coupon)->exists());

            // Buat registrasi baru
            $newRegistration = Registration::create([
                'participant_id' => $participant->id,
                'event_id' => $id,
                'coupon_code' => $coupon,
                'status' => 'active'
            ]);

            return [
                'status' => 'created',
                'participant' => $participant,
                'registration' => $newRegistration
            ];
        });

        if ($result['status'] === 'existing') {
            return response()->json([
                'message' => 'Sudah terdaftar',
                'fullname' => $result['participant']->fullname,
                'nik' => $result['participant']->nik,
                'coupon_code' => $result['registration']->coupon_code
            ]);
        }

        return response()->json([
            'message' => 'Pendaftaran berhasil',
            'fullname' => $result['participant']->fullname,
            'nik' => $result['participant']->nik,
            'coupon_code' => $result['registration']->coupon_code
        ], 201);
    }

    //Untuk status registrasi peserta (DISKUALIFIKASI)
    public function update(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string'
        ]);

        if ($validated['status'] === 'active') {
            $registration->update(['status' => 'inactive']);
        } else {
            $registration->update(['status' => 'active']);
        }

        return response()->json([
            'message' => "Status berhasil diperbarui menjadi {$registration->status}",
            'data' => $registration
        ]);
    }
}
