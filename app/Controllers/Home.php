<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class Home extends Controller
{
    public function index()
    {
        return view ("home");
    }

    public function profile()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find($session->get('user_id'));

        $data = [
            'title' => 'Mi Perfil',
            'user'  => $user
        ];

        echo view('profile', $data);
    }

    public function editProfile()
    {
        helper(['form']);
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find($session->get('user_id'));

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name'  => 'required|min_length[3]',
                'email' => 'required|valid_email',
            ];

            if ($this->validate($rules)) {
                $updateData = [
                    'name'  => $this->request->getVar('name'),
                    'email' => $this->request->getVar('email'),
                ];

                // Si desea cambiar contraseña
                if ($this->request->getVar('password')) {
                    $updateData['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
                }

                $userModel->update($session->get('user_id'), $updateData);

                $session->setFlashdata('success', 'Perfil actualizado correctamente');
                return redirect()->to('/profile');
            }
        }

        $data['user'] = $user;
        $data['validation'] = $this->validator ?? null;

        echo view('edit_profile', $data);
    }
}