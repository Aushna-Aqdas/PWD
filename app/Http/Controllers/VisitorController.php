<?php

namespace App\Http\Controllers;
use App\Models\Visitor;
use Illuminate\Http\Request;
use DB;

class VisitorController extends Controller
{
    public function create()
    {
        return view('user.visitor-form');
    }

   

    public function store(Request $request)
    {     
        if($request->type == 'visitor'){

            $isVisitor = true; 
        }
        else{
            $isVisitor = false;
        }
        
        // dd($request->all());
        $validatedData = $request->validate([
            'resident_name' => 'required|string|max:255',
            'type' => 'required|in:visitor,guest', 
            'visitor_name' => $isVisitor ? 'required|string|max:255': '', 
            'visitor_relation' => $isVisitor ? 'required|string|max:255' : '',
            'visitor_contact' => $isVisitor ? 'required' : '',
            'visitor_cnic' => $isVisitor ? 'required' : '',
            'visit_date' => $isVisitor ? 'required' : '',
            'guest_name' => !$isVisitor ? 'required|string|max:255': '', 
            'guest_relation' => !$isVisitor ? 'required|string|max:255' : '',
            'guest_contact' => !$isVisitor ? 'required' : '',
            'guest_cnic' => !$isVisitor ? 'required' : '',
            'guest_stay_date' => !$isVisitor ? 'required' : '',
            'stay_duration_guest' => $isVisitor ? 'nullable|integer' : 'nullable|integer|min:1|max:10',
            'amount' => $isVisitor ? 'nullable|numeric' : 'required|numeric|min:0',
            'visit_time_start' => $isVisitor ? 'required|date_format:H:i' : 'nullable|date_format:H:i',
            'visit_time_end' => $isVisitor ? 'required|date_format:H:i' : 'nullable|date_format:H:i', 
        ]);
        // dd($validatedData);
        $user = DB::table('personal_information')->where('user_id', auth()->user()->id)->select('applied_district', 'institute','id')->first();
        // Create the visitor or guest with district_id and institute_id
        $visitor = Visitor::create([
            'resident_name' => $validatedData['resident_name'],
            'type' =>  $validatedData['type'],
            'name' => $isVisitor ? $validatedData['visitor_name'] : $validatedData['guest_name'], 
            'relation' => $isVisitor ? $validatedData['visitor_relation'] : $validatedData['guest_relation'],
            'contact' => $isVisitor ? $validatedData['visitor_contact'] : $validatedData['guest_contact'],
            'cnic' => $isVisitor ? $validatedData['visitor_cnic'] : $validatedData['guest_cnic'],
            'stay_duration' => $isVisitor ? null : $validatedData['stay_duration_guest'], 
            'amount' => $isVisitor ? null : $validatedData['amount'],
            'date' => $isVisitor ? $validatedData['visit_date'] : $validatedData['guest_stay_date'], 
            'start_time' => $isVisitor ? $validatedData['visit_time_start'] : null,
            'end_time' => $isVisitor ? $validatedData['visit_time_end'] : null,
            'district' => $user->applied_district, 
            'institute' => $user->institute, 
            'personal_id' => $user->id,
            'user_id' => auth()->user()->id,  
            'status' => 'pending', 
        ]);
    
       
        // dd($visitor);
    
        return redirect()->route('visitor.create')->with('success', 'Visitor/Guest information has been saved successfully!');
    }
    
    

    public function index()
{
    $user = auth()->user();
    $visitors = Visitor::where('user_id',$user->id)->get(); 
    return view('user.visitor-list', compact('visitors'));
}

public function managerIndex(Request $request, $status = 'pending') // Default to 'pending'
{
    $district = auth()->user()->district;
    $institute = auth()->user()->institute;

    // Fetch visitors based on district, institute, and status
    $query = Visitor::where('district', $district)
                    ->where('institute', $institute);
    
    if ($status) {
        $query->where('status', $status);
    }
    
    $visitors = $query->get();

    return view('manager.visitorlist', compact('visitors'));
}


public function edit($id)
    {
        // Find the visitor by ID
        $visitor = Visitor::findOrFail($id);

        // Return the view with the visitor data
        return view('user.edit-visitor', compact('visitor'));
    }

