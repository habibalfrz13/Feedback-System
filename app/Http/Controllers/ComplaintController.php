<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;


class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil cuma yang status Baru atau Diproses
        $complaints = Complaint::whereIn('status', ['Baru', 'Diproses'])
                                ->latest()
                                ->get();

        $selected = null;
        $chats = [];

        if ($request->selected) {
            $selected = Complaint::find($request->selected);
            $chats = $selected->chats()->orderBy('created_at', 'asc')->get();
        }

        return view('admin.complaint.complaintindex', compact('complaints', 'selected', 'chats'));
    }
    public function latestChats($complaintId)
    {
        $chats = Chat::where('complaint_id', $complaintId)
                    ->where('sender_type', 'patient') // ambil chat user/pasien    
                    ->get();

        // tandai chat sudah dibaca supaya nggak muncul double
        Chat::whereIn('id', $chats->pluck('id'))->update(['is_read' => true]);

        return response()->json($chats->map(function($chat){
            return [
                'id' => $chat->id,
                'message' => $chat->message,
                'sender_type' => $chat->sender_type,
                'created_at' => $chat->created_at->toDateTimeString(),
            ];
        }));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.complaint-form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'masalah'   => 'required|string|max:1000',
            'bagian'    => 'nullable|array',
            'kronologi' => 'nullable|string',
            'harapan'   => 'nullable|string',
            'kontak'    => 'nullable|string|max:50',
        ]);

        // Simpan menggunakan Eloquent
        $complaint = Complaint::create([
            'masalah'   => $validated['masalah'],
            'bagian'    => $validated['bagian'] ?? [],
            'kronologi' => $validated['kronologi'] ?? null,
            'harapan'   => $validated['harapan'] ?? null,
            'kontak'    => $validated['kontak'] ?? null,
        ]);

        return redirect()
            ->route('complaint.show', ['id' => Crypt::encrypt($complaint->id)])
            ->with('success', 'Keluhan Anda telah kami terima. Terima kasih telah membantu kami menjadi lebih baik 🙏');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $decryptedId = Crypt::decrypt($id);
        $complaint = Complaint::findOrFail($decryptedId);

        $chats = $complaint->chats()
            ->orderBy('created_at', 'asc')
            ->get();

        return view('user.complaint-show', compact('complaint', 'chats'));
    }


    public function search(Request $request)
    {
        $request->validate([
            'kode_laporan' => 'required|string|max:255',
        ]);

        $kode = strtoupper(trim($request->kode_laporan));

        // Ambil prefix jenis laporan
        if (str_contains($kode, 'AND-KLP-')) {
            // tracking complaint
            return redirect()->route('complaint.track', ['kode' => $kode]);
        }

        if (str_contains($kode, 'AND-SRN-')) {
            // tracking suggestion
            return redirect()->route('suggestion.track', ['kode' => $kode]);
        }

        // Kalau bukan dua-duanya
        return back()->withErrors([
            'kode_laporan' => 'Kode tidak valid. Pastikan format kode benar.'
        ]);
    }
    
    public function track($kode)
    {
        $complaint = Complaint::where('kode', $kode)->first();
        $chats = $complaint->chats()
            ->orderBy('created_at', 'asc')
            ->get();
        if (!$complaint) {
            return redirect('/')->with('error', 'Kode Laporan tidak ditemukan.');
        }

        return view('user.complaint-show', compact('complaint', 'chats'));
    }


    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $decryptedId = Crypt::decrypt($id);
        $complaint = Complaint::findOrFail($decryptedId);

        // Cek admin sudah balas
        $adminReplied = $complaint->chats()
                            ->where('sender_type', 'admin')
                            ->exists();

        if (!$adminReplied) {
            if($request->ajax()){
                return response()->json(['error' => 'Belum bisa membalas sebelum admin menanggapi.'], 400);
            }
            return back()->with('error', 'Belum bisa membalas sebelum admin menanggapi.');
        }

        $chat = $complaint->chats()->create([
            'sender_type' => 'patient',
            'message' => $request->message,
            'is_read' => false,
        ]);

        if($request->ajax()){
            return response()->json([
                'message' => $chat->message,
                'time' => $chat->created_at->format('H:i • d/m'),
            ]);
        }

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    public function proses($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->status = 'Diproses';
        $complaint->save();

        return back()->with('success', 'Laporan telah diproses.');
    }

    public function selesai($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->status = 'Selesai';
        $complaint->save();

        return back()->with('success', 'Laporan telah selesai.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(complaint $complaint)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, complaint $complaint)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(complaint $complaint)
    {
        //
    }
}
