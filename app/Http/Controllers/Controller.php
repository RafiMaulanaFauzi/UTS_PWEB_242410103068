<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Controller extends \Illuminate\Routing\Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $userDummy = [
            ['username' => 'admin', 'password' => '123', 'nama'=>'Administrator', 'email'=>'admin@gmial.com','no_hp'=>'08123456789'],
            ['username' => 'karyawan1', 'password' => '123', 'nama'=>'Rafi Maulana Fauzi', 'email'=>'rafi@gmail.com','no_hp'=>'08123456780'],
            ['username' => 'karyawan2', 'password' => '123', 'nama'=>'Nafisa Nurin Salsabila', 'email'=>'napis@gmail.com','no_hp'=>'08123456781'],
            ['username' => 'karyawan3', 'password' => '123', 'nama'=>'Wildan Ahmad Dzimmijad', 'email'=>'ijad@gmail.com','no_hp'=>'08123456782'],
        ];

        $found = collect($userDummy)->first(function($u) use ($username, $password) {
            return $u['username'] === $username && $u['password'] === $password;
        });

        if ($found) {
            session(['user' => $found]);
            return redirect()->route('dashboard');
        }

        return redirect()->route('login')->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    public function showDashboard()
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }
        $user = session('user');
        return view('dashboard', compact('user'));
    }

    public function showProfil()
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }
        $user = session('user');
        return view('profil', compact('user'));
    }

    public function formEditProfil()
    {
        $user = session('user');
        return view('editProfil', compact('user'));
    }

    public function editProfil(Request $request)
    {
        $user = session('user');
        $user['nama'] = $request->input('nama');
        $user['email'] = $request->input('email');
        $user['no_hp'] = $request->input('no_hp');
        $user['username'] = $request->input('username');

        session(['user' => $user]);
        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui!');
    }

    public function showPengelolaan()
    {
        if (!session()->has('dataSurat')) {
            session([
                 'dataSurat' => [
                    ['id'=>1,'nomor'=>'001/SRT/2025','jenis'=>'Surat Izin','tanggal'=>'2025-10-23','isi'=>'Sehubungan dengan permohonan izin cuti, dimohon persetujuan dari atasan untuk cuti selama 3 hari mulai 24 Oktober 2025.','keterangan'=>'Permohonan cuti tahunan','pegawai'=>'Rafi','jabatan'=>'Staff'],
                    ['id'=>2,'nomor'=>'002/SRT/2025','jenis'=>'Surat Tugas','tanggal'=>'2025-10-24','isi'=>'Diberitahukan kepada Saudara Siti agar menghadiri rapat koordinasi proyek pengembangan sistem baru pada tanggal 26 Oktober 2025 di ruang rapat utama.','keterangan'=>'Penugasan rapat koordinasi','pegawai'=>'Rafi','jabatan'=>'Manager'],
                    ['id'=>3,'nomor'=>'003/SRT/2025','jenis'=>'Surat Pemberitahuan','tanggal'=>'2025-10-25','isi'=>'Dengan ini kami memberitahukan adanya perubahan jadwal pelatihan keamanan data yang semula tanggal 28 Oktober menjadi 30 Oktober 2025.','keterangan'=>'Informasi jadwal pelatihan','pegawai'=>'Rafi','jabatan'=>'Staff'],
                    ['id'=>4,'nomor'=>'004/SRT/2025','jenis'=>'Surat Pengumuman','tanggal'=>'2025-10-26','isi'=>'Kami umumkan bahwa kantor cabang akan melaksanakan penutupan sementara pada tanggal 1 November 2025 dalam rangka perbaikan fasilitas.','keterangan'=>'Pengumuman kantor tutup sementara','pegawai'=>'Rafi','jabatan'=>'Staff'],
                    ['id'=>5,'nomor'=>'005/SRT/2025','jenis'=>'Surat Keputusan','tanggal'=>'2025-10-27','isi'=>'Berdasarkan rapat pimpinan, ditetapkan bahwa Saudara Budi dipromosikan menjadi Kepala Divisi Operasional efektif mulai 1 November 2025.','keterangan'=>'Promosi jabatan','pegawai'=>'Rafi','jabatan'=>'Staff'],
                    ['id'=>6,'nomor'=>'006/SRT/2025','jenis'=>'Surat Tugas','tanggal'=>'2025-10-28','isi'=>'Saudara Siti ditugaskan untuk melakukan monitoring proyek IT di cabang Surabaya mulai tanggal 29 Oktober hingga 5 November 2025.','keterangan'=>'Penugasan monitoring proyek','pegawai'=>'Rafi','jabatan'=>'Manager'],
                    ['id'=>7,'nomor'=>'007/SRT/2025','jenis'=>'Surat Izin','tanggal'=>'2025-10-29','isi'=>'Sehubungan dengan keperluan keluarga, dimohon izin tidak masuk kerja pada tanggal 30 Oktober 2025.','keterangan'=>'Izin pribadi','pegawai'=>'Rafi','jabatan'=>'Staff'],
                    ['id'=>8,'nomor'=>'008/SRT/2025','jenis'=>'Surat Pengumuman','tanggal'=>'2025-10-30','isi'=>'Diberitahukan kepada seluruh pegawai bahwa sistem email kantor akan mengalami maintenance pada 31 Oktober 2025 pukul 22.00-24.00 WIB.','keterangan'=>'Maintenance sistem email','pegawai'=>'Rafi','jabatan'=>'Staff'],
                ]

                ]); 
        }
        $dataSurat = session('dataSurat');
        return view('pengelolaan', compact('dataSurat'));
    }

    public function formTambahSurat()
    {
        return view('tambahSurat');
    }

    public function tambahSurat(Request $request)
    {
        $data = session('dataSurat', []);
        $data[] = [
            'id' => count($data)+1,
            'nomor' => $request->nomor,
            'jenis' => $request->jenis,
            'tanggal' => $request->tanggal,
            'isi' => $request->isi,
            'keterangan' => $request->keterangan,
            'pegawai' => $request->pegawai,
            'jabatan' => $request->jabatan
        ];
        session(['dataSurat' => $data]);
        return redirect()->route('pengelolaan')->with('success', 'Surat berhasil ditambahkan!');
    }

    public function formEditSurat($id)
    {
        $dataSurat = session('dataSurat', []);
        $surat = collect($dataSurat)->firstWhere('id', $id);
        if (!$surat) {
            return redirect()->route('pengelolaan')->with('error','Surat tidak ditemukan.');
        }
        return view('editSurat', compact('surat'));
    }

    public function editSurat(Request $request, $id)
    {
        $dataSurat = session('dataSurat', []);
        foreach ($dataSurat as &$surat) {
            if ($surat['id'] == $id) {
                $surat['nomor'] = $request->nomor;
                $surat['jenis'] = $request->jenis;
                $surat['tanggal'] = $request->tanggal;
                $surat['isi'] = $request->isi;
                $surat['keterangan'] = $request->keterangan;
                $surat['pegawai'] = $request->pegawai;
                $surat['jabatan'] = $request->jabatan;
                break;
            }
        }
        session(['dataSurat' => $dataSurat]);
        return redirect()->route('pengelolaan')->with('success','Surat berhasil diubah.');
    }

    public function hapusSurat($id)
    {
        $data = session('dataSurat', []);
        $data = array_filter($data, fn($s) => $s['id'] != $id);
        session(['dataSurat' => array_values($data)]);
        return redirect()->route('pengelolaan')->with('success','Surat berhasil dihapus.');
    }

    public function lihatSurat($id)
    {
        $dataSurat = session('dataSurat', []);
        $surat = collect($dataSurat)->firstWhere('id', $id);

        if (!$surat) {
            return redirect()->route('pengelolaan')->with('error','Surat tidak ditemukan.');
        }

        return view('detailSurat', compact('surat'));
    }

}