    public function update(Request $request, $id)
    {
        if($request->type == 'visitor'){

            $isVisitor = true; 
        }
        else{
            $isVisitor = false;
        }
        
        // dd($request->all());
        $validatedData = $request->validate([
            'resident_name' => 'required|string|max:255',
            'type' => 'required|in:visitor,guest', 
            'visitor_name' => $isVisitor ? 'required|string|max:255': '', 
            'visitor_relation' => $isVisitor ? 'required|string|max:255' : '',
            'visitor_contact' => $isVisitor ? 'required' : '',
            'visitor_cnic' => $isVisitor ? 'required' : '',
            'visit_date' => $isVisitor ? 'required' : '',
            'guest_name' => !$isVisitor ? 'required|string|max:255': '', 
            'guest_relation' => !$isVisitor ? 'required|string|max:255' : '',
            'guest_contact' => !$isVisitor ? 'required' : '',
            'guest_cnic' => !$isVisitor ? 'required' : '',
            'guest_stay_date' => !$isVisitor ? 'required' : '',
            'stay_duration_guest' => $isVisitor ? 'nullable|integer' : 'nullable|integer|min:1|max:10',
            'amount' => $isVisitor ? 'nullable|numeric' : 'required|numeric|min:0',
            'visit_time_start' => $isVisitor ? 'required|date_format:H:i' : 'nullable|date_format:H:i',
            'visit_time_end' => $isVisitor ? 'required|date_format:H:i' : 'nullable|date_format:H:i', 
        ]);

        $visitor = Visitor::findOrFail($id)->update([
            'resident_name' => $validatedData['resident_name'],
            'type' =>  $validatedData['type'],
            'name' => $isVisitor ? $validatedData['visitor_name'] : $validatedData['guest_name'], 
            'relation' => $isVisitor ? $validatedData['visitor_relation'] : $validatedData['guest_relation'],
            'contact' => $isVisitor ? $validatedData['visitor_contact'] : $validatedData['guest_contact'],
            'cnic' => $isVisitor ? $validatedData['visitor_cnic'] : $validatedData['guest_cnic'],
            'stay_duration' => $isVisitor ? null : $validatedData['stay_duration_guest'], 
            'amount' => $isVisitor ? null : $validatedData['amount'],
            'date' => $isVisitor ? $validatedData['visit_date'] : $validatedData['guest_stay_date'], 
            'start_time' => $isVisitor ? $validatedData['visit_time_start'] : null,
            'end_time' => $isVisitor ? $validatedData['visit_time_end'] : null,
        ]);
        

        return redirect()->route('visitor.index')->with('success', 'Visitor updated successfully!');
    }
    public function show($id)
    {
        $visitor = Visitor::findOrFail($id);
        return view('user.visitor-detail', compact('visitor'));
    }
    public function showmanager($id)
{
    // Fetch the visitor record by ID
    $visitor = Visitor::findOrFail($id);

    // Check if the user is a manager
  
        return view('manager.visitorapp', compact('visitor'));
    

  }
   public function takeAction(Request $request, $id)
    {
        
        // Validate the incoming data for action
        $validated = $request->validate([
            'status' => 'required|in:approved,disapproved,pending',
            'remarks' => 'nullable|string',
            'app_date' => 'nullable|date',
        ]);
        
        
        // Fetch the visitor record by ID
        $visitor = Visitor::findOrFail($id);
        
        // Only allow the manager to take action
        if (auth()->user()->hasRole('manager')) {
            // Update the fields for approval, remarks, and date
            
            // dd('kuch nhi');
            (
            $visitor->update([
                'status' => $request->status ?: 'pending',
                'remarks' => $request->remarks,
                'app_date' => $request->app_date,
            ]));
            // dd($visitor);
    
            return redirect()->route('visitor.index12')->with('success', 'Visitor action updated successfully');
        }
    
        // If the user doesn't have the manager role, redirect with error
        return redirect()->route('visitor.index')->with('error', 'Unauthorized');
    }
    public function managershow($id)
    {
        $visitor = Visitor::findOrFail($id);
        return view('manager.visitordetail', compact('visitor'));
    }
    public function manageredit($id)
    {
        // Find the visitor by ID
        $visitor = Visitor::findOrFail($id);

        // Return the view with the visitor data
        return view('manager.editvisitor', compact('visitor'));
    }
    // In your VisitorController.php
public function managerupdate(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'status' => 'required|string',
        'remarks' => 'nullable|string',
        'app_date' => 'required|date',
    ]);

    // Find the visitor record by ID
    $visitor = Visitor::findOrFail($id);

    // Update the visitor record with the new values
    $visitor->update([
        'status' => $request->status,
        'remarks' => $request->remarks,
        'app_date' => $request->app_date,
    ]);

    // Redirect to the visitor list or show success message
    return redirect()->route('visitor.index')->with('success', 'Visitor information updated successfully!');
}




}
