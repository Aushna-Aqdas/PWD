@extends('frontside.layouts.app')
@section('content')
<!DOCTYPE html>
<html>

<head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <meta charset="utf-8">
    <title>Update CNIC Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
    <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="/css/style.css" />

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    <style>
        table,
        th,
        td {
            border: 1px solid white;
        }
    </style>

    <style>
        .required:after {
            content: " *";
            color: red;
        }
    </style>

    <style>
        .button {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 8px 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin: 3px 1px;
            transition-duration: 0.4s;
            cursor: pointer;
        }

        .button1 {
            background-color: white;
            color: black;
            border: 2px solid #4CAF50;
            border-radius: 8px;
        }

        .button1:hover {
            background-color: #383a4f;
            color: white;
            border-radius: 8px;
        }

        tr {
            background-color: #383a4f;
            color: white;
        }

        holder select {
            padding: 1px 0px 1px 0px;
        }

        .btn-custom {
            background-color: #2A922F;
            color: #ffffff;
            border-color: #000000;
            transition: all 0.3s ease-in-out;
            padding: 10px 20px;
            font-size: 16px;
        }

        .btn-custom:hover,
        .btn-custom:focus {
            background-color: #215325;
            border-color: #1B5E20;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Update <strong>{{ $results[0]->name }}</strong> CNIC</div>
                    <div class="card-body">
                        <form id="attachmentForm" method="POST" action="{{ route('serviceprovider.updateCnicFormStore', $id) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group row">
                                <label for="rcnic" class="col-md-4 col-form-label text-md-right">Login CNIC</label>
                                <div class="col-md-6">
                                    <input id="rcnic" type="text" class="form-control" name="rcnic" value="{{ $results[0]->rcnic }}" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="ucnic" class="col-md-4 col-form-label text-md-right">Certificate
                                    CNIC</label>
                                <div class="col-md-6">
                                    <input id="ucnic" type="text" class="form-control" name="ucnic" value="{{ $results[0]->ucnic }}" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="new_cnic" class="col-md-4 col-form-label text-md-right">New CNIC</label>
                                <div class="col-md-6">
                                    <input id="new_cnic" type="text" class="form-control" name="new_cnic" required>
                                </div>
                            </div>

                            <!-- Radio buttons for attachment type -->
                            <div class="form-group row">
                                <label class="col-md-4 col-form-label text-md-right">Attachment Type</label>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attachment_type" id="cnic_attachment" value="cnic">
                                        <label class="form-check-label" for="cnic_attachment">
                                            CNIC Attachment
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attachment_type" id="bform_attachment" value="bform">
                                        <label class="form-check-label" for="bform_attachment">
                                            B-Form Attachment
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- CNIC attachment fields -->
                            <div id="cnic_attachments" style="display:none;">
                                <div class="form-group row">
                                    <label for="cnic_front" class="col-md-4 col-form-label text-md-right">CNIC
                                        Front</label>
                                    <div class="col-md-6">
                                        <input id="cnic_front" type="file" class="form-control-file" name="cnic_front" accept=".png,.jpeg,.jpg" onchange="validateFile(event , 'cnic_front')">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="cnic_back" class="col-md-4 col-form-label text-md-right">CNIC
                                        Back</label>
                                    <div class="col-md-6">
                                        <input id="cnic_back" type="file" class="form-control-file" name="cnic_back" accept=".png,.jpeg,.jpg" onchange="validateFile(event , 'cnic_back')">
                                    </div>
                                </div>
                            </div>

                            <!-- B-Form attachment field -->
                            <div id="bform_attachment_field" style="display:none;">
                                <div class="form-group row">
                                    <label for="bform" class="col-md-4 col-form-label text-md-right">B-Form</label>
                                    <div class="col-md-6">
                                        <input id="bform" type="file" class="form-control-file" name="bform" accept=".png,.jpeg,.jpg" onchange="validateFile(event , 'bform')">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn btn-custom">
                                        Update CNIC
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="validationModal" tabindex="-1" role="dialog" aria-labelledby="validationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="validationModalLabel">Attchment Error</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="validationMessage">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
@endsection


<script>
    function validateFile(event, fileId) {
        const fileInput = document.getElementById(fileId);
        const file = fileInput.files[0];


        if (file) {
            const fileType = file.type;
            const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            if (!validTypes.includes(fileType)) {
                alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                event.preventDefault();
                fileInput.value = '';
                return false;
            }
        }

        return true;
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cnicAttachmentRadio = document.getElementById('cnic_attachment');
        const bformAttachmentRadio = document.getElementById('bform_attachment');
        const cnicAttachments = document.getElementById('cnic_attachments');
        const bformAttachmentField = document.getElementById('bform_attachment_field');
        const form = document.getElementById('attachmentForm');
        const validationMessage = document.getElementById('validationMessage');

        function showModal(message) {
            validationMessage.innerText = message;
            $('#validationModal').modal('show');
        }

        function validateAttachments(event) {
            const cnicFront = document.getElementById('cnic_front').files.length;
            const cnicBack = document.getElementById('cnic_back').files.length;
            const bform = document.getElementById('bform').files.length;

            if (cnicAttachmentRadio.checked) {
                if (cnicFront === 0 || cnicBack === 0) {
                    event.preventDefault();
                    showModal('Please select both CNIC front and CNIC back attachments.');
                }
            } else if (bformAttachmentRadio.checked) {
                if (bform === 0) {
                    event.preventDefault();
                    showModal('Please select B-Form attachment.');
                }
            } else {
                event.preventDefault();
                showModal('Please select at least one attachment (CNIC or B-Form).');
            }
        }

        cnicAttachmentRadio.addEventListener('change', function() {
            if (this.checked) {
                cnicAttachments.style.display = 'block';
                bformAttachmentField.style.display = 'none';
            }
        });

        bformAttachmentRadio.addEventListener('change', function() {
            if (this.checked) {
                cnicAttachments.style.display = 'none';
                bformAttachmentField.style.display = 'block';
            }
        });

        form.addEventListener('submit', validateAttachments);
    });
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
</script>