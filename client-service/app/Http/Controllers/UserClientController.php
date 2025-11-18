<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserClientController extends Controller
{
    public $base = "http://127.0.0.1:8000/api";

    public function getUsers()
    {
        return Http::get("$this->base/users")->json();
    }

    public function createUser(Request $req)
    {
        return Http::post("$this->base/users", $req->all())->json();
    }

    public function showUser($id)
    {
        return Http::get("$this->base/users/$id")->json();
    }

    public function updateUser(Request $req, $id)
    {
        return Http::put("$this->base/users/$id", $req->all())->json();
    }

    public function deleteUser($id)
    {
        return Http::delete("$this->base/users/$id")->json();
    }
}
