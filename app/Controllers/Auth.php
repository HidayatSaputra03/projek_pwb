<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['url', 'form', 'lapak'];

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Masuk', 'hideSearch' => true]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        $messages = [
            'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
            'password' => ['required' => 'Password wajib diisi.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $this->startSession($user);

        $tujuan = session()->get('redirect_url') ?: '/';
        session()->remove('redirect_url');

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/register', ['title' => 'Buat akun', 'hideSearch' => true]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'required|regex_match[/^[0-9+\s-]{8,20}$/]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'name'  => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar, silakan login.',
            ],
            'phone' => [
                'required'    => 'Nomor telepon wajib diisi.',
                'regex_match' => 'Nomor telepon tidak valid (8-20 digit, boleh diawali +).',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama dengan password.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $id    = $model->insert([
            'name'     => trim($this->request->getPost('name')),
            'email'    => strtolower(trim($this->request->getPost('email'))),
            'phone'    => trim($this->request->getPost('phone')),
            'password' => $this->request->getPost('password'), // di-hash otomatis oleh UserModel
            'role'     => 'user',                               // role tidak boleh dari form
        ]);

        $this->startSession($model->find($id));

        return redirect()->to('/')->with('success', 'Akun berhasil dibuat. Selamat datang di LapakKu!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda sudah keluar.');
    }

    private function startSession(array $user): void
    {
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ]);
    }
}
