<x-guest-layout>
    <style>
        /* Modern input autofill overrides to preserve dark theme aesthetics */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #020617 inset !important;
            -webkit-text-fill-color: #f8fafc !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Form grouping & custom styling */
        .login-card-header {
            text-align: center;
            margin-bottom: 24px;
        }
        .login-card-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.025em;
        }
        .login-card-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }
        .custom-form-group {
            margin-bottom: 20px;
        }
        .custom-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 6px;
        }
        .custom-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .custom-input-icon {
            position: absolute;
            left: 14px;
            color: #64748b;
            pointer-events: none;
            z-index: 10;
            font-size: 14px;
        }
        .custom-input-field {
            width: 100% !important;
            border-radius: 12px !important;
            border: 1px solid #334155 !important;
            background-color: #020617 !important;
            padding-left: 42px !important;
            padding-right: 42px !important;
            padding-top: 12px !important;
            padding-bottom: 12px !important;
            font-size: 14px !important;
            color: #ffffff !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
            transition: all 0.2s ease !important;
        }
        .custom-input-field::placeholder {
            color: #475569 !important;
        }
        .custom-input-field:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2) !important;
            outline: none !important;
        }
        .custom-toggle-btn {
            position: absolute;
            right: 14px;
            color: #64748b;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            z-index: 10;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }
        .custom-toggle-btn:hover {
            color: #cbd5e1;
        }
        .custom-checkbox-label {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            font-size: 13px;
            color: #94a3b8;
            user-select: none;
        }
        .custom-checkbox-label:hover {
            color: #cbd5e1;
        }
        .custom-checkbox {
            width: 16px !important;
            height: 16px !important;
            border-radius: 4px !important;
            border: 1px solid #334155 !important;
            background-color: #020617 !important;
            accent-color: #6366f1 !important;
            margin-right: 8px !important;
            cursor: pointer !important;
        }
        .custom-link {
            font-size: 12px;
            font-weight: 600;
            color: #818cf8;
            text-decoration: none;
            transition: color 0.2s;
        }
        .custom-link:hover {
            color: #a5b4fc;
        }
        .custom-submit-btn {
            width: 100% !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%) !important;
            padding: 13px 24px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #ffffff !important;
            border: none !important;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3) !important;
            cursor: pointer !important;
            transition: all 0.2s !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .custom-submit-btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 10px 20px -3px rgba(99, 102, 241, 0.4) !important;
        }
        .custom-submit-btn:active {
            transform: translateY(0) !important;
        }
        .custom-demo-card {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border-radius: 16px;
            border: 1px solid rgba(99, 102, 241, 0.15);
            background-color: rgba(99, 102, 241, 0.03);
            padding: 16px;
            transition: all 0.2s;
            text-align: left;
        }
        .custom-demo-card:hover {
            border-color: rgba(99, 102, 241, 0.4);
            background-color: rgba(99, 102, 241, 0.06);
            transform: scale(1.01);
        }
        .custom-demo-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #a5b4fc;
            margin-bottom: 6px;
        }
        .custom-demo-text {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.5;
        }
        .custom-demo-creds {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 16px;
            font-family: monospace;
            font-size: 11px;
            color: #64748b;
            background-color: #020617;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #1e293b;
        }
        .return-link-container {
            text-align: center;
            margin-top: 16px;
        }
        .return-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s;
        }
        .return-link:hover {
            color: #818cf8;
        }
    </style>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-3 text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    <div x-data="{ 
        showPass: false, 
        email: '{{ old('email') }}', 
        password: '' 
    }" class="space-y-6">

        <!-- Visual Welcome Header inside Card -->
        <div class="login-card-header">
            <h2 class="login-card-title">Access Console</h2>
            <p class="login-card-subtitle">Please enter your staff or admin credentials to sign in.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div class="custom-form-group">
                <label for="email" class="custom-label">Email Address</label>
                <div class="custom-input-wrapper">
                    <span class="custom-input-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           x-model="email"
                           required 
                           autofocus 
                           placeholder="admin@melaerp.com"
                           class="custom-input-field @error('email') border-rose-500 @enderror">
                </div>
                @error('email')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="custom-form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label for="password" class="custom-label" style="margin-bottom: 0;">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="custom-link">Forgot password?</a>
                    @endif
                </div>
                <div class="custom-input-wrapper">
                    <span class="custom-input-icon">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input :type="showPass ? 'text' : 'password'" 
                           name="password" 
                           id="password" 
                           x-model="password"
                           required 
                           placeholder="••••••••"
                           class="custom-input-field @error('password') border-rose-500 @enderror">
                    
                    <!-- Password Visibility Toggle -->
                    <button type="button" @click="showPass = !showPass" class="custom-toggle-btn">
                        <i :class="showPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me & Session features -->
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <label for="remember_me" class="custom-checkbox-label">
                    <input id="remember_me" 
                           type="checkbox" 
                           name="remember"
                           class="custom-checkbox">
                    <span>Remember me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div style="padding-top: 8px;">
                <button type="submit" class="custom-submit-btn">
                    Sign In to Console <i class="fa-solid fa-right-to-bracket text-xs"></i>
                </button>
            </div>
        </form>



        <!-- Back to Public Web Link -->
        <div class="return-link-container">
            <a href="{{ url('/') }}" class="return-link">
                <i class="fa-solid fa-arrow-left"></i> Return to MelaFest Portal
            </a>
        </div>

    </div>
</x-guest-layout>
