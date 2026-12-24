<div class="twofa-setting-panel">
    <div class="twofa-setting-information">
        <div class="twofa-setting-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <div>
            <h6>Two-Factor Authentication (2FA)</h6>

            <p>
                Require an additional verification code to protect
                your account from unauthorized access.
            </p>

            <span class="twofa-setting-hint">
                <i class="fas fa-info-circle"></i>
                You may need to verify your account after enabling this feature.
            </span>
        </div>
    </div>

    <div class="twofa-setting-control">
        <form action="{{ route('settings.toggle2fa') }}" method="POST">
            @csrf
            <label class="twofa-switch-label" for="twoFactorSwitch">
                <span>{{ $twoFactorEnabled ? 'Active' : 'Inactive' }}</span>

                <span class="twofa-switch">
                    <input type="checkbox" id="twoFactorSwitch" name="two_factor_enabled" value="1"
                        {{ $twoFactorEnabled ? 'checked' : '' }} @disabled($verificationPending)>
                    <span class="twofa-switch-slider"></span>
                </span>
            </label>

            @unless ($verificationPending)
                <button type="submit" class="twofa-save-btn">
                    <i class="fas fa-save"></i>
                    Update Security Settings
                </button>
            @endunless
        </form>
    </div>
</div>
