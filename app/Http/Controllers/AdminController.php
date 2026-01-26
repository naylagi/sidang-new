<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidangRegistration;
use App\Models\JadwalSidang;
use App\Models\Notification;
use App\Models\DocumentVerification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $registrations = SidangRegistration::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $totalRegistrations = $registrations->count();
        $pendingAdmin = $registrations->where('admin_status', 'pending')->count();
        $approvedAdmin = $registrations->where('admin_status', 'approved')->count();
        $pendingPembimbing = $registrations->where('admin_status', 'approved')->where('pembimbing_status', 'pending')->count();
        
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        $dosenList = \App\Models\User::where('role', 'dosen')->get();
        
        return view('admin.dashboard', compact('registrations', 'totalRegistrations', 'pendingAdmin', 'approvedAdmin', 'pendingPembimbing', 'notifications', 'dosenList'));
    }

    public function profileEdit()
    {
        return view('admin.profile-edit');
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'no_hp' => 'nullable|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp
        ];
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            
            $photoPath = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $photoPath;
        }
        
        // Handle password change
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
            }
            
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil berhasil diupdate!');
    }

    public function mahasiswa()
    {
        return view('admin.mahasiswa');
    }

    public function verifikasi()
    {
        $registrations = SidangRegistration::with(['user', 'jadwal'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.verifikasi', compact('registrations'));
    }

    public function verifikasiUpdate(Request $request, $id)
    {
        $registration = SidangRegistration::findOrFail($id);
        
        $registration->update([
            'admin_status' => $request->status,
            'admin_notes' => $request->keterangan,
            'admin_reviewed_at' => now()
        ]);
        
        // Update overall status based on workflow
        if ($request->status == 'approved') {
            $registration->update(['status' => 'menunggu']);
            
            // Send notification to all dosen when admin approves
            $dosenUsers = \App\Models\User::where('role', 'dosen')->get();
            foreach ($dosenUsers as $dosen) {
                Notification::create([
                    'user_id' => $dosen->id,
                    'title' => 'Pendaftaran Disetujui Admin',
                    'message' => 'Pendaftaran ' . ucwords(str_replace('_', ' ', $registration->jenis_sidang)) . ' dari ' . $registration->user->name . ' (' . $registration->user->nim . ') telah disetujui admin. Silakan buat jadwal sidang.',
                    'type' => 'success'
                ]);
            }
        } else {
            $registration->update(['status' => 'ditolak']);
        }

        // Create notification for student
        $title = $request->status == 'approved' ? 'Verifikasi Admin Diterima' : 'Verifikasi Admin Ditolak';
        $message = $request->status == 'approved' 
            ? 'Pendaftaran Anda telah diverifikasi admin. Menunggu penjadwalan dari dosen.' 
            : 'Pendaftaran Anda ditolak oleh admin. ' . ($request->keterangan ?? '');
        $type = $request->status == 'approved' ? 'success' : 'danger';
        
        Notification::create([
            'user_id' => $registration->user_id,
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);

        return redirect()->back()->with('success', 'Status berhasil diupdate!');
    }

    public function jadwal()
    {
        return view('admin.jadwal');
    }

    public function jadwalCreate($id)
    {
        $registration = SidangRegistration::with('user')->findOrFail($id);
        return view('admin.jadwal-create', compact('registration'));
    }

    public function jadwalStore(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required',
            'ruang' => 'required|string|max:255'
        ]);

        JadwalSidang::create([
            'sidang_registration_id' => $id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'ruang' => $request->ruang
        ]);

        return redirect()->route('admin.verifikasi')->with('success', 'Jadwal berhasil dibuat!');
    }

    public function reviewDokumen()
    {
        $documents = DocumentVerification::with(['sidangRegistration.user'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Check if it's an AJAX request
        if (request()->ajax()) {
            return view('admin.partials.dokumen-list', compact('documents'))->render();
        }
            
        return view('admin.review-dokumen', compact('documents'));
    }
    
    public function updateDocumentStatus(Request $request, $id)
    {
        $document = DocumentVerification::findOrFail($id);
        
        $document->update([
            'status' => $request->status,
            'admin_notes' => $request->notes,
            'verified_by' => auth()->id(),
            'verified_at' => now()
        ]);
        
        return response()->json(['success' => true]);
    }
    
    public function detailDokumen($id)
    {
        $registration = SidangRegistration::with(['user', 'documentVerifications'])->findOrFail($id);
        
        return view('admin.detail-dokumen', compact('registration'));
    }
    
    public function markNotificationsAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json(['success' => true]);
    }
    
    public function createUser(Request $request)
    {
        $request->validate([
            'role' => 'required|in:mahasiswa,dosen',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nim' => 'required_if:role,mahasiswa|unique:users,nim',
            'nip' => 'required_if:role,dosen|unique:users,nip'
        ]);
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ];
        
        if ($request->role == 'mahasiswa') {
            $data['nim'] = $request->nim;
        } else {
            $data['nip'] = $request->nip;
        }
        
        \App\Models\User::create($data);
        
        return redirect()->back()->with('success', ucfirst($request->role) . ' berhasil ditambahkan!');
    }
    
    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        if ($user->role == 'admin') {
            return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus admin']);
        }
        
        $user->delete();
        
        return response()->json(['success' => true]);
    }
}