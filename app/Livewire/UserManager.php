<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Validation\Rule;

class UserManager extends Component
{
    use WithPagination;

    public $name = '';
    public $email = '';
    public $password = '';
    public $role = 'user';
    public $search = '';
    public $filterRole = '';
    public $perPage = 10;
    public $editingId = null;
    public $showForm = false;
    public $message = '';
    public $messageType = 'success';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($this->editingId),
            ],
            'password' => $this->editingId ? 'nullable|string|min:8' : 'required|string|min:8',
            'role' => 'required|in:admin,user,moderator',
        ];
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'filterRole'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%');
        }

        if ($this->filterRole) {
            $query->where('role', $this->filterRole);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate($this->perPage);
        $roles = ['admin', 'user', 'moderator'];

        return view('livewire.user-manager', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'role', 'editingId']);
        $this->showForm = false;
        $this->message = '';
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->resetForm();
        }
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->editingId) {
                $user = User::findOrFail($this->editingId);
                $user->update([
                    'name' => $this->name,
                    'email' => $this->email,
                    'role' => $this->role,
                ]);
                if ($this->password) {
                    $user->update(['password' => bcrypt($this->password)]);
                }
                $this->setMessage('Usuario actualizado exitosamente', 'success');
            } else {
                User::create([
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => bcrypt($this->password),
                    'role' => $this->role,
                ]);
                $this->setMessage('Usuario registrado exitosamente', 'success');
            }

            $this->resetForm();
            $this->resetPage();
        } catch (\Exception $e) {
            $this->setMessage('Error: ' . $e->getMessage(), 'error');
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = '';
        $this->showForm = true;
    }

    public function delete($id)
    {
        try {
            User::findOrFail($id)->delete();
            $this->setMessage('Usuario eliminado exitosamente', 'success');
            $this->resetPage();
        } catch (\Exception $e) {
            $this->setMessage('Error al eliminar: ' . $e->getMessage(), 'error');
        }
    }

    public function setMessage($message, $type = 'success')
    {
        $this->message = $message;
        $this->messageType = $type;
    }

    public function clearMessage()
    {
        $this->message = '';
    }
}
