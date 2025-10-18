<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class Users extends Controller
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in') || !$session->get('is_admin')) {
            return redirect()->to('/dashboard');
        }

        $userModel = new UserModel();
        $users = $userModel->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'title' => 'Gestión de usuarios',
            'users' => $users
        ];

        echo view('users/index', $data);
    }

    public function create()
    {
        helper(['form']);
        $session = session();
        if (!$session->get('logged_in') || !$session->get('is_admin')) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => 'required|min_length[3]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]',
                'confirm_password' => 'matches[password]'
            ];

            if ($this->validate($rules)) {
                $userModel = new UserModel();
                $userModel->save([
                    'name' => $this->request->getVar('name'),
                    'email' => $this->request->getVar('email'),
                    'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
                    'is_admin' => $this->request->getVar('is_admin') ? 1 : 0
                ]);

                return redirect()->to('/users')->with('success', 'Usuario creado correctamente');
            }
        }

        echo view('users/create');
    }

    public function edit($id)
    {
        helper(['form']);
        $session = session();
        if (!$session->get('logged_in') || !$session->get('is_admin')) {
            return redirect()->to('/dashboard');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/users');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => 'required|min_length[3]',
                'email' => 'required|valid_email',
            ];

            if ($this->validate($rules)) {
                $updateData = [
                    'name'  => $this->request->getVar('name'),
                    'email' => $this->request->getVar('email'),
                    'is_admin' => $this->request->getVar('is_admin') ? 1 : 0
                ];

                if ($this->request->getVar('password')) {
                    $updateData['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
                }

                $userModel->update($id, $updateData);
                return redirect()->to('/users')->with('success', 'Usuario actualizado correctamente');
            }
        }

        echo view('users/edit', ['user' => $user]);
    }

    public function delete($id)
    {
        $session = session();
        if (!$session->get('logged_in') || !$session->get('is_admin')) {
            return redirect()->to('/dashboard');
        }

        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to('/users')->with('success', 'Usuario eliminado');
    }
}