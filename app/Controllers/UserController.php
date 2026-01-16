<?php

namespace App\Controllers;

use App\Entities\User;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Inertia\Inertia;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Display a listing of users.
     */
    public function index(): string
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status') ?? 'all';
        $perPage = $this->request->getGet('per_page') ?? 10;
        $page = $this->request->getGet('page') ?? 1;

        $query = $this->userModel;

        // Filter by search term
        if ($search) {
            $query = $query->groupStart()
                ->like('email', $search)
                ->orLike('username', $search)
                ->groupEnd();
        }

        // Filter by email verification status
        if ($status === 'active') {
            $query = $query->where('email_verified_at IS NOT NULL');
        } elseif ($status === 'inactive') {
            $query = $query->where('email_verified_at IS NULL');
        }

        // Get paginated results
        $users = $query->orderBy('created_at', 'DESC')
            ->paginate($perPage, 'default', $page);

        return Inertia::render('users/index', [
            'users' => $users,
            'pagination' => [
                'total' => $this->userModel->pager->getTotal(),
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => $this->userModel->pager->getLastPage(),
            ],
            'filters' => [
                'search' => $search,
                'status' => $status,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(): RedirectResponse
    {
        $rules = [
            'email' => 'required|valid_email|is_unique[users.email]',
            'username' => 'required|min_length[3]|max_length[30]|is_unique[users.username]',
            'password' => 'required|min_length[8]|matches[password_confirmation]',
            'password_confirmation' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $user = new User([
            'email' => $this->request->getVar('email'),
            'username' => $this->request->getVar('username'),
            'password' => $this->request->getVar('password'),
        ]);

        $this->userModel->save($user);

        return redirect()->to('/users')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(int $id): string|RedirectResponse
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found.');
        }

        return Inertia::render('users/show', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(int $id): RedirectResponse
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $rules = [
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'username' => "required|min_length[3]|max_length[30]|is_unique[users.username,id,{$id}]",
        ];

        // Password is optional on update
        $password = $this->request->getVar('password');
        $passwordConfirmation = $this->request->getVar('password_confirmation');

        if ($password) {
            $rules['password'] = 'required|min_length[8]|matches[password_confirmation]';
            $rules['password_confirmation'] = 'required';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $user->email = $this->request->getVar('email');
        $user->username = $this->request->getVar('username');

        if ($password) {
            $user->setPassword($password);
        }

        $this->userModel->save($user);

        return redirect()->to('/users')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Prevent deletion of currently authenticated user
        if (auth()->user()->id === $id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/users')->with('success', 'User deleted successfully.');
    }
}
