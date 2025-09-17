<style>
    .min-h-screen {
        min-height: 100vh;
        background: linear-gradient(135deg, #000000 0%, #111111 50%, #000000 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .luxury-card {
        background: rgba(20, 20, 20, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2.5rem;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 215, 0, 0.3);
    }

    .luxury-logo {
        text-align: center;
        margin-bottom: 2rem;
    }

    .luxury-logo-text {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(to right, #FFD700, #FFA500, #FFC107);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .luxury-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #FFD700;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .luxury-input-group {
        margin-bottom: 1.5rem;
    }

    .luxury-input-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #FFD700;
        font-size: 0.9rem;
    }

    .luxury-input-field {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #FFD700;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 1rem;
        background: #1a1a1a;
        color: #FFD700;
    }

    .luxury-input-field::placeholder {
        color: #FFC107;
    }

    .luxury-input-field:focus {
        outline: none;
        border-color: #FFA500;
        box-shadow: 0 0 0 4px rgba(255, 215, 0, 0.2);
    }

    .luxury-select-field {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #FFD700;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 1rem;
        background: #1a1a1a;
        color: #FFD700;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23FFD700'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1.5em;
    }

    .luxury-select-field:focus {
        outline: none;
        border-color: #FFA500;
        box-shadow: 0 0 0 4px rgba(255, 215, 0, 0.2);
    }

    .luxury-error {
        color: #FF6347;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .luxury-checkbox-container {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .luxury-checkbox {
        width: 1.25rem;
        height: 1.25rem;
        border-radius: 6px;
        border: 2px solid #FFD700;
        margin-right: 0.75rem;
        position: relative;
        transition: all 0.3s ease;
    }

    .luxury-checkbox:checked {
        background-color: #FFD700;
        border-color: #FFA500;
    }

    .luxury-checkbox-label {
        color: #FFD700;
        font-size: 0.9rem;
    }

    .luxury-forgot-link {
        color: #FFD700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .luxury-forgot-link:hover {
        color: #FFA500;
    }

    .luxury-button {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(to right, #FFD700, #FFA500, #FFC107);
        color: black;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(255, 215, 0, 0.3);
    }

    .luxury-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(255, 215, 0, 0.5);
    }

    .luxury-session-status {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: #333;
        border-left: 4px solid #FFD700;
        color: #FFD700;
    }
</style>

<x-guest-layout>
    <div class="luxury-card">
        <div class="luxury-logo">
            <div class="luxury-logo-text">APPLE STORE</div>
        </div>

        <h1 class="luxury-title">Create Your Account</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf


            <!-- Username -->
            <div class="luxury-input-group">
                <x-input-label for="username" class="luxury-input-label" :value="__('Username')" />
                <x-text-input id="username" class="luxury-input-field" type="text" name="username" :value="old('username')"
                    required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('username')" class="luxury-error" />
            </div>

            <!-- Email Address -->
            <div class="luxury-input-group">
                <x-input-label for="email" class="luxury-input-label" :value="__('Email')" />
                <x-text-input id="email" class="luxury-input-field" type="email" name="email" :value="old('email')"
                    required autocomplete="email" />
                <x-input-error :messages="$errors->get('email')" class="luxury-error" />
            </div>

            <!-- Password -->
            <div class="luxury-input-group">
                <x-input-label for="password" class="luxury-input-label" :value="__('Password')" />

                <x-text-input id="password" class="luxury-input-field" type="password" name="password" required
                    autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password')" class="luxury-error" />
            </div>

            <!-- Confirm Password -->
            <div class="luxury-input-group">
                <x-input-label for="password_confirmation" class="luxury-input-label" :value="__('Confirm Password')" />

                <x-text-input id="password_confirmation" class="luxury-input-field" type="password"
                    name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="luxury-error" />
            </div>
            
            <!-- Branch Selection -->
            <div class="luxury-input-group">
                <x-input-label for="branch" class="luxury-input-label" :value="__('Branch')" />
                <select id="branch" name="branch" class="luxury-select-field" required>
                    <option value="">Select a Branch</option>
                    @foreach (\App\Models\Branch::all() as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('branch')" class="luxury-error" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="luxury-link" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <button type="submit" class="luxury-button">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

    <script>
        // Add animation to form elements
        document.addEventListener('DOMContentLoaded', function() {
            const formElements = document.querySelectorAll(
                '.luxury-input-field, .luxury-select-field, .luxury-button');
            formElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</x-guest-layout>
