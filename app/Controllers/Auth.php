<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form', 'url']);
        $session = session();
        $model = new UserModel();

        if ($this->request->getMethod() === 'post') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $remember = $this->request->getPost('remember');

            $user = $model->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                if (!$user['active']) {
                    $session->setFlashdata('message', ['type' => 'danger', 'text' => 'Tu cuenta no está activada. Revisa tu correo.']);
                    return redirect()->to('/login');
                }

                $session->set([
                    'user_id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'is_admin' => $user['is_admin'],
                    'logged_in' => true,
                ]);

                if ($remember) {
                    setcookie('ci_remember', $email, time() + 3600 * 24 * 30, "/");
                }

                $session->setFlashdata('message', ['type' => 'success', 'text' => 'Inicio de sesión exitoso ✅']);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('message', ['type' => 'danger', 'text' => 'Correo o contraseña incorrectos.']);
                return redirect()->to('/login');
            }
        }

        return view('auth/login');
    }

  public function register()
{
    helper(['form','url']);
    $session = session();
    $model = new UserModel();

    if($this->request->getMethod() === 'post'){
        $rules = [
            'name'=>'required|min_length[3]|max_length[100]',
            'email'=>'required|valid_email|is_unique[users.email]',
            'password'=>'required|min_length[6]',
            'confirm_password'=>'matches[password]'
        ];

        if(!$this->validate($rules)){
            return view('auth/register',['validation'=>$this->validator]);
        }

        // Activar directamente la cuenta para pruebas
        $model->save([
            'name'=>$this->request->getPost('name'),
            'email'=>$this->request->getPost('email'),
            'password'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),
            'activation_token'=>null,
            'active'=>1, // ahora se activa automáticamente
            'is_admin'=>0
        ]);

        $session->setFlashdata('message',['type'=>'success','text'=>'Registro exitoso ✅ Ya puedes iniciar sesión.']);
        return redirect()->to('/login');
    }

    return view('auth/register');
}

    public function forgotPassword()
    {
        helper(['form', 'url']);
        $session = session();
        $model = new UserModel();

        if ($this->request->getMethod() === 'post') {
            $email = $this->request->getPost('email');
            $user = $model->where('email', $email)->first();

            if ($user) {
                $token = bin2hex(random_bytes(50));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $model->update($user['id'], [
                    'reset_token' => $token,
                    'reset_expires' => $expires
                ]);

                $emailService = \Config\Services::email();
                $emailService->setFrom('ahernandeza50@miumg.edu.gt', 'Sistema de Tareas');
                $emailService->setTo($email);
                $emailService->setSubject('Recuperación de contraseña');
                $resetLink = base_url("reset-password/$token");
                $emailService->setMessage("
                    <p>Haz clic en este enlace para restablecer tu contraseña:</p>
                    <a href='$resetLink'>$resetLink</a>
                    <p>El enlace expirará en 1 hora.</p>
                ");
                $emailService->send();
            }

            $session->setFlashdata('message', ['type' => 'success', 'text' => 'Si el correo existe, recibirás un enlace para restablecer tu contraseña.']);
            return redirect()->to('/login');
        }

        return view('auth/forgot_password');
    }

    public function resetPassword($token = null)
    {
        helper(['form']);
        $session = session();
        $model = new UserModel();

        $user = $model->where('reset_token', $token)
                      ->where('reset_expires >=', date('Y-m-d H:i:s'))
                      ->first();

        if (!$user) {
            $session->setFlashdata('message', ['type' => 'danger', 'text' => 'Enlace inválido o expirado.']);
            return redirect()->to('/forgot-password');
        }

        if ($this->request->getMethod() === 'post') {
            $password = $this->request->getPost('password');
            $confirm = $this->request->getPost('confirm_password');

            if ($password === $confirm) {
                $model->update($user['id'], [
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'reset_token' => null,
                    'reset_expires' => null
                ]);

                $session->setFlashdata('message', ['type' => 'success', 'text' => 'Contraseña restablecida correctamente.']);
                return redirect()->to('/login');
            } else {
                $session->setFlashdata('message', ['type' => 'danger', 'text' => 'Las contraseñas no coinciden.']);
                return redirect()->to("/reset-password/$token");
            }
        }

        return view('auth/reset_password');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login')->with('message', ['type' => 'success', 'text' => 'Sesión cerrada correctamente 👋']);
    }
}
