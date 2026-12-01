<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Credentials</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 20px;
            line-height: 1.6;
        }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #3d6ab8 100%);
            color: white;
            padding: 36px 40px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(30, 60, 114, 0.3);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .header:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(30, 60, 114, 0.35);
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(-30%, 30%);
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0 0 8px 0;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header h1 i {
            font-size: 26px;
            opacity: 0.95;
        }

        .header-subtitle {
            font-size: 14px;
            opacity: 0.92;
            margin: 0;
            font-weight: 400;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 11px 26px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.28);
            color: white;
            transform: translateX(-3px);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .form-container {
            background: white;
            padding: 45px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: box-shadow 0.3s ease;
        }

        .form-container:hover {
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 18px 22px;
            margin-bottom: 28px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            animation: slideInDown 0.4s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #fff5f5 0%, #fee 100%);
            color: #c53030;
            border-left: 4px solid #fc8181;
        }

        .alert-success {
            background: linear-gradient(135deg, #f0fff4 0%, #e6ffed 100%);
            color: #2f855a;
            border-left: 4px solid #68d391;
        }

        .alert i {
            font-size: 18px;
        }

        .form-section {
            margin-bottom: 40px;
            padding: 24px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #f5f6f8 100%);
            border-color: #dee2e6;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 2px solid transparent;
            background-image: linear-gradient(white, white), 
                              linear-gradient(135deg, #3d6ab8 0%, #2a5298 100%);
            background-origin: padding-box, border-box;
            background-clip: padding-box, border-box;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 20px;
            color: #3d6ab8;
        }

        .form-group {
            margin-bottom: 26px;
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: #6c757d;
            font-size: 14px;
        }

        .form-control, .form-select {
            padding: 13px 18px;
            border: 2px solid #e3e8ef;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #fff;
        }

        .form-control:hover, .form-select:hover {
            border-color: #d1d9e6;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3d6ab8;
            box-shadow: 0 0 0 4px rgba(61, 106, 184, 0.12);
            outline: none;
            background-color: #fafbff;
        }

        .form-text {
            font-size: 13px;
            color: #6c757d;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-text i {
            font-size: 12px;
            color: #3d6ab8;
        }

        select[multiple] {
            min-height: 220px;
            padding: 12px;
        }

        select[multiple] option {
            padding: 10px 14px;
            border-radius: 6px;
            margin: 3px 0;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        select[multiple] option:hover {
            background-color: #f0f4f8;
        }

        select[multiple] option:checked {
            background: linear-gradient(135deg, #3d6ab8 0%, #2a5298 100%) !important;
            color: white !important;
            font-weight: 500;
            position: relative;
            box-shadow: 0 2px 6px rgba(61, 106, 184, 0.3);
        }

        select[multiple] option:checked::before {
            content: '✓ ';
            margin-right: 6px;
            font-weight: bold;
        }

        .btn-submit {
            background: linear-gradient(135deg, #3d6ab8 0%, #2a5298 100%);
            border: none;
            padding: 15px 45px;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 16px rgba(61, 106, 184, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-submit:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(61, 106, 184, 0.4);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-submit i,
        .btn-submit span {
            position: relative;
            z-index: 1;
        }

        .required-asterisk {
            color: #dc3545;
            margin-left: 2px;
            font-weight: bold;
        }

        .input-group-icon {
            position: relative;
        }

        .input-group-icon i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #8997a8;
            font-size: 15px;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .input-group-icon input:focus ~ i,
        .input-group-icon select:focus ~ i {
            color: #3d6ab8;
        }

        .input-group-icon input,
        .input-group-icon select {
            padding-left: 48px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }

            .header {
                padding: 28px 24px;
            }

            .header h1 {
                font-size: 22px;
            }

            .header-subtitle {
                font-size: 13px;
            }

            .form-container {
                padding: 28px 20px;
            }

            .form-section {
                padding: 20px 16px;
            }

            .btn-submit {
                width: 100%;
                justify-content: center;
                padding: 14px 30px;
            }

            .btn-back {
                font-size: 13px;
                padding: 9px 20px;
            }

            .col-md-4, .col-md-6 {
                margin-bottom: 0;
            }
        }

        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #e3e8ef;
            border-top: 2px solid #3d6ab8;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Pulse animation for loading states */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .loading-boards-text {
            animation: pulse 1.5s ease-in-out infinite;
        }

        /* Shake animation for validation errors */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .shake {
            animation: shake 0.5s;
        }

        /* Custom scrollbar for multi-select */
        select[multiple]::-webkit-scrollbar {
            width: 8px;
        }

        select[multiple]::-webkit-scrollbar-track {
            background: #f1f3f5;
            border-radius: 4px;
        }

        select[multiple]::-webkit-scrollbar-thumb {
            background: #c1c8d1;
            border-radius: 4px;
        }

        select[multiple]::-webkit-scrollbar-thumb:hover {
            background: #3d6ab8;
        }

        /* Enhanced alert styling */
        .alert ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .alert ul li {
            margin-top: 6px;
        }

        /* Disabled state styling */
        .form-control:disabled,
        .form-select:disabled {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }

        /* Focus visible for accessibility */
        *:focus-visible {
            outline: 2px solid #3d6ab8;
            outline-offset: 2px;
        }

        /* Smooth transitions */
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        /* Loading state for submit button */
        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-submit.loading i {
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-3 mb-lg-0">
                        <h1>
                            <i class="fas fa-user-edit"></i>
                            Edit User Credentials
                        </h1>
                        <p class="header-subtitle">Update user information and role assignments</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="btn-back" href="{{ route('Director.editcredentials') }}">
                            <i class="fas fa-arrow-left"></i>
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-circle me-2 mt-1"></i>
                        <div>
                            <strong>Whoops!</strong> There were some problems with your input.
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{--  <!-- Debug Info (Remove in production) -->
            <div class="alert alert-info d-none" id="debug-info">
                <div class="d-flex align-items-center">
                    <i class="fas fa-bug me-2"></i>
                    <div>
                        <strong>Debug Info:</strong>
                        <div id="debug-content" class="mt-1"></div>
                    </div>
                </div>
            </div>  --}}

            <form method="POST" action="{{ route('Director.updateusercredentials', $user->id) }}" id="user-form">
                @csrf

                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user"></i>
                        Personal Information
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user-circle"></i>
                                    Name<span class="required-asterisk">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <input type="text" name="name" class="form-control"
                                           value="{{ old('name', $user->name) }}"
                                           placeholder="Enter full name" required>
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-id-card"></i>
                                    CNIC<span class="required-asterisk">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <input type="text" name="cnic" class="form-control"
                                           value="{{ old('cnic', $user->cnic) }}"
                                           placeholder="XXXXX-XXXXXXX-X" required>
                                    <i class="fas fa-id-card"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Phone Number
                                </label>
                                <div class="input-group-icon">
                                    <input type="tel" name="phoneno" class="form-control"
                                           value="{{ old('phoneno', $user->phoneno) }}"
                                           placeholder="e.g., 03001234567">
                                    <i class="fas fa-phone"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Information Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-map-marker-alt"></i>
                        Location Information
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-city"></i>
                                    District
                                </label>
                                <div class="input-group-icon">
                                    <select name="district" id="district" class="form-select">
                                        <option value="">Select District</option>
                                        @foreach($districts as $districtId => $districtName)
                                            <option value="{{ $districtId }}"
                                                {{ old('district', $user->district) == $districtId ? 'selected' : '' }}>
                                                {{ $districtName }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-city"></i>
                                </div>
                                @if($currentDistrictName)
                                    <small class="form-text">
                                        <i class="fas fa-info-circle"></i>
                                        Current: {{ $currentDistrictName }}
                                    </small>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-school"></i>
                                    Board
                                </label>
                                <div class="input-group-icon">
                                    <select name="board" id="board" class="form-select" {{ empty($boards) ? 'disabled' : '' }}>
                                        @if(empty($boards))
                                            <option value="">No boards available</option>
                                        @else
                                            <option value="">Select Board</option>
                                            @foreach($boards as $boardId => $boardName)
                                                <option value="{{ $boardId }}"
                                                    {{ old('board', $user->board) == $boardId ? 'selected' : '' }}>
                                                    {{ $boardName }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <i class="fas fa-school"></i>
                                </div>
                                @if($currentBoardName)
                                    <small class="form-text">
                                        <i class="fas fa-info-circle"></i>
                                        Current: {{ $currentBoardName }}
                                    </small>
                                @endif
                                <small class="form-text text-primary loading-boards-text" id="loading-boards" style="display: none;">
                                    <span class="loading-spinner"></span>
                                    Loading boards...
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Information Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-envelope"></i>
                        Account Information
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address<span class="required-asterisk">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email', $user->email) }}"
                                           placeholder="user@example.com" required>
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-lock"></i>
                        Security Settings
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-key"></i>
                                    New Password
                                </label>
                                <div class="input-group-icon">
                                    <input type="password" name="password" class="form-control"
                                           placeholder="Enter new password">
                                    <i class="fas fa-key"></i>
                                </div>
                                <small class="form-text">
                                    <i class="fas fa-info-circle"></i>
                                    Leave blank to keep current password
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-key"></i>
                                    Confirm Password
                                </label>
                                <div class="input-group-icon">
                                    <input type="password" name="confirm-password" class="form-control"
                                           placeholder="Confirm new password">
                                    <i class="fas fa-key"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Role Assignment Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-shield"></i>
                        Role Assignment
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-users-cog"></i>
                                    User Roles<span class="required-asterisk">*</span>
                                </label>
                                <select name="roles[]" class="form-select" multiple required>
                                    @foreach($roles as $roleName => $roleDisplay)
                                        <option value="{{ $roleName }}"
                                            @if(is_array(old('roles', $userRole)) && in_array($roleName, old('roles', $userRole))) selected @endif>
                                            {{ $roleName }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text">
                                    <i class="fas fa-info-circle"></i>
                                    Hold Ctrl (Cmd on Mac) to select multiple roles
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i>
                        <span>Update User Credentials</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Enable debug mode
            const debugMode = true;
            
            // Function to update debug info
            function updateDebugInfo(message) {
                if (debugMode) {
                    $('#debug-info').removeClass('d-none');
                    $('#debug-content').append('<div>' + new Date().toLocaleTimeString() + ': ' + message + '</div>');
                }
                console.log(message);
            }

            updateDebugInfo('Document ready. Initializing...');
            updateDebugInfo('User Board ID: {{ $user->board ?? "null" }}');

            // Form validation
            $('#user-form').on('submit', function(e) {
                const password = $('input[name="password"]').val();
                const confirmPassword = $('input[name="confirm-password"]').val();

                if (password && password !== confirmPassword) {
                    e.preventDefault();
                    
                    // Shake animation
                    $('.form-section').eq(3).addClass('shake');
                    setTimeout(function() {
                        $('.form-section').eq(3).removeClass('shake');
                    }, 500);
                    
                    alert('Passwords do not match!');
                    return false;
                }

                // Check if at least one role is selected
                const rolesSelected = $('select[name="roles[]"]').val();
                if (!rolesSelected || rolesSelected.length === 0) {
                    e.preventDefault();
                    
                    // Shake animation
                    $('.form-section').last().addClass('shake');
                    setTimeout(function() {
                        $('.form-section').last().removeClass('shake');
                    }, 500);
                    
                    alert('Please select at least one role!');
                    return false;
                }
                
                // Add loading state to submit button
                $('.btn-submit').addClass('loading');
                $('.btn-submit span').text('Updating...');
                
                updateDebugInfo('Form submitted successfully');
            });

            // CNIC formatting
            $('input[name="cnic"]').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 5 && value.length <= 12) {
                    value = value.slice(0, 5) + '-' + value.slice(5);
                } else if (value.length > 12) {
                    value = value.slice(0, 5) + '-' + value.slice(5, 12) + '-' + value.slice(12, 13);
                }
                $(this).val(value);
            });

            // Phone number formatting (optional)
            $('input[name="phoneno"]').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');

                // Format for Pakistani numbers
                if (value.startsWith('92') && value.length > 2) {
                    value = value.replace(/^(\d{2})(\d{3})(\d{7})$/, '$1 $2 $3');
                } else if (value.startsWith('0') && value.length > 1) {
                    value = value.replace(/^(\d{1})(\d{3})(\d{7})$/, '$1 $2 $3');
                }

                $(this).val(value);
            });

            // Function to load boards based on selected district
            function loadBoards(districtId) {
                updateDebugInfo('loadBoards called with districtId: ' + districtId);
                
                if (!districtId) {
                    $('#board').html('<option value="">Select District First</option>');
                    $('#board').prop('disabled', true);
                    return;
                }

                // Show loading
                $('#loading-boards').show();
                $('#board').prop('disabled', true);
                $('#board').html('<option value="">Loading boards...</option>');

                // Get the AJAX URL
                const ajaxUrl = '{{ route("Director.getBoardsByDistrict") }}';
                updateDebugInfo('AJAX URL: ' + ajaxUrl);

                // AJAX call to get boards for selected district
                $.ajax({
                    url: ajaxUrl,
                    type: 'GET',
                    data: {
                        district_id: districtId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(response) {
                        updateDebugInfo('AJAX Success Response: ' + JSON.stringify(response));
                        
                        $('#loading-boards').hide();
                        
                        if (response.success && response.boards && Object.keys(response.boards).length > 0) {
                            let options = '<option value="">Select Board</option>';
                            $.each(response.boards, function(id, name) {
                                // Check if this board should be selected
                                const userBoardId = {{ $user->board ?? 'null' }};
                                const isSelected = (userBoardId == id) ? 'selected' : '';
                                options += `<option value="${id}" ${isSelected}>${name}</option>`;
                            });
                            $('#board').html(options);
                            $('#board').prop('disabled', false);
                            
                            updateDebugInfo('Loaded ' + Object.keys(response.boards).length + ' boards');
                        } else {
                            $('#board').html('<option value="">No boards found for this district</option>');
                            $('#board').prop('disabled', true);
                            updateDebugInfo('No boards found for district: ' + districtId);
                        }
                    },
                    error: function(xhr, status, error) {
                        updateDebugInfo('AJAX Error: ' + error);
                        updateDebugInfo('Status: ' + status);
                        updateDebugInfo('Response: ' + xhr.responseText);
                        
                        $('#loading-boards').hide();
                        $('#board').html('<option value="">Error loading boards</option>');
                        $('#board').prop('disabled', true);
                        
                        // Show error in alert
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            alert('Error: ' + xhr.responseJSON.message);
                        }
                    },
                    complete: function() {
                        updateDebugInfo('AJAX request completed');
                    }
                });
            }

            // District change event
            $('#district').on('change', function() {
                const districtId = $(this).val();
                updateDebugInfo('District changed to: ' + districtId);
                loadBoards(districtId);
            });

            // Initialize boards if district is already selected
            const initialDistrict = $('#district').val();
            if (initialDistrict) {
                updateDebugInfo('Initial district found: ' + initialDistrict);
                // Small delay to ensure DOM is fully ready
                setTimeout(function() {
                    loadBoards(initialDistrict);
                }, 500);
            } else {
                updateDebugInfo('No initial district selected');
            }

            // Test AJAX call directly (for debugging)
            $('#test-ajax').on('click', function() {
                const testDistrictId = $('#district').val() || 1;
                updateDebugInfo('Testing AJAX with district ID: ' + testDistrictId);
                loadBoards(testDistrictId);
            });

            updateDebugInfo('Initialization complete');
        });
    </script>

    <!-- Debug button (remove in production) -->
    <div style="position: fixed; bottom: 20px; right: 20px;">
        <button id="test-ajax" class="btn btn-warning btn-sm" style="display: none;">
            <i class="fas fa-bug"></i> Test AJAX
        </button>
    </div>
</body>
</html>