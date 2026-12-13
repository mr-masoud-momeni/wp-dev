<div class="auth-wrapper">

    <div class="auth-box">

        <!-- STEP 1: PHONE -->
        <div class="step active" id="step-phone">

            <h5 class="mb-3">ورود | ثبت‌نام</h5>
            
            <div class="octo-status"></div>

            <input 
                id="phone" 
                type="text" 
                class="form-control mb-1" 
                placeholder="شماره موبایل" 
                autocomplete="off">
                

            <button class="btn btn-octo w-100 mt-3" id="send-phone">
                ادامه
            </button>

        </div>

        <!-- STEP 2: PASSWORD LOGIN -->
        <div class="step" id="step-password">
        
            <h5 class="mb-3">ورود با رمز عبور</h5>
            
            <div class="octo-status"></div>
        
            <input
                type="password"
                id="login-password"
                class="form-control mb-3"
                placeholder="رمز عبور"
                autocomplete="current-password">
                
            
            <button
                class="btn btn-octo w-100 mb-2"
                id="login-btn">
            
                ورود
            
            </button>
        
            <div class="d-flex justify-content-between small-links">
        
                <a id="login-otp-btn">
                    ورود با رمز یک‌بارمصرف
                </a>
        
                <a id="forgot-password-btn">
                    فراموشی رمز عبور
                </a>
        
            </div>
        
        </div>
        
        <!-- STEP 3: OTP -->
        <div class="step" id="step-otp">
        
            <h5 class="mb-3">کد تأیید</h5>
            
            <div class="octo-status"></div>
            
            <input
                type="text"
                id="otp-code"
                class="form-control mb-3"
                placeholder="کد تأیید" 
                autocomplete="one-time-code">
            
            <button
                id="verify-otp"
                class="btn btn-octo w-100">
                تأیید
            </button>
        
            <div class="text-center mt-3">
        
                <span id="otp-counter">
                    ۱۲۰ ثانیه
                </span>
        
            </div>
        
            <div class="text-center mt-2">
        
                <button
                    type="button"
                    id="resend-btn"
                    class="btn btn-link p-0"
                    disabled>
        
                    ارسال مجدد کد
        
                </button>
        
            </div>
        
        </div>
        
        <!-- STEP 4: REGISTER USER -->
        <div class="step" id="step-register">
        
            <h5 class="mb-3">
                ساخت حساب کاربری
            </h5>
            
            <div class="octo-status"></div>
        
            <input
                type="text"
                class="form-control mb-3"
                id="register-name"
                placeholder="نام و نام خانوادگی"
                autocomplete="off">
        
            <input
                type="password"
                class="form-control mb-3"
                id="register-password"
                placeholder="رمز عبور"
                autocomplete="new-password">
        
            <input
                type="password"
                class="form-control mb-3"
                id="register-password-confirm"
                placeholder="تأیید رمز عبور"
                autocomplete="new-password">
                
        
            <button
                class="btn btn-octo w-100"
                id="register-btn">
        
                ساخت حساب کاربری
        
            </button>
        
            <div class="status mt-3"></div>
        
        </div>
        
        <!-- STEP : RESET PASSWORD -->
        <div class="step" id="step-reset-password">
        
            <h5 class="mb-3">
                تعیین رمز عبور جدید
            </h5>
        
            <p class="text-muted small mb-3">
                هویت شما تأیید شد. لطفاً رمز عبور جدیدی انتخاب کنید.
            </p>
        
            <div class="octo-status"></div>
        
            <input
                type="password"
                id="reset-password"
                class="form-control mb-3"
                placeholder="رمز عبور جدید"
                autocomplete="new-password">
        
            <input
                type="password"
                id="reset-password-confirm"
                class="form-control mb-3"
                placeholder="تأیید رمز عبور جدید"
                autocomplete="new-password">
                
        
            <button
                id="reset-password-btn"
                class="btn btn-octo w-100">
        
                ذخیره رمز عبور
        
            </button>
        
        </div>
        

    </div>

</div>