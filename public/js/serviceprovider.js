$(document).ready(function(){
    $("#form-total-pwdboard").steps({
        headerTag: "h2",
        bodyTag: "section",
        transitionEffect: "fade",
        enableAllSteps: true,
        autoFocus: true,
        transitionEffectSpeed: 500,
        titleTemplate : '<div class="title">#title#</div>',
        labels: {
            previous : 'Back',
            next : '<i class="zmdi zmdi-chevron-right"></i>',
            finish : '<i class="zmdi zmdi-chevron-right"></i>',
            current : ''
        },
        onStepChanging: function (event, currentIndex, newIndex) {
            var firstName          = $('#firstname').val();
                console.log('firstname', firstname);
                console.log('currentIndexz', currentIndex);
                if (currentIndex === 0) {
                    var firstName          = $('#firstname').val();
                    var father_spouse_name = $('#father_spouse_name').val();
                    var relationship       = $('input[name="relationship"]:checked').val();
                    var vehicle            = $('input[name="vehicle"]:checked').val();
                    var gender             = $('input[name="gender"]:checked').val();
                    var dob                = $('#dob').val();
                    var regdate            = $('#regdate').val();
                    var cnic               = $('#cnic').val();
                    var agegroup           = $('#agegroup').val();
                    // var aprovince          = $('#aprovince').val();
                    // var adistrict          = $('#adistrict').val();
                    var aboard             = $('#tehsil').val();
                    var qualification      = $('#qualification').val();
                    var maritalstatus      = $('#maritalstatus').val();
                    var depfamily          = $('#depfamily').val();
                    var religion           = $('#religion').val();
                    var typeofd            = $('#typeofd').val();
                    var causeofd           = $('#causeofd').val();
                    var paddress           = $('#paddress').val();
                    var ppaddress          = $('#ppaddress').val();
                    var nationality        = $('#nationality').val();
                    var phone              = $('#phone').val();

                    if (firstName === '' || firstName == null) {
                        alert('Please Enter Your First Name..!');
                        return false;
                    }
                    console.log('re:', relationship);
                    if (relationship === '' || relationship == null) {
                        alert('Please Select Your Relationship..!');
                        return false;
                    }
                    if (father_spouse_name === '' || father_spouse_name == null) {
                        alert('Please enter your Father/Spouse Name.');
                        return false;
                    }
                    if (gender === '' ||gender == null) {
                        alert('Please Select your Gender..!');
                        return false;
                    }
                    if (cnic === '' ||cnic == null) {
                        alert('Please Enter your CNIC/CRMS.');
                        return false;
                    }
                    if (dob === '' || dob == null) {
                        alert('Please Select your Date of Birth.');
                        return false;
                    }
                    if (regdate === '' || regdate == null) {
                        alert('Please Select your Enroll Registeration Date.');
                        return false;
                    }
                    if (agegroup === '' || agegroup == null) {
                        alert('Please Select your Age Group.');
                        return false;
                    }
                    // if (aprovince === '' || aprovince == null) {
                    //     alert('Please Select your Province.');
                    //     return false;
                    // }
                    // if (adistrict === '' || adistrict == null) {
                    //     alert('Please Select your District.');
                    //     return false;
                    // }
                    if (aboard === '' || aboard == null) {
                        alert('Please Select your Tehsil.');
                        return false;
                    }
                    if (qualification === '' || qualification == null) {
                        alert('Please Select your Latest Qualification.');
                        return false;
                    }
                    if (maritalstatus === '' || maritalstatus == null) {
                        alert('Please Select your Marital Status.');
                        return false;
                    }
                    if (depfamily === '' || depfamily == null) {
                        alert('Please Select No. of Dependent Family.');
                        return false;
                    }
                    if (religion === '' || religion == null) {
                        alert('Please Select your Religion.');
                        return false;
                    }
                    if (typeofd === '' || typeofd == null) {
                        alert('Please Select your Type of Disability.');
                        return false;
                    }
                    if (causeofd === '' || causeofd == null) {
                        alert('Please Select your Cause of Disabilty.');
                        return false;
                    }
                    if (vehicle === '' || vehicle == null) {
                        alert('Please Select Your Transport Vehicle.');
                        return false;
                    }
                    if (paddress === '' || paddress == null) {
                        alert('Please Enter Your Permanent Address');
                        return false;
                    }
                    if (ppaddress === '' || ppaddress == null) {
                        alert('Please Enter Your Present Address');
                        return false;
                    }
                    if (nationality === '' || nationality == null) {
                        alert('Please Select Your Nationality.');
                        return false;
                    }
                    if (phone === '' || phone == null) {
                        alert('Please Enter Your Contact Number.');
                        return false;
                    }
                }

                if (currentIndex == 1) {
                    var educationTable = $('#educationTable :input').serializeArray();
                    var id = document.getElementById('id').value;
                    console.log(educationTable);
                    educationTable['id'] = id;
                    fetch('/draftedu', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: JSON.stringify({
                            educationTable : educationTable, 
                            id: id,
                        }),
                    })
                    .then(response => response.json())
                    .then(data => console.log(data))
                    .catch(error => console.error('Error:', error));
                }

                if (currentIndex == 2) {
                    var jobTable = $('#JobTable :input').serializeArray();
                    var id = document.getElementById('id').value;
                    console.log(jobTable);
                    jobTable['id'] = id;
                    fetch('/draftpwdpinfos', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: JSON.stringify({
                           jobTable : jobTable, 
                           id: id,
                        }),
                    })
                    .then(response => response.json())
                    .then(data => console.log(data))
                    .catch(error => console.error('Error:', error));
                }

                return true;  
        },
    });
});


