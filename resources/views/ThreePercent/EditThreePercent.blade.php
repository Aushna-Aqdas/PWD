<!DOCTYPE html>
<html>
<head>
    <title>Edit 3% Quota Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { max-width: 800px; margin: 50px auto; }
        .form-label { font-weight: bold; }
        .btn { padding: 8px 20px; }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .alert-custom { 
            padding: 10px 15px; 
            border-radius: 5px; 
            display: none; 
            margin-top: 15px;
        }
        .alert-custom.show { display: block; }
        .alert-warning-custom {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
        }
        .alert-success-custom {
            background-color: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>3% Quota Post</h3>
            </div>
            <div class="card-body">

                <div id="alertMessage" class="alert-custom"></div>

                <form id="editForm" action="{{ route('updateThreePercent', $jobquota->id ?? 0) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <input type="text" class="form-control" value="{{ $departmentName ?? 'N/A' }}" disabled>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Attached Department</label>
                            <input type="text" class="form-control" value="{{ $subdepartmentName ?? 'N/A' }}" disabled>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name of Post/Cadre</label>
                            <input type="text" class="form-control" value="{{ $jobquota->postname ?? 'N/A' }}" disabled>
                        </div>

                       <div class="col-md-6 mb-3">
                        <label class="form-label">Basic Pay Scale</label>
                    <select class="form-control" id="scale" name="scale">
                    <option value="">Select Scale</option>
                        @foreach($scales as $scale)
                    <option value="{{ $scale->name }}" {{ old('scale', $jobquota->scale ?? '') == $scale->name ? 'selected' : '' }}>
                    {{ $scale->name }}
                    </option>
                    @endforeach
                </select>
                    </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. of Posts for Initial Recruitment</label>
                            <input type="text" class="form-control" id="postrecruitment" name="postrecruitment" value="{{ old('postrecruitment', $jobquota->postrecruitment ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. of Posts Vacant Against 3% Disabled Quota</label>
                            <input type="text" class="form-control" id="postvacant" name="postvacant" value="{{ old('postvacant', $jobquota->postvacant ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. of Posts Filled Against 3% Disabled Quota</label>
                            <input type="text" class="form-control" id="postfilled" name="postfilled" value="{{ old('postfilled', $jobquota->postfilled ?? '') }}">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="button" id="updateBtn" class="btn btn-success" disabled>Update Post</button>
                        <a href="/ListThreePercent" class="btn btn-secondary" onclick="window.close(); return false;">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const originalValues = {
                scale: document.getElementById('scale').value,
                postrecruitment: document.getElementById('postrecruitment').value,
                postvacant: document.getElementById('postvacant').value,
                postfilled: document.getElementById('postfilled').value
            };

            const scaleInput = document.getElementById('scale');
            const postrecruitmentInput = document.getElementById('postrecruitment');
            const postvacantInput = document.getElementById('postvacant');
            const postfilledInput = document.getElementById('postfilled');
            const updateBtn = document.getElementById('updateBtn');
            const alertMessage = document.getElementById('alertMessage');

            function checkForChanges() {
                const hasChanged = 
                    scaleInput.value !== originalValues.scale ||
                    postrecruitmentInput.value !== originalValues.postrecruitment ||
                    postvacantInput.value !== originalValues.postvacant ||
                    postfilledInput.value !== originalValues.postfilled;

                updateBtn.disabled = !hasChanged;

                if (hasChanged) {
                    alertMessage.className = 'alert-custom';
                    alertMessage.style.display = 'none';
                }

                return hasChanged;
            }

            scaleInput.addEventListener('input', checkForChanges);
            postrecruitmentInput.addEventListener('input', checkForChanges);
            postvacantInput.addEventListener('input', checkForChanges);
            postfilledInput.addEventListener('input', checkForChanges);

            updateBtn.addEventListener('click', function() {
                if (!checkForChanges()) {
                    showAlert('Please make some changes before updating!', 'warning');
                    return;
                }

                if (confirm('Are you sure you want to update this post?')) {
                    updateBtn.textContent = 'Updating...';
                    updateBtn.disabled = true;
                    document.getElementById('editForm').submit();
                }
            });

            function showAlert(message, type) {
                alertMessage.textContent = message;
                alertMessage.className = 'alert-custom show';
                alertMessage.classList.add(type === 'warning' ? 'alert-warning-custom' : 'alert-success-custom');
            }

            checkForChanges();

        });
    </script>

    {{-- ✅ Auto-close tab after successful update --}}
    @if(session('success'))
        <script>
            // Show success message briefly
            // document.body.innerHTML = `
            //     <div style="display:flex; justify-content:center; align-items:center; height:100vh; font-size:24px; color:#28a745;">
            //         ✅ Updated Successfully!<br>
            //     </div>
            // `;
            
            // Close tab after 2 seconds
            setTimeout(function() {
                // Refresh the (ListThreePercent) tab
                if (window.opener && !window.opener.closed) {
                    window.opener.location.reload();
                }
                // Close current tab
                window.close();
            }, 1500);
        </script>
    @endif

</body>
</html>