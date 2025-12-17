<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\MasterPegawaiDukModel;
use CodeIgniter\RESTful\ResourceController;

class Auth extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $username  = $this->request->getVar('username');
        $password  = $this->request->getVar('password');
        $deviceId  = $this->request->getVar('device_id');

        $userModel = new UserModel();
        $user = $userModel->getUserByUsername($username);

        // Username tidak ditemukan
        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Username tidak ditemukan'
            ], 200);
        }

        // User nonaktif
        if ($user['status'] !== 'Aktif') {
            return $this->respond([
                'success' => false,
                'message' => 'Akun Anda nonaktif'
            ], 200);
        }

        // Cek password HASH bcrypt
        if (!password_verify($password, $user['password'])) {
            return $this->respond([
                'success' => false,
                'message' => 'Password salah'
            ], 200);
        }

        // ========== VALIDASI DEVICE ID ==========
        
        // Cek device_id dikirim atau tidak
        if (empty($deviceId)) {
            return $this->respond([
                'success' => false,
                'message' => 'Device ID tidak boleh kosong'
            ], 200);
        }

        // Cek apakah user sudah punya device_id
        if (empty($user['device_id'])) {
            return $this->respond([
                'success' => false,
                'message' => 'Akun belum terdaftar dengan device. Silakan registrasi ulang atau hubungi admin.',
                'code' => 'DEVICE_NOT_REGISTERED'
            ], 200);
        }

        // Device berbeda dengan yang terdaftar
        if ($user['device_id'] !== $deviceId) {
            return $this->respond([
                'success' => false,
                'message' => 'Login ditolak. Device tidak sesuai dengan yang terdaftar saat registrasi.',
                'code' => 'DEVICE_MISMATCH'
            ], 200);
        }
        
        // Device ID cocok, lanjut login...
        // =================================================

        // Generate token random 64 karakter
        $token = bin2hex(random_bytes(32));

        // Simpan token
        $userModel->update($user['id_user'], ['api_token' => $token]);

        // ========== AMBIL DATA PEGAWAI LENGKAP ==========
        $pegawaiModel = new MasterPegawaiDukModel();
        $pegawai = $pegawaiModel->withRelations()
                                ->where('master_pegawai_duk.id_peg', $user['id_peg'])
                                ->first();

        // URL foto pegawai (jika ada)
        $fotoUrl = null;
        if (!empty($pegawai['foto_pegawai'])) {
            $fotoUrl = base_url('assets/uploads/foto_pegawai/' . $pegawai['foto_pegawai']);
        }

        return $this->respond([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'id_user'       => $user['id_user'],
                'username'      => $user['username'],
                'id_role'       => $user['id_role'],
                'id_peg'        => $user['id_peg'],
                'nama_role'     => $user['nama_role'] ?? null,
                'api_token'     => $token,
                
                // Data pegawai lengkap
                'nama_peg'      => $pegawai['nama_peg'] ?? '',
                'nip'           => $pegawai['nip'] ?? '',
                'jabatan'       => $pegawai['jabatan'] ?? '',
                'nama_jurusan'  => $pegawai['nama_jurusan'] ?? 'Tidak ada unit kerja',
                'pangkat_gol'   => $pegawai['nama_pangkat_gol'] ?? '',
                'foto_pegawai'  => $pegawai['foto_pegawai'] ?? null,
                'foto_url'      => $fotoUrl,
                'no_handphone'  => $pegawai['no_handphone'] ?? '',
                'email_pribadi' => $pegawai['email_pribadi'] ?? '',
            ]
        ], 200);
    }

    /**
     * ========================================
     * 🔍 API CHECK NIP
     * ========================================
     */
    public function checkNip($nip = null)
    {
        if (empty($nip)) {
            return $this->respond([
                'success' => false,
                'message' => 'NIP tidak boleh kosong'
            ], 200);
        }

        $pegawaiModel = new MasterPegawaiDukModel();
        $userModel = new UserModel();

        // Cari pegawai berdasarkan NIP
        $pegawai = $pegawaiModel->withRelations()
                                ->where('master_pegawai_duk.nip', $nip)
                                ->first();

        // NIP tidak ditemukan di master pegawai
        if (!$pegawai) {
            return $this->respond([
                'success' => false,
                'message' => 'NIP tidak ditemukan dalam database pegawai'
            ], 200);
        }

        // Cek apakah NIP sudah terdaftar di users
        $userExists = $userModel->where('username', $nip)->first();

        // Jika sudah terdaftar
        if ($userExists) {
            return $this->respond([
                'success' => false,
                'message' => 'NIP sudah terdaftar. Silakan login.',
                'data' => [
                    'sudah_terdaftar' => true
                ]
            ], 200);
        }

        // NIP ditemukan dan belum terdaftar
        return $this->respond([
            'success' => true,
            'message' => 'NIP ditemukan',
            'data' => [
                'id_peg'            => $pegawai['id_peg'],
                'nip'               => $pegawai['nip'],
                'nama_peg'          => $pegawai['nama_peg'],
                'jabatan'           => $pegawai['jabatan'],
                'pangkat_gol'       => $pegawai['nama_pangkat_gol'] ?? '-',
                'status_pegawai'    => $pegawai['nama_status'] ?? '-',
                'no_handphone'      => $pegawai['no_handphone'] ?? '',
                'email_pribadi'     => $pegawai['email_pribadi'] ?? '',
                'sudah_terdaftar'   => false
            ]
        ], 200);
    }

    /**
     * ========================================
     * 📝 API REGISTER
     * ========================================
     */
    public function register()
    {
        $rules = [
            'nip' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'NIP tidak boleh kosong'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password tidak boleh kosong',
                    'min_length' => 'Password minimal 6 karakter'
                ]
            ],
            'password_confirm' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password tidak boleh kosong',
                    'matches' => 'Konfirmasi password tidak cocok'
                ]
            ],
            'no_handphone' => [
                'rules' => 'required|numeric|min_length[10]|max_length[13]',
                'errors' => [
                    'required' => 'Nomor HP tidak boleh kosong',
                    'numeric' => 'Nomor HP harus berupa angka',
                    'min_length' => 'Nomor HP minimal 10 digit',
                    'max_length' => 'Nomor HP maksimal 13 digit'
                ]
            ],
            'email_pribadi' => [
                'rules' => 'required|valid_email',
                'errors' => [
                    'required' => 'Email tidak boleh kosong',
                    'valid_email' => 'Format email tidak valid'
                ]
            ],
            'device_id' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Device ID tidak boleh kosong'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ], 200);
        }

        $nip            = $this->request->getVar('nip');
        $password       = $this->request->getVar('password');
        $noHandphone    = $this->request->getVar('no_handphone');
        $emailPribadi   = $this->request->getVar('email_pribadi');
        $deviceId       = $this->request->getVar('device_id');

        $pegawaiModel = new MasterPegawaiDukModel();
        $userModel = new UserModel();

        // Cek apakah NIP ada di master pegawai
        $pegawai = $pegawaiModel->where('nip', $nip)->first();

        if (!$pegawai) {
            return $this->respond([
                'success' => false,
                'message' => 'NIP tidak ditemukan dalam database pegawai'
            ], 200);
        }

        // Cek apakah NIP sudah terdaftar
        $userExists = $userModel->where('username', $nip)->first();

        if ($userExists) {
            return $this->respond([
                'success' => false,
                'message' => 'NIP sudah terdaftar. Silakan login.'
            ], 200);
        }

        // Update nomor HP dan email di master_pegawai_duk
        $pegawaiModel->update($pegawai['id_peg'], [
            'no_handphone' => $noHandphone,
            'email_pribadi' => $emailPribadi
        ]);

        // Buat akun baru di tabel users
        $dataUser = [
            'id_peg'    => $pegawai['id_peg'],
            'username'  => $nip,
            'password'  => password_hash($password, PASSWORD_BCRYPT),
            'device_id' => $deviceId,
            'id_role'   => 7, // ← SESUAIKAN dengan ID role "Pegawai" di tabel roles
            'status'    => 'Aktif'
        ];

        $userModel->insert($dataUser);

        return $this->respond([
            'success' => true,
            'message' => 'Registrasi berhasil! Silakan login.',
            'data' => [
                'username' => $nip,
                'nama_pegawai' => $pegawai['nama_peg']
            ]
        ], 200);
    }

    public function uploadFoto()
    {
        // Ambil token dari header
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        // Validasi token dan ambil user
        $userModel = new UserModel();
        $user = $userModel->getUserByToken($token);

        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak valid atau user tidak ditemukan'
            ], 401);
        }

        // Validasi file foto
        $rules = [
            'foto' => [
                'rules' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => 'File foto harus diupload',
                    'max_size' => 'Ukuran foto maksimal 2MB',
                    'is_image' => 'File harus berupa gambar',
                    'mime_in' => 'Format foto harus JPG, JPEG, atau PNG'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ], 200);
        }

        $foto = $this->request->getFile('foto');

        // Ambil data pegawai
        $pegawaiModel = new MasterPegawaiDukModel();
        $pegawai = $pegawaiModel->where('id_peg', $user['id_peg'])->first();

        if (!$pegawai) {
            return $this->respond([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan'
            ], 200);
        }

        // Simpan foto baru
        if ($foto->isValid() && !$foto->hasMoved()) {
        $extension = $foto->getExtension();
        $newName = $pegawai['nip'] . '_' . time() . '.' . $extension;
        
        // ✅ Path ke folder public/assets/uploads/foto_pegawai
        $uploadPath = FCPATH . 'assets/uploads/foto_pegawai';
        // FCPATH = siak/public/
        
        // Buat folder jika belum ada
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Pindahkan file
        if (!$foto->move($uploadPath, $newName)) {
            return $this->respond([
                'success' => false,
                'message' => 'Gagal memindahkan file foto'
            ], 200);
        }

        // ✅ Hapus foto lama
        if (!empty($pegawai['foto_pegawai'])) {
            $oldPath = FCPATH . 'assets/uploads/foto_pegawai/' . $pegawai['foto_pegawai'];
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        // Update database
        $db = \Config\Database::connect();
        $builder = $db->table('master_pegawai_duk');
        
        $updateResult = $builder->where('id_peg', $pegawai['id_peg'])
                                ->update(['foto_pegawai' => $newName]);

        if (!$updateResult) {
            // Rollback
            $newFilePath = $uploadPath . '/' . $newName;
            if (file_exists($newFilePath)) {
                @unlink($newFilePath);
            }
            
            return $this->respond([
                'success' => false,
                'message' => 'Gagal update database'
            ], 200);
        }

        // ✅ URL foto (tanpa timestamp, biar Flutter yang handle)
        $fotoUrl = base_url('assets/uploads/foto_pegawai/' . $newName);

        return $this->respond([
            'success' => true,
            'message' => 'Foto profil berhasil diupload',
            'data' => [
                'foto_pegawai' => $newName,
                'foto_url' => $fotoUrl
                ]
            ], 200);
        }

        return $this->respond([
            'success' => false,
            'message' => 'File foto tidak valid atau sudah dipindahkan'
        ], 200);
    }

    /**
     * ========================================
     * 👤 API GET PROFILE
     * ========================================
     * GET /api/profile
     * Headers: Authorization: Bearer {token}
     */
    public function profile()
    {
        // Ambil token dari header
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        // Validasi token dan ambil user
        $userModel = new UserModel();
        $user = $userModel->getUserByToken($token);

        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak valid atau user tidak ditemukan'
            ], 401);
        }

        // Ambil data pegawai lengkap
        $pegawaiModel = new MasterPegawaiDukModel();
        $pegawai = $pegawaiModel->withRelations()
                                ->where('master_pegawai_duk.id_peg', $user['id_peg'])
                                ->first();

        if (!$pegawai) {
            return $this->respond([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan'
            ], 200);
        }

        // URL foto pegawai (jika ada)
        $fotoUrl = null;
        if (!empty($pegawai['foto_pegawai'])) {
            $fotoUrl = base_url('assets/uploads/foto_pegawai/' . $pegawai['foto_pegawai']);
        }

        return $this->respond([
            'success' => true,
            'message' => 'Data profil berhasil diambil',
            'data' => [
                'id_user'       => $user['id_user'],
                'username'      => $user['username'],
                'id_role'       => $user['id_role'],
                'nama_role'     => $user['nama_role'] ?? null,
                
                // Data pegawai lengkap
                'id_peg'        => $pegawai['id_peg'],
                'nama_peg'      => $pegawai['nama_peg'],
                'nip'           => $pegawai['nip'],
                'jabatan'       => $pegawai['jabatan'],
                'nama_jurusan'  => $pegawai['nama_jurusan'] ?? 'Tidak ada unit kerja',
                'pangkat_gol'   => $pegawai['nama_pangkat_gol'] ?? '',
                'tempat_lahir'  => $pegawai['tempat_lahir'] ?? '',
                'tanggal_lahir' => $pegawai['tanggal_lahir'] ?? '',
                'foto_pegawai'  => $pegawai['foto_pegawai'] ?? null,
                'foto_url'      => $fotoUrl,
                'no_handphone'  => $pegawai['no_handphone'] ?? '',
                'email_pribadi' => $pegawai['email_pribadi'] ?? '',
                'email_satker'  => $pegawai['email_satker'] ?? '',
            ]
        ], 200);
    }

    /**
     * ========================================
     * 🔒 API UBAH PASSWORD
     * ========================================
     * POST /api/ubah-password
     * Headers: Authorization: Bearer {token}
     * Body: password_lama, password_baru, password_baru_confirm
     */
    public function ubahPassword()
    {
        // Ambil token dari header
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        // Validasi token dan ambil user
        $userModel = new UserModel();
        $user = $userModel->getUserByToken($token);

        if (!$user) {
            return $this->respond([
                'success' => false,
                'message' => 'Token tidak valid atau user tidak ditemukan'
            ], 401);
        }

        // Validasi input
        $rules = [
            'password_lama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password lama tidak boleh kosong'
                ]
            ],
            'password_baru' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password baru tidak boleh kosong',
                    'min_length' => 'Password baru minimal 6 karakter'
                ]
            ],
            'password_baru_confirm' => [
                'rules' => 'required|matches[password_baru]',
                'errors' => [
                    'required' => 'Konfirmasi password tidak boleh kosong',
                    'matches' => 'Konfirmasi password tidak cocok'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ], 200);
        }

        $passwordLama = $this->request->getVar('password_lama');
        $passwordBaru = $this->request->getVar('password_baru');

        // Verifikasi password lama
        if (!password_verify($passwordLama, $user['password'])) {
            return $this->respond([
                'success' => false,
                'message' => 'Password lama tidak sesuai'
            ], 200);
        }

        // Update password baru
        $userModel->update($user['id_user'], [
            'password' => password_hash($passwordBaru, PASSWORD_BCRYPT)
        ]);

        return $this->respond([
            'success' => true,
            'message' => 'Password berhasil diubah'
        ], 200);
    }
}