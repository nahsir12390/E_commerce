<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('user.dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <form wire:submit="register" class="space-y-4">
        <!-- Name -->
        <div>
            <label for="name" class="form-label">Full Name</label>
            <input wire:model="name" 
                   id="name" 
                   class="form-input @error('name') form-input-error @enderror" 
                   type="text" 
                   name="name" 
                   required 
                   autofocus 
                   autocomplete="name">
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="form-label">Email</label>
            <input wire:model="email" 
                   id="email" 
                   class="form-input @error('email') form-input-error @enderror" 
                   type="email" 
                   name="email" 
                   required 
                   autocomplete="username">
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="form-label">Password</label>
            <input wire:model="password" 
                   id="password" 
                   class="form-input @error('password') form-input-error @enderror"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password">
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input wire:model="password_confirmation" 
                   id="password_confirmation" 
                   class="form-input @error('password_confirmation') form-input-error @enderror"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password">
            @error('password_confirmation')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <a class="auth-link" href="{{ route('login') }}" wire:navigate>
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="btn-primary px-6">
                {{ __('Register') }}
            </button>
        </div>
    </form>
</div>