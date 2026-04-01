# 🔐 AKUN PENGUJI - SIPESMA

## 📋 Cara Login Penguji

**URL Login**: http://localhost:8000

**Pilih Role**: Dosen/Penguji

**Format Login**:
- **NIP**: Nomor Induk Pegawai
- **Fakultas**: IF atau SI
- **Password**: dosen123

---

## 👥 DAFTAR AKUN PENGUJI

### 🟦 FAKULTAS INFORMATIKA (IF)

#### Penguji 1
- **Nama**: Dr. Andi Wijaya, M.Kom (Penguji 1)
- **NIP**: `198505005`
- **Fakultas**: `IF`
- **Password**: `dosen123`

#### Penguji 2
- **Nama**: Dr. Citra Dewi, M.T (Penguji 2)
- **NIP**: `198506006`
- **Fakultas**: `IF`
- **Password**: `dosen123`

#### Ketua Penguji
- **Nama**: Prof. Dedi Hartono, Ph.D (Ketua Penguji)
- **NIP**: `198507007`
- **Fakultas**: `IF`
- **Password**: `dosen123`

---

### 🟩 FAKULTAS SISTEM INFORMASI (SI)

#### Penguji 1
- **Nama**: Dr. Eka Putri, M.Kom (Penguji 1)
- **NIP**: `198508008`
- **Fakultas**: `SI`
- **Password**: `dosen123`

#### Penguji 2
- **Nama**: Dr. Fajar Rahman, M.T (Penguji 2)
- **NIP**: `198509009`
- **Fakultas**: `SI`
- **Password**: `dosen123`

#### Ketua Penguji
- **Nama**: Prof. Gita Sari, Ph.D (Ketua Penguji)
- **NIP**: `198510010`
- **Fakultas**: `SI`
- **Password**: `dosen123`

---

## 🎯 DOSEN PEMBIMBING (Bukan Penguji)

### Fakultas IF
- **Dr. Ahmad Fauzi, M.Kom** - NIP: `198501001` - Fakultas: `IF` - Password: `dosen123`
- **Dr. Budi Santoso, Ph.D** - NIP: `198503003` - Fakultas: `IF` - Password: `dosen123`

### Fakultas SI
- **Dr. Siti Nurhaliza, M.T** - NIP: `198502002` - Fakultas: `SI` - Password: `dosen123`
- **Prof. Maya Sari, Ph.D** - NIP: `198504004` - Fakultas: `SI` - Password: `dosen123`

---

## 📝 CONTOH LOGIN

### Login Ketua Penguji IF:
```
NIP: 198507007
Fakultas: IF
Password: dosen123
```

### Login Penguji 1 SI:
```
NIP: 198508008
Fakultas: SI
Password: dosen123
```

---

## ⚙️ FITUR PENGUJI

Setelah login, penguji dapat:
1. ✅ Melihat daftar mahasiswa yang akan diuji
2. ✅ Input nilai sidang (0-100 dengan 2 desimal)
3. ✅ Memberikan catatan/feedback
4. ✅ Melihat status penilaian dari penguji lain
5. ✅ **Ketua Penguji**: Finalisasi nilai setelah semua penguji input

---

## 🔄 WORKFLOW PENILAIAN

```
1. Mahasiswa selesai sidang
   ↓
2. Penguji 1 login → Input nilai (misal: 85.50)
   ↓
3. Penguji 2 login → Input nilai (misal: 88.75)
   ↓
4. Ketua Penguji login → Input nilai (misal: 90.00)
   ↓
5. Ketua Penguji klik "Finalisasi Nilai"
   ↓
6. Sistem hitung rata-rata: (85.50 + 88.75 + 90.00) / 3 = 88.08
   ↓
7. Konversi ke huruf: 88.08 → A-
   ↓
8. Nilai terkunci 🔒 (tidak bisa diubah)
```

---

## 📊 KONVERSI NILAI HURUF

| Nilai Angka | Nilai Huruf |
|-------------|-------------|
| 85.00 - 100 | A           |
| 80.00 - 84.99 | A-        |
| 75.00 - 79.99 | B+        |
| 70.00 - 74.99 | B         |
| 65.00 - 69.99 | B-        |
| 60.00 - 64.99 | C+        |
| 55.00 - 59.99 | C         |
| 50.00 - 54.99 | C-        |
| 45.00 - 49.99 | D         |
| 0.00 - 44.99  | E         |

---

## 🚨 CATATAN PENTING

1. **Setiap penguji** harus input nilai secara terpisah
2. **Nilai tidak bisa diubah** setelah difinalisasi
3. **Hanya Ketua Penguji** yang bisa finalisasi nilai
4. **Finalisasi hanya bisa dilakukan** jika semua penguji sudah input nilai
5. **Nilai akhir** adalah rata-rata dari semua penguji

---

## 🆘 TROUBLESHOOTING

**Q: Lupa password?**
A: Hubungi admin atau reset manual di database

**Q: Tidak bisa login?**
A: Pastikan NIP dan Fakultas sudah benar (case sensitive)

**Q: Tidak bisa finalisasi?**
A: Pastikan semua penguji sudah input nilai

---

**Dibuat**: 6 Februari 2026
**Sistem**: SIPESMA - Sistem Pendaftaran Sidang Mahasiswa
