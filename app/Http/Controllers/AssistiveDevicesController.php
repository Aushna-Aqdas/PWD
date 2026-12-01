<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Applicants;
use App\Models\Assessment;

class AssistiveDevicesController extends Controller
{
    public function showWheelchair()
    {
        return view('devices.assistivedevices');
    }

    public function showHearingAids()
    {
        return view('devices.hearingaid');
    }

    public function showProsthetics()
    {
        return view('devices.prosthetics');
    }

    public function showotherDevices()
    {
        return view('devices.otherDevices');
    }

    public function acceptAssessment(Request $request, $id)
    {
        $validatedData = $request->validate([
            'application_remarks' => 'required|string|max:255',
        ]);

        $assessment = new Assessment();
        $assessment->dd_approval = 'yes';
        $assessment->application_id = $id;
        $assessment->application_remarks = $validatedData['application_remarks'];
        $assessment->save();
        // dd($assessment);

        return redirect()->route('dd.viewUsers')->with('success', 'Application accepted successfully.');
    }

    public function rejectAssessment(Request $request, $id)
    {
        $validatedData = $request->validate([
            'application_remarks' => 'required|string|max:255',
        ]);

        $assessment = new Assessment();
        $assessment->dd_approval = 'no';
        $assessment->application_id = $id;
        $assessment->application_remarks = $validatedData['application_remarks'];
        $assessment->save();

        return redirect()->route('dd.viewUsers')->with('success', 'Application accepted successfully.');
    }

    public function showApplicantDetails($id)
    {
        $applicant = Applicants::findOrFail($id);
        return view('DD.applicant_details', compact('applicant','id'));
    }
}
