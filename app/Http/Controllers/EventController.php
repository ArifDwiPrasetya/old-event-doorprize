<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Prize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Storage;

class EventController extends Controller
{
    // GET /event - Menampilkan semua event
    public function index()
    {
        $events = Event::with([
            'prizes',
            'registrations.participant',
            'registrations.prizeWinners.prize'
        ])->get();

        return response()->json([
            'data' => $events
        ]);
    }



    public function store(Request $request)
    {
        // Validasi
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
            'registrations.prizeWinners.prize',
            'prizes',
            'media' // Spatie Media for event
        ])->findOrFail($id);

        return response()->json([
            'event' => $event,
        ]);
    }

    // PUT /event-detail/{id} - Update judul dan deskripsi event
    public function updateDetail(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $event->update($validated);

        return response()->json([
            'message' => 'Detail event berhasil diperbarui',
            'data' => $event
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
        } elseif ($validated['status'] === 'onGoing') {
            $newStatus = 'ended';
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
        $event->delete();

        return response()->json([
            'message' => 'Event berhasil dihapus (soft delete)'
        ]);
    }
}
