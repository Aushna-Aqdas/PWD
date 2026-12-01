<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PdfController extends Controller
{
    public function isImage($filePath)
    {
        $imageExtensions = ['jpg', 'jpeg', 'png'];
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        return in_array($fileExtension, $imageExtensions);
    }

    public function getData($pwdpinfos_id)
    {
        $pwdpinfos_id = intval($pwdpinfos_id);

        $data = DB::select('
        SELECT pi.firstname, pi.lastname, pi.relationship, pi.image, pi.father_spouse_name, pi.gender, pi.cnic, pi.agegroup, pi.dob, pi.qualification, pi.maritalstatus, pi.depfamily, pi.religion, 
               pi.vehicledocstatus, pi.vehicle , v.name , pi.aboutcnic, pi.disabilitycnic , pi.source , TIMESTAMPDIFF(YEAR, pi.dob, CURDATE()) AS age,
               u.email,
               t.name AS typeofd, 
               c.name AS causeofd, 
               pi.causeofdreason, pi.paddress, pi.ppaddress, pi.nationality, 
               p.name AS province, 
               d.name AS district, 
               di.name as division,
               t2.tname AS tehsil, 
               pi.phone, pi.regdate, pi.vehicle, pi.pmtscore 
        FROM pwdpinfos pi
        LEFT JOIN users u ON u.id = pi.user_id
        LEFT JOIN mso_types t ON t.id = pi.typeofd
        LEFT JOIN causeofds c ON c.id = pi.causeofd
        LEFT JOIN provinces p ON p.id = pi.province
        LEFT JOIN divisions di on u.division = di.id
        LEFT JOIN bdistricts d ON d.id = pi.district
        LEFT JOIN tehsils t2 ON t2.id = pi.tehsil
        LEFT JOIN vehicles v on v.id = pi.vehicle_id
        WHERE pi.id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);


        $eduData = DB::select('
        SELECT u.name, 
               dn.name AS degreename,
               ms.name AS majorsub,
               g.name AS grade,
               e.passingyear
        FROM pwdpedus e
        LEFT JOIN uninames u on u.id = e.uniname
        LEFT JOIN degreenames dn ON dn.id = e.degreename
        LEFT JOIN majorsubs ms ON ms.id = e.majorsub
        LEFT JOIN grades g ON g.id = e.grade
        WHERE e.pwdpinfos_id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);

        $appointment = DB::select('
        SELECT p.name AS province, 
               d.name AS district, 
               a.ddate,a.adate,m.name 
        FROM appointments a
        LEFT JOIN mboards m on a.aboard = m.id
        LEFT JOIN provinces p ON p.id = a.aprovince
        LEFT JOIN bdistricts d ON d.id = a.adistrict
        WHERE a.pwdpinfos_id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);

        $jobs = DB::select('
    SELECT companyname, jobtype, designation, jobfrom, jobto
    FROM pwdpjobs
    WHERE pwdpinfos_id = :pwdpinfos_id
', ['pwdpinfos_id' => $pwdpinfos_id]);

        $jobDetails = DB::select('
    SELECT experience, achivements, suitablejob
    FROM pwdpjob2s
    WHERE pwdpinfos_id = :pwdpinfos_id
', ['pwdpinfos_id' => $pwdpinfos_id]);


        $files = DB::select('
        SELECT * from pwdpfiles
        WHERE pwdpinfos_id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);

        if ($data) {

            foreach ($data as $item) {
                if ($item->image) {
                    $imagePath = public_path('uploads/profileimg/' . $item->image);
                    if (file_exists($imagePath)) {
                        $imageData = file_get_contents($imagePath);
                        $item->base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);
                    } else {
                        $item->base64Image = null;
                    }
                }
                if ($item->vehicledocstatus) {
                    $degreePath = public_path('uploadfiles/license/' . $item->vehicledocstatus);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $imageData = file_get_contents($degreePath);
                            $item->vehicledocstatusLink = url('uploadfiles/license/' . $item->vehicledocstatus);

                            $item->vehicledocstatus = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->vehicledocstatusType = 'image';
                        } else {
                            $item->vehicledocstatusLink = asset('uploadfiles/license/' . $item->vehicledocstatus);
                            $item->vehicledocstatusType = 'pdf';
                        }
                    } else {
                        $item->vehicledocstatus = null;
                        $item->vehicledocstatusType = null;
                    }
                }
            }
        } else {
            return;
        }

        if ($files) {


            foreach ($files as $item) {
                if ($item->imagecnicf) {
                    $degreePath = public_path('uploadfiles/cnic/' . $item->imagecnicf);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $imageData = file_get_contents($degreePath);
                            $item->imagecnicfLink = url('uploadfiles/cnic/' . $item->imagecnicf);
                            $item->imagecnicf = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->imagecnicfType = 'image';
                        } else {
                            $item->imagecnicfLink = asset('uploadfiles/cnic/' . $item->imagecnicf);
                            $item->imagecnicfType = 'pdf';
                        }
                    } else {
                        $item->imagecnicf = null;
                        $item->imagecnicfType = null;
                    }
                }
                if ($item->imagecnicb) {
                    $degreePath = public_path('uploadfiles/cnic/' . $item->imagecnicb);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $item->imagecnicbLink = url('uploadfiles/cnic/' . $item->imagecnicb);
                            $imageData = file_get_contents($degreePath);
                            $item->imagecnicb = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->imagecnicbType = 'image';
                        } else {
                            $item->imagecnicbLink = asset('uploadfiles/cnic/' . $item->imagecnicb);
                            $item->imagecnicbType = 'pdf';
                        }
                    } else {
                        $item->imagecnicb = null;
                        $item->imagecnicbType = null;
                    }
                }
                if ($item->degreefile) {
                    $degreePath = public_path('uploadfiles/education/' . $item->degreefile);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $item->degreefileLink = url('uploadfiles/education/' . $item->degreefile);
                            $imageData = file_get_contents($degreePath);
                            $item->degreefile = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->degreefileType = 'image';
                        } else {
                            $item->degreefileLink = asset('uploadfiles/education/' . $item->degreefile);
                            $item->degreefileType = 'pdf';
                        }
                    } else {
                        $item->degreefile = null;
                        $item->degreefileType = null;
                    }
                }
                if ($item->expfile) {
                    $degreePath = public_path('uploadfiles/experience/' . $item->expfile);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $item->expfileLink = url('uploadfiles/experience/' . $item->expfile);
                            $imageData = file_get_contents($degreePath);
                            $item->expfile = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->expfileType = 'image';
                        } else {
                            $item->expfileLink = asset('uploadfiles/experience/' . $item->expfile);
                            $item->expfileType = 'pdf';
                        }
                    } else {
                        $item->expfile = null;
                        $item->expfileType = null;
                    }
                }
            }
            if ($item->certifile) {
                $degreePath = public_path('uploadfiles/bform/' . $item->certifile);
                if (file_exists($degreePath)) {
                    if ($this->isImage($degreePath)) {
                        $item->certifileLink = url('uploadfiles/bform/' . $item->certifile);
                        $imageData = file_get_contents($degreePath);
                        $item->certifile = 'data:image/jpeg;base64,' . base64_encode($imageData);
                        $item->certifileType = 'image';
                    } else {
                        $item->certifileLink = asset('uploadfiles/bform/' . $item->certifile);
                        $item->certifileType = 'pdf';
                    }
                } else {
                    $item->certifile = null;
                    $item->certifileType = null;
                }
            }
        } else {
            return;
        }


        return compact('data', 'eduData', 'appointment', 'jobs', 'jobDetails', 'files');
    }

    public function getView($pwdpinfos_id)
    {
        $pwdpinfos_id = intval($pwdpinfos_id);

        $data = DB::select('
        SELECT pi.firstname, pi.lastname, pi.relationship, pi.image, pi.father_spouse_name, pi.gender, pi.cnic, pi.agegroup, pi.dob, pi.qualification, pi.maritalstatus, pi.depfamily, pi.religion, 
               pi.vehicledocstatus, pi.vehicle , v.name , pi.aboutcnic, pi.disabilitycnic , pi.source , TIMESTAMPDIFF(YEAR, pi.dob, CURDATE()) AS age,
               u.email,
               t.name AS typeofd, 
               c.name AS causeofd, 
               pi.causeofdreason, pi.paddress, pi.ppaddress, pi.nationality, 
               p.name AS province, 
               d.name AS district, 
               di.name as division,
               t2.tname AS tehsil, 
               pi.phone, pi.regdate, pi.vehicle, pi.pmtscore 
        FROM pwdpinfos pi
        LEFT JOIN users u ON u.id = pi.user_id
        LEFT JOIN mso_types t ON t.id = pi.typeofd
        LEFT JOIN causeofds c ON c.id = pi.causeofd
        LEFT JOIN provinces p ON p.id = pi.province
        LEFT JOIN divisions di on u.division = di.id
        LEFT JOIN bdistricts d ON d.id = pi.district
        LEFT JOIN tehsils t2 ON t2.id = pi.tehsil
        LEFT JOIN vehicles v on v.id = pi.vehicle_id
        WHERE pi.id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);


        $eduData = DB::select('
        SELECT u.name, 
               dn.name AS degreename,
               ms.name AS majorsub,
               g.name AS grade,
               e.passingyear
        FROM pwdpedus e
        LEFT JOIN uninames u on u.id = e.uniname
        LEFT JOIN degreenames dn ON dn.id = e.degreename
        LEFT JOIN majorsubs ms ON ms.id = e.majorsub
        LEFT JOIN grades g ON g.id = e.grade
        WHERE e.pwdpinfos_id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);

        $appointment = DB::select('
        SELECT p.name AS province, 
               d.name AS district, 
               a.ddate,a.adate,m.name 
        FROM appointments a
        LEFT JOIN mboards m on a.aboard = m.id
        LEFT JOIN provinces p ON p.id = a.aprovince
        LEFT JOIN bdistricts d ON d.id = a.adistrict
        WHERE a.pwdpinfos_id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);

        $jobs = DB::select('
    SELECT companyname, jobtype, designation, jobfrom, jobto
    FROM pwdpjobs
    WHERE pwdpinfos_id = :pwdpinfos_id
', ['pwdpinfos_id' => $pwdpinfos_id]);

        $jobDetails = DB::select('
    SELECT experience, achivements, suitablejob
    FROM pwdpjob2s
    WHERE pwdpinfos_id = :pwdpinfos_id
', ['pwdpinfos_id' => $pwdpinfos_id]);


        $files = DB::select('
        SELECT * from pwdpfiles
        WHERE pwdpinfos_id = :pwdpinfos_id
    ', ['pwdpinfos_id' => $pwdpinfos_id]);

        if ($data) {

            foreach ($data as $item) {
                if ($item->image) {
                    $imagePath = public_path('uploads/profileimg/' . $item->image);
                    if (file_exists($imagePath)) {
                        $imageData = file_get_contents($imagePath);
                        $item->base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);
                    } else {
                        $item->base64Image = null;
                    }
                }
                if ($item->vehicledocstatus) {
                    $degreePath = public_path('uploadfiles/license/' . $item->vehicledocstatus);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $imageData = file_get_contents($degreePath);
                            $item->vehicledocstatusLink = url('uploadfiles/license/' . $item->vehicledocstatus);

                            $item->vehicledocstatus = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->vehicledocstatusType = 'image';
                        } else {
                            $item->vehicledocstatusLink = asset('uploadfiles/license/' . $item->vehicledocstatus);
                            $item->vehicledocstatusType = 'pdf';
                        }
                    } else {
                        $item->vehicledocstatus = null;
                        $item->vehicledocstatusType = null;
                    }
                }
            }
        } else {
            return;
        }

        if ($files) {


            foreach ($files as $item) {
                if ($item->imagecnicf) {
                    $degreePath = public_path('uploadfiles/cnic/' . $item->imagecnicf);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $imageData = file_get_contents($degreePath);
                            $item->imagecnicfLink = url('uploadfiles/cnic/' . $item->imagecnicf);
                            $item->imagecnicf = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->imagecnicfType = 'image';
                        } else {
                            $item->imagecnicfLink = asset('uploadfiles/cnic/' . $item->imagecnicf);
                            $item->imagecnicfType = 'pdf';
                        }
                    } else {
                        $item->imagecnicf = null;
                        $item->imagecnicfType = null;
                    }
                }
                if ($item->imagecnicb) {
                    $degreePath = public_path('uploadfiles/cnic/' . $item->imagecnicb);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $item->imagecnicbLink = url('uploadfiles/cnic/' . $item->imagecnicb);
                            $imageData = file_get_contents($degreePath);
                            $item->imagecnicb = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->imagecnicbType = 'image';
                        } else {
                            $item->imagecnicbLink = asset('uploadfiles/cnic/' . $item->imagecnicb);
                            $item->imagecnicbType = 'pdf';
                        }
                    } else {
                        $item->imagecnicb = null;
                        $item->imagecnicbType = null;
                    }
                }
                if ($item->degreefile) {
                    $degreePath = public_path('uploadfiles/education/' . $item->degreefile);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $item->degreefileLink = url('uploadfiles/education/' . $item->degreefile);
                            $imageData = file_get_contents($degreePath);
                            $item->degreefile = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->degreefileType = 'image';
                        } else {
                            $item->degreefileLink = asset('uploadfiles/education/' . $item->degreefile);
                            $item->degreefileType = 'pdf';
                        }
                    } else {
                        $item->degreefile = null;
                        $item->degreefileType = null;
                    }
                }
                if ($item->expfile) {
                    $degreePath = public_path('uploadfiles/experience/' . $item->expfile);
                    if (file_exists($degreePath)) {
                        if ($this->isImage($degreePath)) {
                            $item->expfileLink = url('uploadfiles/experience/' . $item->expfile);
                            $imageData = file_get_contents($degreePath);
                            $item->expfile = 'data:image/jpeg;base64,' . base64_encode($imageData);
                            $item->expfileType = 'image';
                        } else {
                            $item->expfileLink = asset('uploadfiles/experience/' . $item->expfile);
                            $item->expfileType = 'pdf';
                        }
                    } else {
                        $item->expfile = null;
                        $item->expfileType = null;
                    }
                }
            }
            if ($item->certifile) {
                $degreePath = public_path('uploadfiles/bform/' . $item->certifile);
                if (file_exists($degreePath)) {
                    if ($this->isImage($degreePath)) {
                        $item->certifileLink = url('uploadfiles/bform/' . $item->certifile);
                        $imageData = file_get_contents($degreePath);
                        $item->certifile = 'data:image/jpeg;base64,' . base64_encode($imageData);
                        $item->certifileType = 'image';
                    } else {
                        $item->certifileLink = asset('uploadfiles/bform/' . $item->certifile);
                        $item->certifileType = 'pdf';
                    }
                } else {
                    $item->certifile = null;
                    $item->certifileType = null;
                }
            }
        } else {
            return;
        }

        return view('PwdData', compact('data', 'eduData', 'appointment', 'jobs', 'jobDetails', 'files'));
    }
}
