{{-- @extends('frontside.layouts.app')
@section('style')
<style>
   @media only screen and (max-width : 700px){
      .top{

         margin-top:20% !important;
      }
      .margin-left{
         margin-left:0% !important
      }
      .px-4{

         padding-right: 0!important;

      }
      .grid {
         display: grid !important;
         grid-template-columns: 1fr 1fr  !important;
         grid-auto-rows: minmax(50px, auto);
        /*  margin-left:15px !important; */ /* grid-gap: 10px; */
         align-items:center;
      }


   }
   .col-md-3{
      padding-left: 0px !important;
   }
  #container{
     width:100%;
     height:50%;
   }
   .w-75{
      width:90% !important;
   }
   .fontsize{
      font-size:12px !important;
   }
   #logo{
      display:none !important;
   }
</style>

@endsection
@section('content')

<div class="container">
      @if (auth()->user()->hasRole('Assessment Board'))
</div>
</div>
</div>
      <div class="" style="margin-left:17%;">
         <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt="">
     </div>
      @else
      <div class="" style="margin-left:17%;">
          <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt="">
      </div>
      @endif
</div>
@endsection
@section('script')
<script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
@endsection --}}

@extends('frontside.layouts.app')

@section('style')
<style>
   /* Your existing CSS styles remain exactly the same */
   @media only screen and (max-width : 700px){
      .top{
         margin-top:20% !important;
      }
      .margin-left{
         margin-left:0% !important
      }
      .px-4{
         padding-right: 0!important;
      }
      .grid {
         display: grid !important;
         grid-template-columns: 1fr 1fr  !important;
         grid-auto-rows: minmax(50px, auto);
         align-items:center;
      }
   }
   .col-md-3{
      padding-left: 0px !important;
   }
   #container{
      width:100%;
      height:50%;
   }
   .w-75{
      width:90% !important;
   }
   .fontsize{
      font-size:12px !important;
   }
   #logo{
      display:none !important;
   }

   /* Enhanced Professional Modal Styling - Compact */
   .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        overflow: hidden;
   }

   .modal-header {
        background: linear-gradient(135deg, #0e3e66 0%, #1a5490 100%);
        color: white;
        border-bottom: none;
        padding: 16px 24px;
   }

   .modal-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ffd700 0%, #ffed4e 100%);
   }

   .modal-title {
        font-weight: 700;
        font-size: 19px;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
   }

   .modal-title i {
        background: rgba(255,255,255,0.2);
        padding: 8px;
        border-radius: 6px;
        margin-right: 10px;
        font-size: 16px;
   }

   .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.8;
   }

   .btn-close:hover {
        opacity: 1;
   }

   /* Compact Modal Body */
   #boardRoomModal .modal-body {
        padding: 18px 22px !important;
        max-height: 65vh;
        overflow-y: auto;
   }

   .form-section {
        background: white;
        border-radius: 8px;
        padding: 16px !important;
        margin-bottom: 16px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        border-left: 3px solid #0e3e66;
   }

   .form-section-title {
        font-size: 15px !important;
        font-weight: 700;
        color: #0e3e66;
        margin-bottom: 14px !important;
        padding-bottom: 8px !important;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
   }

   .form-section-title i {
        margin-right: 8px;
        color: #1a5490;
        font-size: 16px;
   }

   .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 6px;
        font-size: 13px;
        display: flex;
        align-items: center;
   }

   .form-label i {
        margin-right: 6px;
        color: #0e3e66;
        font-size: 13px;
   }

   .form-control, .form-select {
        border: 1.5px solid #e1e8ed;
        border-radius: 6px;
        padding: 8px 12px !important;
        font-size: 13px !important;
        transition: all 0.3s ease;
   }

   .form-control:focus, .form-select:focus {
        border-color: #0e3e66;
        box-shadow: 0 0 0 0.2rem rgba(14, 62, 102, 0.15);
   }

   textarea.form-control {
        resize: vertical;
        min-height: 70px;
   }

   .btn-primary {
        background: linear-gradient(135deg, #0e3e66 0%, #1a5490 100%);
        border: none;
        padding: 8px 20px;
        font-weight: 600;
        border-radius: 6px;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(14, 62, 102, 0.3);
   }

   .btn-primary:hover {
        background: linear-gradient(135deg, #0a2d4a 0%, #0e3e66 100%);
        transform: translateY(-1px);
   }

   .btn-secondary {
        padding: 8px 20px;
        font-size: 13px;
        border-radius: 6px;
   }

   .modal-footer {
        border-top: none;
        padding: 14px 22px !important;
        background: #f8f9fa;
   }

   .text-danger {
        font-size: 11.5px;
        margin-top: 4px;
   }

   .text-danger.required-indicator {
        color: #dc3545;
        font-weight: 600;
   }

   .input-hint {
        font-size: 11px;
        color: #6c757d;
        margin-top: 4px;
        font-style: italic;
   }

   /* Mobile */
   @media (max-width: 768px) {
        #boardRoomModal .modal-dialog {
            margin: 8px;
            max-width: 96%;
        }
        .form-section {
            padding: 14px !important;
        }
        .modal-title {
            font-size: 17px;
        }
   }

   /* Validation states */
   .is-valid {
        border-color: #198754 !important;
   }

   .is-invalid {
        border-color: #dc3545 !important;
   }
</style>
@endsection

@section('content')
<div class="container">
    @if (auth()->user()->hasRole('Assessment Board'))
    </div>
    </div>
    </div>
    <div class="" style="margin-left:17%;">
        <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt="">
    </div>
    @else
    <div class="" style="margin-left:17%;">
        <img class="card-image-top" width="100%" height="auto;" src="{{asset('frontside/app_advertisement.jpg')}}" alt="">
    </div>
    @endif

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<!-- Compact Board Room Modal -->
<div class="modal fade" id="boardRoomModal" tabindex="-1" aria-labelledby="boardRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="boardRoomModalLabel">
                    <i class="fas fa-door-open"></i>
                    Add Board Room Information
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="boardRoomForm" action="{{ route('board-room.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Location -->
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="fas fa-map-marker-alt"></i> Location
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">District <span class="text-danger">*</span></label>
                                <select class="form-select" id="district_id" name="district_id" required>
                                    <option value="">Select District</option>
                                    @php $districts = $districts ?? \App\Models\Bdistrict::all(); @endphp
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('district_id')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Board Name <span class="text-danger">*</span></label>
                                <select class="form-select" id="board_id" name="board_id" required {{ old('board_id') ? '' : 'disabled' }}>
                                    <option value="">Select District First</option>
                                    @if(old('board_id'))
                                        @php $oldBoard = \App\Models\Mboard::find(old('board_id')); @endphp
                                        @if($oldBoard)
                                            <option value="{{ $oldBoard->id }}" selected>{{ $oldBoard->name }}</option>
                                        @endif
                                    @endif
                                </select>
                                @error('board_id')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Hospital & Department Information -->
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="fas fa-hospital"></i> Hospital & Department Information
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Department Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="department_name" name="department_name"
                                       placeholder="e.g., Cardiology Department, Orthopedics Unit"
                                       value="{{ old('department_name') }}" maxlength="255" required>
                                <div class="input-hint">Please enter the department name</div>
                                @error('department_name')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hospital Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="hospital_full_name" name="hospital_full_name"
                                       placeholder="e.g., Aga Khan University Hospital, Shaukat Khanum Memorial Cancer Hospital"
                                       value="{{ old('hospital_full_name') }}" maxlength="255" required>
                                <div class="input-hint">Please enter the full hospital name</div>
                                @error('hospital_full_name')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Room Details -->
                    <div class="form-section mb-3">
                        <div class="form-section-title">
                            <i class="fas fa-door-closed"></i> Room Details
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Room Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="room_number" name="room_number"
                                       placeholder="e.g., 101 or G-5" value="{{ old('room_number') }}"
                                       maxlength="50" required>
                                <div class="input-hint">Only numbers, hyphens (-), and slashes (/) are allowed</div>
                                @error('room_number')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Room Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="room_name" name="room_name"
                                       placeholder="e.g., Conference Room A" value="{{ old('room_name') }}"
                                       maxlength="100" required>
                                <div class="input-hint">Only letters, spaces, hyphens, apostrophes, commas, and dots are allowed</div>
                                @error('room_name')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Personnel & Directions -->
                    <div class="form-section mb-0">
                        <div class="form-section-title">
                            <i class="fas fa-users"></i> Personnel & Directions
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Board Member Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="board_member_name" name="board_member_name"
                                   placeholder="e.g., Dr. Ahmed Khan" value="{{ old('board_member_name') }}"
                                   maxlength="100" required>
                            <div class="input-hint">Only letters, spaces, dots, and hyphens are allowed</div>
                            @error('board_member_name')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact Number</label>
                            <input type="tel" class="form-control" id="contact_number" name="contact_number"
                                   placeholder="e.g., 03001234567" value="{{ old('contact_number') }}"
                                   maxlength="11">
                            <div class="input-hint">Format: 03XXXXXXXXX (11 digits total)</div>
                            @error('contact_number')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Reception Details <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="reception" name="reception" rows="2"
                                      placeholder="Contact person, hours, location details..."
                                      required maxlength="500">{{ old('reception') }}</textarea>
                            <div class="input-hint">Enter reception contact information and hours</div>
                            @error('reception')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Directions to Room <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="direction_to_reach" name="direction_to_reach" rows="2"
                                      placeholder="Step-by-step guide to reach the room..."
                                      required maxlength="1000">{{ old('direction_to_reach') }}</textarea>
                            <div class="input-hint">Provide clear directions to locate the room</div>
                            @error('direction_to_reach')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>

<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');

    $(document).ready(function() {
        let isLoading = false;

        // Load boards on district change
        $('#district_id').change(function() {
            if (isLoading) return;

            const districtId = $(this).val();
            const $board = $('#board_id');

            if (districtId) {
                isLoading = true;
                $board.prop('disabled', true)
                      .html('<option><i class="fas fa-spinner fa-spin"></i> Loading boards...</option>');

                $.ajax({
                    url: "{{ url('get-boards') }}/" + districtId,
                    method: 'GET',
                    success: function(data) {
                        $board.empty().append('<option value="">Select Board</option>');
                        if (data.length > 0) {
                            $.each(data, function(i, board) {
                                $board.append(`<option value="${board.id}">${board.name}</option>`);
                            });
                            $board.prop('disabled', false);
                        } else {
                            $board.append('<option value="">No boards found</option>')
                                  .prop('disabled', true);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading boards:', error);
                        $board.html('<option value="">Error loading boards</option>')
                              .prop('disabled', true);
                    },
                    complete: function() {
                        isLoading = false;
                    }
                });
            } else {
                $board.html('<option value="">Select District First</option>')
                      .prop('disabled', true);
            }
        });

        // Real-time input validation
        $('#room_number').on('input', function() {
            this.value = this.value.replace(/[^0-9\-\/]/g, '');
        });

        $('#room_name').on('input', function() {
            this.value = this.value.replace(/[^A-Za-z\s\-\',\.]/g, '');
        });

        $('#board_member_name').on('input', function() {
            this.value = this.value.replace(/[^A-Za-z\s\.\-]/g, '');
        });

        $('#department_name').on('input', function() {
            this.value = this.value.replace(/[^A-Za-z\s\-\',\.&()]/g, '');
        });

        $('#hospital_full_name').on('input', function() {
            this.value = this.value.replace(/[^A-Za-z\s\-\',\.&()]/g, '');
        });

        $('#contact_number').on('input', function() {
            // Remove any non-digit characters
            this.value = this.value.replace(/\D/g, '');

            // Ensure it starts with 03 and max 11 digits
            if (this.value.length > 11) {
                this.value = this.value.slice(0, 11);
            }

            // Auto-format to ensure it starts with 03
            if (this.value.length >= 2 && !this.value.startsWith('03')) {
                this.value = '03' + this.value.slice(2);
            }
        });

        // Repopulate on validation error
        @if(old('district_id'))
            $('#district_id').trigger('change');
        @endif

        // Reset form on close
        $('#boardRoomModal').on('hidden.bs.modal', function () {
            $('#boardRoomForm')[0].reset();
            $('#board_id').html('<option>Select District First</option>').prop('disabled', true);
        });

        // Auto-open modal on error
        @if($errors->any())
            $('#boardRoomModal').modal('show');
        @endif
    });
</script>
@endsection
