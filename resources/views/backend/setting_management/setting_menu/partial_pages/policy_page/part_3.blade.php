<div class="policy-section-card">
    <div class="policy-section-header">
        <div>
            <span class="policy-eyebrow">PASSWORD REQUIREMENTS</span>
            <h5>Security Policy Details</h5>
            <p>Review the recommended security requirements below.</p>
        </div>

        <div class="policy-header-icon">
            <i class="fas fa-clipboard-check"></i>
        </div>
    </div>

    <div class="policy-list">
        {{-- Minimum Length --}}
        <div class="policy-item">
            <div class="policy-item-icon icon-blue">
                <i class="fas fa-text-height"></i>
            </div>

            <div class="policy-item-content">
                <h6>Minimum Password Length</h6>
                <p>
                    All passwords should contain at least 8 characters.
                    Longer passwords are encouraged to improve account security.
                </p>
            </div>

            <div class="policy-item-value">
                <span>8+ Characters</span>
            </div>
        </div>

        {{-- Numbers and Symbols --}}
        <div class="policy-item">
            <div class="policy-item-icon icon-green">
                <i class="fas fa-hashtag"></i>
            </div>

            <div class="policy-item-content">
                <h6>Numbers and Special Symbols</h6>
                <p>
                    Passwords should include numbers and special characters
                    to make them more difficult to guess.
                </p>
            </div>

            <div class="policy-item-value">
                <span>Recommended</span>
            </div>
        </div>

        {{-- Uppercase --}}
        <div class="policy-item">
            <div class="policy-item-icon icon-purple">
                <i class="fas fa-font"></i>
            </div>

            <div class="policy-item-content">
                <h6>Uppercase Letters</h6>
                <p>
                    Include at least one uppercase letter to increase
                    password complexity.
                </p>
            </div>

            <div class="policy-item-value">
                <span>Recommended</span>
            </div>
        </div>

        {{-- Expiry --}}
        <div class="policy-item">
            <div class="policy-item-icon icon-orange">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <div class="policy-item-content">
                <h6>Password Expiry</h6>
                <p>
                    Passwords should expire after 90 days as specified
                    by the recommended security policy.
                </p>
            </div>

            <div class="policy-item-value">
                <span>90 Days</span>
            </div>
        </div>

        {{-- History --}}
        <div class="policy-item">
            <div class="policy-item-icon icon-teal">
                <i class="fas fa-history"></i>
            </div>

            <div class="policy-item-content">
                <h6>Password History</h6>
                <p>
                    Users should not reuse any of their previous
                    5 passwords when creating a new password.
                </p>
            </div>

            <div class="policy-item-value">
                <span>Last 5 Passwords</span>
            </div>
        </div>

        {{-- Lockout --}}
        <div class="policy-item">
            <div class="policy-item-icon icon-red">
                <i class="fas fa-user-lock"></i>
            </div>

            <div class="policy-item-content">
                <h6>Account Lockout Protection</h6>
                <p>
                    After 5 unsuccessful login attempts, the account
                    should be temporarily locked for 15 minutes.
                </p>
            </div>

            <div class="policy-item-value">
                <span>5 Attempts / 15 Min</span>
            </div>
        </div>
    </div>
</div>
