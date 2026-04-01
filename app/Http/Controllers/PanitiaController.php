<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SidangRegistration;
use App\Models\PengujiAssignment;
use App\Models\PenilaianSidang;
use App\Models\Notification;

class PanitiaController extends Controller
{
    public function dashboard()
    {
        $mahasiswaList = User::where('role', 'mahasiswa')->orderBy('name')->get();
        $pengujiList = User::where('role', 'dosen')->orderBy('name')->get();
        
        $assignments = PengujiAssignment::with(['mahasiswa', 'penguji'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $penilaianStats = [];
        foreach ($mahasiswaList as $mhs) {
            foreach (['kp', 'proposal', 'skripsi'] as $jenis) {
                $totalPenguji = PengujiAssignment::where('mahasiswa_id', $mhs->id)
                    ->where('jenis_sidang', $jenis)
                    ->count();
                
                $sudahNilai = PenilaianSidang::where('mahasiswa_id', $mhs->id)
                    ->where('jenis_sidang', $jenis)
                    ->count();
                
                if ($totalPenguji > 0) {
                    $penilaianStats[$mhs->id][$jenis] = [
                        'total' => $totalPenguji,
                        'sudah' => $sudahNilai,
                        'progress' => round(($sudahNilai / $totalPenguji) * 100)
                    ];
                }
            }
        }
        
        return view('panitia.dashboard', compact('mahasiswaList', 'pengujiList', 'assignments', 'penilaianStats'));
    }
    
    public function assignPenguji(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'jenis_sidang' => 'required|in:kp,proposal,skripsi',
            'penguji_1' => 'required|exists:users,id',
            'penguji_2' => 'required|exists:users,id',
            'ketua_penguji' => 'required|exists:users,id'
        ]);
        
        // Delete existing assignments
        PengujiAssignment::where('mahasiswa_id', $request->mahasiswa_id)
            ->where('jenis_sidang', $request->jenis_sidang)
            ->delete();
        
        // Create new assignments
        $assignments = [
            ['penguji_id' => $request->penguji_1, 'posisi' => 'penguji_1'],
            ['penguji_id' => $request->penguji_2, 'posisi' => 'penguji_2'],
            ['penguji_id' => $request->ketua_penguji, 'posisi' => 'ketua_penguji']
        ];
        
        foreach ($assignments as $assignment) {
            PengujiAssignment::create([
                'mahasiswa_id' => $request->mahasiswa_id,
                'penguji_id' => $assignment['penguji_id'],
                'jenis_sidang' => $request->jenis_sidang,
                'posisi' => $assignment['posisi'],
                'assigned_by' => auth()->id()
            ]);
            
            // Notify penguji
            Notification::create([
                'user_id' => $assignment['penguji_id'],
                'title' => 'Penugasan Penguji Baru',
                'message' => 'Anda ditugaskan sebagai ' . str_replace('_', ' ', $assignment['posisi']) . ' untuk sidang ' . strtoupper($request->jenis_sidang),
                'type' => 'info'
            ]);
        }
        
        // Notify mahasiswa
        $mahasiswa = User::find($request->mahasiswa_id);
        Notification::create([
            'user_id' => $request->mahasiswa_id,
            'title' => 'Penguji Sidang Ditentukan',
            'message' => 'Penguji untuk sidang ' . strtoupper($request->jenis_sidang) . ' Anda telah ditentukan',
            'type' => 'success'
        ]);
        
        return redirect()->back()->with('success', 'Penguji berhasil di-assign!');
    }
    
    public function deleteAssignment($id)
    {
        try {
            $assignment = PengujiAssignment::findOrFail($id);
            $assignment->delete();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
