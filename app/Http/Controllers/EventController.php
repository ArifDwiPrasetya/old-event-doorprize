<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Prize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with([
            'prizes',
            'registrations.participant',
            // 'registrations.prizeWinner.prize'
        ])->get();

        return response()->json([
            'data' => $events
        ]);
    }



    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'background'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'hadiah'                 => 'nullable|array',
            'hadiah.*.name'          => 'required|string|max:255',
            'hadiah.*.qty'           => 'required|numeric|min:1',
            'hadiah.*.image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Simpan event
        $event = Event::create([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'pending',
        ]);

        // Upload background
        if ($request->hasFile('background')) {
            $event->addMedia($request->file('background'))
                ->usingFileName('bg_' . uniqid() . '.' . $request->file('background')->getClientOriginalExtension())
                ->toMediaCollection('background');
        } else {
            // Gunakan default background jika tidak ada
            $event->addMedia(storage_path('app/public/defaults/defaultBG.png'))
                ->preservingOriginal()
                ->toMediaCollection('background');
        }

        // Upload dan simpan hadiah
        if ($request->has('hadiah') && is_array($request->hadiah)) {
            foreach ($request->hadiah as $index => $item) {
                $prize = $event->prizes()->create([
                    'prize_name' => $item['name'],
                    'quantity'   => $item['qty'],
                ]);

                if (isset($item['image']) && $item['image'] instanceof \Illuminate\Http\UploadedFile) {
                    $prize->addMedia($item['image'])
                        ->usingFileName('prize_' . uniqid() . '.' . $item['image']->getClientOriginalExtension())
                        ->toMediaCollection('prize');
                }
            }
        }



        return response()->json([
            'message' => 'Event dan hadiah berhasil disimpan',
            'data'    => $event
        ]);
    }

    public function show($id)
    {
        $event = Event::with([
            'registrations.participant',
            'registrations.prizeWinner.prize',
            'prizes',
            'media'
        ])->findOrFail($id);

        // Ambil hanya pemenang dengan prize_winner
        $winners = $event->registrations
            ->filter(fn($reg) => $reg->prizeWinner) // hanya yang menang
            ->map(function ($reg) {
                return [
                    'fullname'      => $reg->participant->fullname,
                    'nik'           => $reg->participant->nik,
                    'phone_number'  => $reg->participant->phone_number,
                    'address'       => $reg->participant->address,
                    'coupon_code'   => $reg->coupon_code,
                    'prize_name'    => $reg->prizeWinner->prize->prize_name ?? null,
                ];
            })->values();

        return response()->json([
            'event' => $event,
            'winners' => $winners, // list pemenang
        ]);
    }

    // PUT /event-detail/{id} - Update judul dan deskripsi event
    public function updateDetail(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'background' => 'nullable|file|image|mimes:jpg,jpeg,png|max:2048',
            'hadiah.*.new_image' => 'nullable|file|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        $event->update($validated);

        // Update background jika ada
        if ($request->hasFile('background')) {
            $event->clearMediaCollection('background');
            $event->addMedia($request->file('background'))
                ->usingFileName('bg_' . uniqid() . '.' . $request->file('background')->getClientOriginalExtension())
                ->toMediaCollection('background');
        }

        // Kelola hadiah
        $hadiah = $request->input('hadiah', []);

        foreach ($hadiah as $index => $item) {
            $status = $item['status'] ?? 'old';
            $name   = $item['name'] ?? '';
            $qty    = $item['qty'] ?? 0;

            // Gambar hadiah baru
            $newImageField = "hadiah.$index.new_image";
            $hasNewImage = $request->hasFile($newImageField);

            if ($status === 'new') {
                $prize = $event->prizes()->create([
                    'prize_name' => $name,
                    'quantity'   => $qty,
                ]);

                if ($hasNewImage) {
                    $prize->addMedia($request->file($newImageField))
                        ->usingFileName('prize_' . uniqid() . '.' . $request->file($newImageField)->getClientOriginalExtension())
                        ->toMediaCollection('prize');
                }
            } elseif ($status === 'old' && isset($item['id'])) {
                $prize = $event->prizes()->where('id', $item['id'])->first();

                if ($prize) {
                    $prize->update([
                        'prize_name' => $name,
                        'quantity'   => $qty,
                    ]);

                    if ($hasNewImage) {
                        $prize->clearMediaCollection('prize');
                        $prize->addMedia($request->file($newImageField))
                            ->usingFileName('prize_' . uniqid() . '.' . $request->file($newImageField)->getClientOriginalExtension())
                            ->toMediaCollection('prize');
                    }
                }
            } elseif ($status === 'deleted' && isset($item['id'])) {
                $prize = $event->prizes()->where('id', $item['id'])->first();
                if ($prize) {
                    $prize->clearMediaCollection('prize');
                    $prize->delete();
                }
            }
        }

        return response()->json([
            'message' => 'Event dan hadiah berhasil diperbarui',
            'data' => $event->load(['prizes', 'media']),
        ]);
    }


    // PUT /event-status/{id} - Update status event
    public function updateStatus(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string'
        ]);

        if ($validated['status'] === 'pending') {
            $newStatus = 'onGoing';

            $ongoingExists = Event::where('status', 'onGoing')->exists();

            if ($ongoingExists) {
                return response()->json([
                    'message' => 'Tidak bisa mengubah status menjadi onGoing karena ada event lain yang sedang berlangsung'
                ], 422);
            }
        } elseif ($validated['status'] === 'onGoing') {
            $newStatus = 'ended';
        } else {
            return response()->json([
                'message' => 'Status tidak valid untuk perubahan'
            ], 422);
        }

        $event->update([
            'status' => $newStatus
        ]);

        return response()->json([
            'message' => 'Status event berhasil diperbarui',
            'data' => $event
        ]);
    }


    // DELETE /event/{id} - Soft delete event
    public function delete($id)
    {
        $event = Event::findOrFail($id);
        $event->delete(); //Soft delete event, hadiahnya biarin dulu aja dah

        return response()->json([
            'message' => 'Event berhasil dihapus (soft delete)'
        ]);
    }


    public function getOnGoing()
    {
        $events = Event::with('prizes')
            ->where('status', 'onGoing')
            ->get();
        return response()->json($events);
    }
}
