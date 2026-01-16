<?php

namespace App\Controllers;

use App\Entities\User;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DataException;
use Fluent\Auth\Contracts\VerifyEmailInterface;
use Fluent\Auth\Facades\Auth;
use Fluent\Auth\Facades\Hash;
use Inertia\Inertia;

class Settings extends BaseController
{
    private User $user;

    private UserModel $userModel;

    public function __construct()
    {
        $this->user = auth()->user();
        $this->userModel = new UserModel;
    }

    public function edit(): string
    {
        return Inertia::render('settings/profile', [
            'mustVerifyEmail' => auth()->user() instanceof VerifyEmailInterface,
            'status' => session()->get('status'),
        ]);
    }

    public function update()
    {
        $user = $this->user;

        $validated = $this->validate([
            'username' => 'required|string|max_length[255]',
            'email' => "required|valid_email|is_unique[users.email,id,{$user->id}]",
        ]);

        if (! $validated) {
            return redirect()->back()->withInput();
        }

        $user->username = $this->request->getVar('username');
        $user->email = $this->request->getVar('email');

        try {
            $user->save();
        } catch (\Throwable $e) {
            if ($e instanceof DataException) {
                return redirect()->back()->with('error', $e->getMessage());
            }

            return redirect()->back()->with('error', 'Update profile failed.');
        }

        return redirect()->back()->with('success', 'Update profile successfully.');
    }

    public function delete()
    {
        $validated = $this->validate([
            'password' => 'required|string|min_length[8]|max_length[255]',
        ]);

        if (! $validated) {
            return redirect()->back()->withInput();
        }

        $user = $this->user;
        $password = $this->request->getVar('password');

        if (Hash::check($password, $user->password)) {
            return redirect()->back()->with('error', 'Password is incorrect.');
        }

        try {
            $user->delete();
        } catch (\Throwable) {
            return redirect()->back()->with('error', 'Delete profile failed.');
        }

        Auth::logout();

        return redirect('/');
    }

    public function password(): string
    {
        return Inertia::render('settings/password', [
            'status' => session()->get('status'),
        ]);
    }

    public function updatePassword()
    {
        $user = $this->user;

        $validated = $this->validate([
            'password' => 'required|string|min_length[8]|max_length[255]',
            'password_confirmation' => 'required|string|min_length[8]|max_length[255]',
        ]);

        if (! $validated) {
            return redirect()->back()->withInput();
        }

        $user->password = $this->request->getVar('password');

        try {
            $user->save();
        } catch (\Throwable $e) {
            if ($e instanceof DataException) {
                return redirect()->back()->with('error', $e->getMessage());
            }

            return redirect()->back()->with('error', 'Update password failed');
        }

        return redirect()->back()->with('success', 'Update password successfully.');
    }

    public function twoFactorAuth(): string
    {
        $user = $this->user;

        return Inertia::render('settings/two-factor', [
            'requiresConfirmation' => config('Auth')->twoFactor,
            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
        ]);
    }

    public function appearance(): string
    {
        return Inertia::render('settings/appearance', [
            'mustVerifyEmail' => auth()->user() instanceof VerifyEmailInterface,
            'status' => session()->get('status'),
        ]);
    }
}
