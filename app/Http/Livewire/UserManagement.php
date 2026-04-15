<?php

namespace App\Http\Livewire;

use App\Models\User;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

class UserManagement extends Component
{
    public string $search = '';

    public array $state = [
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
    ];

    public ?User $editingUser = null;

    public ?int $deleteUserId = null;

    public bool $showUserFormModal = false;

    public function mount(): void
    {
        $this->resetForm();
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->when($this->search, fn ($query) => $query->where(function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->orderBy('name')
            ->get();
    }


    public function createUser(): void
    {
        $validated = $this->validate($this->creationRules());

        $userData = $validated['state'];

        User::create($userData);

        $this->resetForm();

        Flux::toast(variant: 'success', text: __('User created.'));
    }

    public function editUser(int $userId): void
    {
        $user = User::findOrFail($userId);

        $this->editingUser = $user;
        $this->showUserFormModal = true;
        $this->state = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'password_confirmation' => '',
        ];
    }

    public function updateUser(): void
    {
        $user = $this->editingUser;

        if (! $user) {
            return;
        }

        $validated = $this->validate($this->updateRules($user->id));
        $userData = $validated['state'];

        $user->name = $userData['name'];
        $user->email = $userData['email'];

        if (filled($userData['password'] ?? '')) {
            $user->password = $userData['password'];
        }

        $user->save();

        $this->resetForm();

        Flux::toast(variant: 'success', text: __('User updated.'));
    }

    public function cancelEditing(): void
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->showUserFormModal = true;
    }

    public function confirmDelete(int $userId): void
    {
        $this->deleteUserId = $userId;
    }

    public function deleteUser(): void
    {
        if (! $this->deleteUserId) {
            return;
        }

        $user = User::find($this->deleteUserId);

        if ($user) {
            $user->delete();
        }

        $this->deleteUserId = null;

        Flux::toast(variant: 'success', text: __('User deleted.'));
    }

    protected function resetForm(): void
    {
        $this->editingUser = null;
        $this->deleteUserId = null;
        $this->showUserFormModal = false;
        $this->state = [
            'name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ];
    }

    protected function creationRules(): array
    {
        return [
            'state.name' => ['required', 'string', 'max:255'],
            'state.email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'state.password' => ['required', 'string', 'min:8', 'confirmed'],
            'state.password_confirmation' => ['required', 'string'],
        ];
    }

    protected function updateRules(int $userId): array
    {
        $rules = [
            'state.name' => ['required', 'string', 'max:255'],
            'state.email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'state.password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'state.password_confirmation' => ['nullable', 'string'],
        ];

        if (empty($this->state['password'])) {
            unset($rules['state.password_confirmation']);
        }

        return $rules;
    }

    public function render()
    {
        return view('livewire.user-management');
    }
}
