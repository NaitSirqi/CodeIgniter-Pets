<?php

namespace App\Controllers;

use App\Models\PetModel;

class PetController extends BaseController
{
    public function index()
    {
        $petModel = new PetModel();

        $userId = session()->get('id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $pets = $petModel
            ->where('user_id', $userId)
            ->findAll();

        return view('pets/index', ['pets' => $pets]);
    }

    public function create()
    {
        return view('pets/create');
    }

    public function store()
    {
        $petModel = new PetModel();

        $userId = session()->get('id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $image = $this->request->getFile('image');
        $imageName = '';

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move('uploads/pets', $imageName);
        }

        $petModel->insert([
            'user_id' => $userId,
            'name'    => $this->request->getPost('name'),
            'breed'   => $this->request->getPost('breed'),
            'weight'  => $this->request->getPost('weight'),
            'image'   => $imageName
        ]);

        return redirect()->to('/pets');
    }

    public function edit($id)
    {
        $petModel = new PetModel();

        $pet = $petModel->find($id);

        if (!$pet) {
            return redirect()->to('/pets');
        }

        return view('pets/edit', ['pet' => $pet]);
    }

    public function update($id)
    {
        $petModel = new PetModel();

        $pet = $petModel->find($id);

        if (!$pet) {
            return redirect()->to('/pets');
        }

        $image = $this->request->getFile('image');
        $imageName = $pet['image'];

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move('uploads/pets', $imageName);
        }

        $petModel->update($id, [
            'name'   => $this->request->getPost('name'),
            'breed'  => $this->request->getPost('breed'),
            'weight' => $this->request->getPost('weight'),
            'image'  => $imageName
        ]);

        return redirect()->to('/pets');
    }

    public function delete($id)
    {
        $petModel = new PetModel();

        $pet = $petModel->find($id);

        if ($pet && !empty($pet['image'])) {
            $path = FCPATH . 'uploads/pets/' . $pet['image'];

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $petModel->delete($id);

        return redirect()->to('/pets');
    }
}