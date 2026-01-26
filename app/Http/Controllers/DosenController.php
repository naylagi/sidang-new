<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidangRegistration;
use App\Models\DocumentVerification;
use App\Models\Notification;
use App\Models\JadwalSidang;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    public function dashboard()
    {
        $dosenName = Auth::user()->name;
        
        $bimbinganList = SidangRegistration::where('dosen_pembimbing', 'LIKE', "%{$dosenName}%")
            ->orWhere('dosen_pembimbing_2', 'LIKE', "%{$dosenName}%")
            ->where('admin_status', 'approved')
            ->with(['user', 'jadwal'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $totalBimbingan = $bimbinganList->count();
        $menungguReview = $bimbinganList->where('pembimbing_status', 'pending')->count();
        $sudahDisetujui = $bimbinganList->where('pembimbing_status', 'approved')->count();
        
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        return view('dosen.dashboard', compact('bimbinganList', 'totalBimbingan', 'menungguReview', 'sudahDisetujui', 'notifications'));
    }
    
    public function detailMahasiswa($id)
    {
        $registration = SidangRegistration::with('user')->findOrFail($id);
        $documents = DocumentVerification::where('sidang_registration_id', $id)->get();
        
        return view('dosen.detail-mahasiswa', compact('registration', 'documents'));
    }
    
    public function updateDocumentStatus(Request $request, $id)
    {
        $document = DocumentVerification::findOrFail($id);
        
        $document->update([
            'status' => $request->status,
            'admin_notes' => $request->notes
        ]);
        
        // Create notification for student
        Notification::create([
            'user_id' => $document->sidangRegistration->user_id,
            'title' => 'Update Dokumen',
            'message' => "Dokumen {$document->document_name} telah {$request->status}",
            'type' => $request->status == 'approved' ? 'success' : 'error'
        ]);
        
        return redirect()->back()->with('success', 'Status dokumen berhasil diupdate');
    }
    
    public function approveRegistration(Request $request, $id)
    {
        $registration = SidangRegistration::findOrFail($id);
        
        $registration->update([
            'pembimbing_status' => $request->status,
            'pembimbing_notes' => $request->notes,
            'pembimbing_reviewed_at' => now()
        ]);
        
        // Update overall status
        if ($request->status == 'approved') {
            $registration->update(['status' => 'diterima']);
        } else {
            $registration->update(['status' => 'ditolak']);
        }
        
        // Create notification for student
        $title = $request->status == 'approved' ? 'Pendaftaran Disetujui Pembimbing' : 'Pendaftaran Ditolak Pembimbing';
        $message = $request->status == 'approved' 
            ? 'Pendaftaran Anda telah disetujui pembimbing. Silakan tunggu jadwal sidang.' 
            : 'Pendaftaran Anda ditolak oleh pembimbing. ' . ($request->notes ?? '');
        $type = $request->status == 'approved' ? 'success' : 'danger';
        
        Notification::create([
            'user_id' => $registration->user_id,
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);
        
        return redirect()->back()->with('success', 'Status pendaftaran berhasil diupdate');
    }
    
    public function profileEdit()
    {
        return view('dosen.profile-edit');
    }
    
    public function profileUpdate(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $data = $request->only(['name', 'email', 'phone']);
        
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $photo;
        }
        
        $user->update($data);
        
        return redirect()->back()->with('success', 'Profil berhasil diupdate!');
    }
    
    public function createJadwal(Request $request, $id)
    {
        $registration = SidangRegistration::findOrFail($id);
        
        $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required',
            'ruang' => 'required|string|max:255'
        ]);

        JadwalSidang::create([
            'sidang_registration_id' => $id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'ruang' => $request->ruang,
            'dosen_pembimbing' => $registration->dosen_pembimbing
        ]);
        
        // Update status to final approved
        $registration->update(['status' => 'diterima']);
        
        // Notify student
        Notification::create([
            'user_id' => $registration->user_id,
            'title' => 'Jadwal Sidang Dibuat',
            'message' => "Jadwal sidang Anda telah dibuat: {$request->tanggal} pukul {$request->jam} di {$request->ruang}",
            'type' => 'success'
        ]);

        return redirect()->back()->with('success', 'Jadwal berhasil dibuat!');
    }
    
    public function markNotificationsAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json(['success' => true]);
    }
    
    public function jadwalRuangan()
    {
        $jadwalList = JadwalSidang::with(['sidangRegistration.user'])
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->get();
            
        return view('dosen.jadwal-ruangan', compact('jadwalList'));
    }
}