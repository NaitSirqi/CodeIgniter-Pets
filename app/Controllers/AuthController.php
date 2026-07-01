<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login(): string
    {
        return view('login');
    }

    public function cadastro(): string
    {
        return view('cadastro');
    }

    public function registrar()
    {
        $userModel = new UserModel();

        $data = 
        [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password')
        ];

        $userModel->insert($data);

        return redirect()->to('/login');
    }

    public function logar()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel
            ->where('email', $email)
            ->where('password', $password)
            ->first();

        if ($user) 
        {

            session()->set([
                'id' => $user['id'],
                'name' => $user['name'],
                'logged_in' => true
            ]);

            return redirect()->to('/pets');
        }

        return redirect()->back();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}