$(function(){
    $("#form-total").steps({
        headerTag: "h2",
        bodyTag: "section",
        transitionEffect: "fade",
        enableAllSteps: true,
        autoFocus: true,
        transitionEffectSpeed: 500,
        titleTemplate : '<div class="title">#title#</div>',
        labels: {
            previous : 'Back',
            next : '<i class="zmdi zmdi-chevron-right"></i>',
            finish : '<i class="zmdi zmdi-chevron-right"></i>',
            current : ''
        },
        onStepChanging: function (event, currentIndex, newIndex) { 
            var fullname = $('#first_name').val() + ' ' + $('#last_name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            var gender = $('form input[type=radio]:checked').val();
            var account_name = $('#account_name').val();
            var account_number = $('#account_number').val();

            $('#fullname-val').text(fullname);
            $('#email-val').text(email);
            $('#phone-val').text(phone);
            $('#address-val').text(address);
            $('#gender-val').text(gender);
            $('#account-name-val').text(account_name);
            $('#account-number-val').text(account_number);

            return true;
        }
    });
});
// imageupload section

$(".imgAdd").click(function(){
    $(this).closest(".row").find('.imgAdd').before('<div class="col-sm-2 imgUp"><div class="imagePreview"></div><label class="btn btn-primary">Upload<input type="file" class="uploadFile img" value="Upload Photo" style="width:0px;height:0px;overflow:hidden;"></label><i class="fa fa-times del"></i></div>');
  });
  $(document).on("click", "i.del" , function() {
      $(this).parent().remove();
  });
  $(function() {
      $(document).on("change",".uploadFile", function()
      {
              var uploadFile = $(this);
          var files = !!this.files ? this.files : [];
          if (!files.length || !window.FileReader) return; // no file selected, or no FileReader support

          if (/^image/.test( files[0].type)){ // only image file
              var reader = new FileReader(); // instance of the FileReader
              reader.readAsDataURL(files[0]); // read the local file

              reader.onloadend = function(){ // set image data as background of div
                  //alert(uploadFile.closest(".upimage").find('.imagePreview').length);
  uploadFile.closest(".imgUp").find('.imagePreview').css("background-image", "url("+this.result+")");
              }
          }

      });
  });
  // imageupload section
  /* upload files code */   