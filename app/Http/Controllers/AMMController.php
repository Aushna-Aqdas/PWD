<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\BuildingPayment;
use Illuminate\Support\Facades\Validator;
use App\Models\Building;
use App\Models\BuildingFactor;
use App\Models\BuildingSubCategories;
use App\Models\BuildingCategories;
use App\Models\BuildingTiers;
use App\Models\BuildingApproval;
use App\Models\BuildingApprovalLog;
 
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AMMController extends Controller
{
    public function cat_index()

    {
        $categories = BuildingCategories::whereNull('deleted_at')
            ->with('tier')
            ->orderBy('tier_id', 'asc')
            ->get();

        $tiers = BuildingTiers::orderBy('display_order')->get();

        return view('Director.categories', compact('categories', 'tiers'));
    }

    public function cat_store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            'tier' => 'required|exists:building_tiers,tier_code',
        ]);

        $categoryName = trim($request->input('category'));
        $tierCode = $request->input('tier');


        // Map tier to tier_id
        $tierData = BuildingTiers::where('tier_code', $tierCode)->first();
        $inserted = false;

        DB::beginTransaction();
        try {
            $category = BuildingCategories::whereRaw('LOWER(name) = ?', [strtolower($categoryName)])
                ->withTrashed()
                ->first();

            if ($category && $category->deleted_at) {
                // Restore with tier info
                $category->update([
                    'deleted_at' => null,
                    'tier_id' => $tierData['id'],
                    'updated_at' => now()
                ]);
                $inserted = true;
            } elseif (!$category) {
                //Insert new with tier info
                BuildingCategories::create([
                    'name' => $categoryName,
                    'tier_id' => $tierData['id'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $inserted = true;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to insert or restore category', ['error' => $e->getMessage(), 'category' => $categoryName]);
            return redirect()->back()->with('error', 'Failed to save category. Please try again.');
        }

        $message = $inserted ? 'Category saved successfully!' : 'Category already exists.';
        return redirect()->back()->with('success', $message);
    }

    public function cat_destroy($id)
    {
        DB::beginTransaction();
        try {
            $category = BuildingCategories::where('id', $id)->whereNull('deleted_at')->first();
            if (!$category) {
                return redirect()->back()->with('error', 'Category not found.');
            }
            BuildingSubCategories::where('category_id', $id)->delete();

            $category->delete();

            \Log::info('Category and subcategories deleted: ' . $category->name);
            DB::commit();

            return redirect()->back()->with('success', 'Category deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to delete category', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to delete category. Please try again.');
        }
    }

    public function subcat_index()
    {
        $categories = BuildingCategories::whereNull('deleted_at')
            ->orderBy('tier_id')
            ->get();

        $subcategories = BuildingSubCategories::with('category.tier')
            ->whereNull('deleted_at')
            ->get()
            ->groupBy('category.name');

        return view('Director.subCategories', compact('categories', 'subcategories'));
    }

    public function subcat_store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:building_categories,id',
            'subcategories' => 'required|array',
            'subcategories.*.name' => 'required|string|max:255',
            'subcategories.*.standard' => 'nullable|string',
            'subcategories.*.initial_fine' => 'nullable|numeric|min:0',
            'subcategories.*.improv_fine' => 'nullable|numeric|min:0',
            'subcategories.*.extra_fine' => 'nullable|numeric|min:0',
            'subcategories.*.resolution_time' => 'required|integer|min:0',
        ]);

        $categoryId = $request->input('category_id');
        $subcats = $request->input('subcategories', []);
        $insertedCount = 0;

        // Get tier_id from category
        $category = BuildingCategories::find($categoryId);
        $tierId = $category ? $category->tier_id : null;

        DB::beginTransaction();
        try {
            foreach ($subcats as $sub) {
                $name = trim($sub['name']);
                $initialFine = isset($sub['initial_fine']) ? $sub['initial_fine'] : null;
                $improvFine = isset($sub['improv_fine']) ? $sub['improv_fine'] : null;
                $extraFine = isset($sub['extra_fine']) ? $sub['extra_fine'] : null;
                $resolutionTime = $sub['resolution_time'];

                $existing = BuildingSubCategories::where('category_id', $categoryId)
                    ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                    ->withTrashed()
                    ->first();

                if ($existing && $existing->deleted_at) {
                    // Restore with tier_id
                    $existing->update([
                        'initial_fine' => $initialFine,
                        'improv_fine' => $improvFine,
                        'extra_fine' => $extraFine,
                        'resolution_time' => $resolutionTime,
                        'tier_id' => $tierId,
                        'deleted_at' => null,
                        'updated_at' => now()
                    ]);
                    $insertedCount++;
                } elseif (!$existing) {
                    //  Insert with tier_id
                    BuildingSubCategories::create([
                        'category_id' => $categoryId,
                        'name' => $name,
                        'standard' => $sub['standard'] ?? null,
                        'tier_id' => $tierId,
                        'initial_fine' => $initialFine,
                        'improv_fine' => $improvFine,
                        'extra_fine' => $extraFine,
                        'resolution_time' => $resolutionTime,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $insertedCount++;
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to insert or restore subcategories', ['error' => $e->getMessage(), 'subcategories' => $subcats]);
            return redirect()->back()->with('error', 'Failed to save subcategories. Please try again.');
        }

        $message = $insertedCount > 0 ? "$insertedCount subcategories saved successfully!" : 'No new subcategories were added.';
        return redirect()->back()->with('success', $message);
    }

    public function subcat_destroy($id)
    {
        DB::beginTransaction();
        try {
            $subcategory = BuildingSubCategories::where('id', $id)->whereNull('deleted_at')->first();

            if (!$subcategory) {
                \Log::warning('Subcategory not found: ' . $id);
                return redirect()->back()->with('error', 'Subcategory not found.');
            }

            $subcategory->delete();
            $subcategory->refresh();

            DB::commit();
            return redirect()->back()->with('success', 'Subcategory deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to delete subcategory: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete subcategory: ' . $e->getMessage());
        }
    }

    public function subcat_update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'standard' => 'nullable|string',
            'initial_fine' => 'nullable|numeric|min:0',
            'improv_fine' => 'nullable|numeric|min:0',
            'extra_fine' => 'nullable|numeric|min:0',
            'resolution_time' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $subcategory = BuildingSubCategories::where('id', $id)->whereNull('deleted_at')->first();
            if (!$subcategory) {
                return redirect()->back()->with('error', 'Subcategory not found.');
            }
            $subcategory->update([
                'name' => trim($request->name),
                'standard' => $request->standard,
                'initial_fine' => $request->initial_fine,
                'improv_fine' => $request->improv_fine,
                'extra_fine' => $request->extra_fine,
                'resolution_time' => $request->resolution_time,
                'updated_at' => now()
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'Subcategory updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update subcategory: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update subcategory.');
        }
    }
    public function dashboard(Request $request)
    {
        $totalBuildings = Building::count();
        $totalFactors = BuildingFactor::count();
        $totalAssessments = DB::table('building_factors')
            ->whereNotNull('building_id')
            ->distinct('building_id')
            ->count('building_id');
        $complianceStats = DB::table('building_factors')
            ->select('assessment', DB::raw('count(*) as count'))
            ->groupBy('assessment')
            ->get();
        $buildingTypeStats = DB::table('buildings')
            ->leftJoin('building_factors', 'buildings.id', '=', 'building_factors.building_id')
            ->select(
                'buildings.buildingtype',
                DB::raw('COUNT(DISTINCT buildings.id) as count'),
                DB::raw('COUNT(building_factors.id) as violations')
            )
            ->groupBy('buildings.buildingtype')
            ->get();
        $allBuildings = Building::withCount('factors')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        $allBuildingsData = Building::withCount('factors')
            ->get();

        $districtStats = DB::table('buildings')
            ->join('bdistricts', 'buildings.buildingcity', '=', 'bdistricts.id')
            ->leftJoin('building_factors', 'buildings.id', '=', 'building_factors.building_id')
            ->select(
                'bdistricts.id',
                'bdistricts.name as district_name',
                DB::raw('COUNT(DISTINCT buildings.id) as count'),
                DB::raw('COUNT(building_factors.id) as violations')
            )
            ->groupBy('bdistricts.id', 'bdistricts.name')
            ->get();

        // 10. GIS Data (for map)
        $mapData = Building::select('id', 'buildingname', 'latitude', 'longitude')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();
        $approvedCases = \App\Models\BuildingApproval::whereIn('status', [
            'certificate_approved',
            'challan_approved'
        ])->count();

        $rejectedCases = \App\Models\BuildingApproval::where('status', 'rejected_re_inspection')
            ->count();

        $pendingCases = \App\Models\BuildingApproval::where('status', 'pending')
            ->count();
        $reportGeneratedCases = \App\Models\BuildingApproval::where('status', 'report_generated')
            ->count();
        return view('Director.ammdashboard', compact(
            'totalBuildings',
            'totalFactors',
            'totalAssessments',
            'complianceStats',
            'buildingTypeStats',
            'districtStats',
            'mapData',
            'allBuildings',
            'allBuildingsData',
            'approvedCases',
            'rejectedCases',
            'pendingCases',
            'reportGeneratedCases'
        ));
    }
    // ============================================
    // DIRECTOR: APPROVED CASES LIST
    // ============================================
    public function approvedCases()
    {
        $approvals = BuildingApproval::with(['building', 'approver'])
            ->whereIn('status', ['certificate_approved', 'challan_approved'])
            ->orderBy('approved_at', 'desc')
            ->paginate(20);

        // Counter stats
        $certificateApprovedCount = BuildingApproval::where('status', 'certificate_approved')->count();
        $challanApprovedCount     = BuildingApproval::where('status', 'challan_approved')->count();
        $totalApprovedCount       = $certificateApprovedCount + $challanApprovedCount;

        return view('Director.approvedCases', compact(
            'approvals',
            'certificateApprovedCount',
            'challanApprovedCount',
            'totalApprovedCount'
        ));
    }
    // ============================================
    // DIRECTOR: REJECTED CASES LIST
    // ============================================
    public function rejectedCases()
    {
        $approvals = BuildingApproval::with(['building', 'approver'])
            ->where('status', 'rejected_re_inspection')
            ->orderBy('re_inspection_requested_at', 'desc')
            ->paginate(20);

        // Counter stats
        $totalRejectedCount = BuildingApproval::where('status', 'rejected_re_inspection')->count();

        // Round-wise breakdown 
        $roundWiseBreakdown = BuildingApproval::where('status', 'rejected_re_inspection')
            ->select('approval_round', \DB::raw('count(*) as total'))
            ->groupBy('approval_round')
            ->orderBy('approval_round')
            ->get();

        return view('Director.rejectedCases', compact(
            'approvals',
            'totalRejectedCount',
            'roundWiseBreakdown'
        ));
    }
    public function pendingApprovals()
    {
        $approvals = BuildingApproval::with(['building', 'approver'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        // Counter stats
        $certificateCount  = BuildingApproval::pending()->certificate()->count();
        $challanCount      = BuildingApproval::pending()->challan()->count();
        $reInspectionCount = BuildingApproval::reInspection()->count();

        return view('Director.pendingApprovals', compact(
            'approvals',
            'certificateCount',
            'challanCount',
            'reInspectionCount'
        ));
    }
    public function caseDetails($id)
    {
        $approval = BuildingApproval::with([
            'building.factors',
            'logs.performer',
            'approver'
        ])->findOrFail($id);

        $building = $approval->building;
        $liveTierStatus = $this->checkTierCompliance($building->id);

        // Live tier check (for breakdown display)
        $tierStatus = [
            'tier1_compliant' => $liveTierStatus['tier1_compliant'],
            'tier2_compliant' => $liveTierStatus['tier2_compliant'],
            'tier1_missing'   => $liveTierStatus['tier1_missing'],
            'tier2_missing'   => $liveTierStatus['tier2_missing'],
            'tier1_total'     => $liveTierStatus['tier1_total'],
            'tier2_total'     => $liveTierStatus['tier2_total'],
            'tier1_completed' => $liveTierStatus['tier1_completed'],
            'tier2_completed' => $liveTierStatus['tier2_completed'],
            'eligible_for_certificate' => $liveTierStatus['eligible_for_certificate'],
        ];
        // Split factors
        $compliantFactors = $building->factors
            ->filter(fn($f) => in_array($f->assessment, ['Yes', 'yes', 'Compliant']));

        $nonCompliantFactors = $building->factors
            ->filter(fn($f) => in_array($f->assessment, ['No', 'no', 'Needs Improvement', 'Non-Compliant']));

        $totalFine = $nonCompliantFactors->sum('fine');

        $factorsWithTime = [];
        foreach ($nonCompliantFactors as $factor) {
            $subcategory = BuildingSubCategories::where('name', $factor->factor)->first();
            $factorsWithTime[] = [
                'factor'          => $factor,
                'resolution_time' => $subcategory->resolution_time ?? 0,
            ];
        }

        return view('Director.caseDetails', compact(
            'approval',
            'building',
            'tierStatus',
            'compliantFactors',
            'nonCompliantFactors',
            'factorsWithTime',
            'totalFine'
        ));
    }
    public function generatedReports()
    {
        $reports = BuildingApproval::with('building')
            ->where('status', 'report_generated')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalReports = BuildingApproval::where('status', 'report_generated')->count();

        return view('Director.reportsList', compact('reports', 'totalReports'));
    }
    public function viewReport($id)
    {
        $approval = BuildingApproval::with(['building.factors'])->findOrFail($id);

        if ($approval->status !== 'report_generated') {
            return redirect()->route('director.amm.case-details', $approval->id);
        }

        $building = $approval->building;

        $nonCompliantFactors = $building->factors
            ->filter(fn($f) => in_array($f->assessment, ['No', 'no', 'Needs Improvement', 'Non-Compliant']));

        return view('Director.viewReport', compact('approval', 'building', 'nonCompliantFactors'));
    }
    // ============================================
    // DIRECTOR: APPROVE CERTIFICATE
    // ============================================
    public function approveCertificate(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $approval = BuildingApproval::with('building')->findOrFail($id);

            // Safety checks
            if ($approval->status !== 'pending') {
                return back()->with('error', 'This case is already processed.');
            }
            if ($approval->approval_type !== 'certificate') {
                return back()->with('error', 'This case is not eligible for certificate approval.');
            }

            $building = $approval->building;
            $oldStatus = $approval->status;

            // Generate certificate number & update building
            $certificateNumber = $this->generateCertificateNumber();
            $building->update([
                'certificate_number'      => $certificateNumber,
                'certificate_issued_at'   => now(),
                'certificate_expiry_date' => now()->addYear(),
            ]);

            // Update approval record
            $approval->update([
                'status'           => 'certificate_approved',
                'approved_by'      => Auth::id(),
                'approved_at'      => now(),
                'director_remarks' => $request->remarks,
            ]);

            // Log entry
            BuildingApprovalLog::create([
                'building_id'     => $building->id,
                'approval_id'     => $approval->id,
                'action'          => 'approved_certificate',
                'performed_by'    => Auth::id(),
                'previous_status' => $oldStatus,
                'new_status'      => 'certificate_approved',
                'remarks'         => $request->remarks ?: 'Certificate approved by Director',
            ]);

            DB::commit();

            return redirect()
                ->route('director.amm.pending-approvals')
                ->with('success', "Certificate {$certificateNumber} approved successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Certificate approval failed', ['approval_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Failed to approve certificate: ' . $e->getMessage());
        }
    }
    // ============================================
    // DIRECTOR: APPROVE CHALLAN
    // ============================================
    public function approveChallan(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $approval = BuildingApproval::findOrFail($id);

            if ($approval->status !== 'pending') {
                return back()->with('error', 'This case is already processed.');
            }
            if ($approval->approval_type !== 'challan') {
                return back()->with('error', 'This case is not a challan case.');
            }

            $oldStatus = $approval->status;

            $approval->update([
                'status'           => 'challan_approved',
                'approved_by'      => Auth::id(),
                'approved_at'      => now(),
                'director_remarks' => $request->remarks,
            ]);

            BuildingApprovalLog::create([
                'building_id'     => $approval->building_id,
                'approval_id'     => $approval->id,
                'action'          => 'approved_challan',
                'performed_by'    => Auth::id(),
                'previous_status' => $oldStatus,
                'new_status'      => 'challan_approved',
                'remarks'         => $request->remarks ?: 'Challan approved by Director',
            ]);

            DB::commit();

            return redirect()
                ->route('director.amm.pending-approvals')
                ->with('success', 'Challan approved! Owner can now pay.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Challan approval failed', ['approval_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Failed to approve challan.');
        }
    }
    // ============================================
    // DIRECTOR: REJECT (SEND FOR RE-INSPECTION)
    // ============================================
    public function rejectCase(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ], [
            'rejection_reason.required' => 'Rejection reason is required.',
            'rejection_reason.min'      => 'Please provide a detailed reason (min 10 characters).',
        ]);

        DB::beginTransaction();
        try {
            $approval = BuildingApproval::findOrFail($id);

            if ($approval->status !== 'pending') {
                return back()->with('error', 'This case is already processed.');
            }

            $oldStatus = $approval->status;

            $approval->update([
                'status'                     => 'rejected_re_inspection',
                'approved_by'                => Auth::id(),
                'approved_at'                => now(),
                'rejection_reason'           => $request->rejection_reason,
                're_inspection_requested_at' => now(),
            ]);

            BuildingApprovalLog::create([
                'building_id'     => $approval->building_id,
                'approval_id'     => $approval->id,
                'action'          => 'rejected_re_inspection',
                'performed_by'    => Auth::id(),
                'previous_status' => $oldStatus,
                'new_status'      => 'rejected_re_inspection',
                'remarks'         => $request->rejection_reason,
            ]);

            DB::commit();

            return redirect()
                ->route('director.amm.pending-approvals')
                ->with('success', 'Case sent back to inspector for re-inspection.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Rejection failed', ['approval_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Failed to reject case.');
        }
    }
    private function checkTierCompliance($buildingId)
    {
        // Step 1: Get all factors for this building
        $factors = BuildingFactor::where('building_id', $buildingId)
            ->whereIn('assessment', ['Yes', 'No', 'Needs Improvement'])
            ->get();

        // Step 2: Get ONLY mandatory tiers from building_tiers
        $mandatoryTiers = BuildingTiers::where('is_mandatory', 1)
            ->orderBy('display_order')
            ->get();

        $tierResults = [];
        $missingFactors = [];
        $allMandatoryCompliant = true;

        // Step 3: Loop through ONLY mandatory tiers
        foreach ($mandatoryTiers as $tier) {
            // Step 4: Get categories for this tier
            $categories = BuildingCategories::where('tier_id', $tier->id)
                ->whereNull('deleted_at')
                ->get();

            $tierCompliant = true;
            $tierMissing = [];

            // Step 5: Loop through categories
            foreach ($categories as $category) {
                // Step 6: Get subcategories for this category
                $subcategories = BuildingSubCategories::where('category_id', $category->id)
                    ->where('tier_id', $tier->id)
                    ->whereNull('deleted_at')
                    ->get();

                // Step 7: Check each subcategory in building_factors
                foreach ($subcategories as $subcategory) {
                    $factor = $factors->firstWhere('factor', $subcategory->name);

                    if (!$factor || !in_array($factor->assessment, ['Yes', 'Compliant'])) {
                        $tierCompliant = false;
                        $tierMissing[] = $subcategory->name;
                        $missingFactors[] = $subcategory->name;
                    }
                }
            }

            // Step 8: Store results
            $tierKey = 'tier' . $tier->id . '_compliant';
            $tierMissingKey = 'tier' . $tier->id . '_missing';

            $tierResults[$tierKey] = $tierCompliant;
            $tierResults[$tierMissingKey] = $tierMissing;
            $tierResults['tier' . $tier->id . '_total'] = $this->countSubcategoriesForTier($tier->id);
            $tierResults['tier' . $tier->id . '_completed'] = $this->countSubcategoriesForTier($tier->id) - count($tierMissing);

            if (!$tierCompliant) {
                $allMandatoryCompliant = false;
            }
        }

        // Step 9:  Return only mandatory tier results
        return [
            'eligible_for_certificate' => $allMandatoryCompliant,
            'tier1_compliant' => $tierResults['tier1_compliant'] ?? false,
            'tier2_compliant' => $tierResults['tier2_compliant'] ?? false,
            'tier1_missing' => $tierResults['tier1_missing'] ?? [],
            'tier2_missing' => $tierResults['tier2_missing'] ?? [],
            'tier1_total' => $tierResults['tier1_total'] ?? 0,
            'tier2_total' => $tierResults['tier2_total'] ?? 0,
            'tier1_completed' => $tierResults['tier1_completed'] ?? 0,
            'tier2_completed' => $tierResults['tier2_completed'] ?? 0,
            'missing_factors' => $missingFactors
        ];
    }

    // Helper method to count subcategories for a tier
    private function countSubcategoriesForTier($tierId)
    {
        $categories = BuildingCategories::where('tier_id', $tierId)
            ->whereNull('deleted_at')
            ->pluck('id');

        return BuildingSubCategories::whereIn('category_id', $categories)
            ->where('tier_id', $tierId)
            ->whereNull('deleted_at')
            ->count();
    }

    // ============================================
    // CERTIFICATE NUMBER GENERATOR
    // ============================================

    private function generateCertificateNumber()
    {
        $year = date('Y');

        $count = Building::where('certificate_number', 'LIKE', "ACC-{$year}-%")
            ->count();

        $serial = str_pad($count + 1, 5, '0', STR_PAD_LEFT);

        return "ACC-{$year}-{$serial}";
    }
    public function showCertificate($buildingId)
    {
        $building = Building::with('factors')->findOrFail($buildingId);

        // Director approval check
        $latestApproval = $building->latestApproval;

        if (!$latestApproval || $latestApproval->status !== 'certificate_approved') {
            return redirect()
                ->route('challan.show', $buildingId)
                ->with('error', 'Certificate not yet approved by Director.');
        }

        return view('accessibility-certificate', [
            'building'    => $building,
            'certificate' => [
                'number'      => $building->certificate_number,
                'issued_at'   => $building->certificate_issued_at,
                'expiry_date' => $building->certificate_expiry_date,
            ],
        ]);
    }
    public function showChallan($id)
    {
        $building = Building::with(['factors', 'latestApproval'])->findOrFail($id);

        // Director approval check
        $latestApproval = $building->latestApproval;
        if (!$latestApproval || $latestApproval->status !== 'challan_approved') {
            abort(403, 'Challan not yet approved by Director.');
        }
        // Check tier status
        $tierStatus = $this->checkTierCompliance($id);

        // Set first_viewed_at if not already set
        if (!$building->first_viewed_at) {
            $building->first_viewed_at = now();
            $building->save();
        }

        // Get non-compliant factors
        $factors = BuildingFactor::where('building_id', $id)
            ->whereIn('assessment', ['No', 'Needs Improvement', 'Non-Compliant'])
            ->get();

        $totalFine = $factors->sum('fine');

        // Get resolution times
        $factorsWithTime = [];
        foreach ($factors as $factor) {
            $subcategory = BuildingSubCategories::where('name', $factor->factor)->first();
            $factorsWithTime[] = [
                'factor' => $factor,
                'resolution_time' => $subcategory ? $subcategory->resolution_time : 0
            ];
        }

        return view('challan', compact(
            'building',
            'factorsWithTime',
            'totalFine',
            'tierStatus'
        ));
    }

    public function updatePicture(Request $request)
    {
        $request->validate([
            'factor_id' => 'required|exists:building_factors,id',
            'updatedpicture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0'
        ]);

        try {
            $factor = BuildingFactor::findOrFail($request->factor_id);

            // Delete old updated picture if exists
            if ($factor->updatedpicture && file_exists(public_path('assets/buildingassessment/updatedpictures/' . $factor->updatedpicture))) {
                unlink(public_path('assets/buildingassessment/updatedpictures/' . $factor->updatedpicture));
            }

            // Upload new picture
            $image = $request->file('updatedpicture');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $uploadPath = public_path('assets/buildingassessment/updatedpictures');

            // Create directory if it doesn't exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $imagePath = $uploadPath . '/' . $imageName;
            $image->move($uploadPath, $imageName);

            // Add watermark with address if coordinates are provided
            if ($request->has('latitude') && $request->has('longitude')) {
                $address = $this->getAddressFromCoordinates($request->latitude, $request->longitude);

                $watermarkSuccess = $this->addAddressWatermark(
                    $imagePath,
                    $address,
                    $request->latitude,
                    $request->longitude,
                    $request->accuracy ?? null
                );

                if (!$watermarkSuccess) {
                    \Log::warning('Watermark failed for image: ' . $imageName);
                }
            }

            // Update factor record
            $factor->updatedpicture = $imageName;

            // Store coordinates and address in database
            if ($request->has('latitude') && $request->has('longitude')) {
                $factor->upload_latitude = $request->latitude;
                $factor->upload_longitude = $request->longitude;
                $factor->upload_accuracy = $request->accuracy;
                $factor->upload_timestamp = now();
                $factor->upload_address = $address ?? null;
            }

            $factor->save();

            return response()->json([
                'success' => true,
                'message' => 'Picture updated successfully with GPS location and address',
                'data' => [
                    'image' => $imageName,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'address' => $address
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Image upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function getAddressFromCoordinates($latitude, $longitude)
    {
        try {
            // IMPORTANT: Added accept-language=en for ENGLISH addresses
            $url = "https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat={$latitude}&lon={$longitude}&accept-language=en&addressdetails=1";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERAGENT, 'BuildingAssessmentApp/1.0');
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept-Language: en'
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200 || !$response) {
                \Log::warning('Nominatim API failed', ['http_code' => $httpCode]);
                return null;
            }

            $data = json_decode($response, true);

            if (isset($data['address'])) {
                $address = $data['address'];

                // Build human-readable ENGLISH address
                $addressParts = [];

                // Prioritize English address components
                if (isset($address['road']))
                    $addressParts[] = $address['road'];
                if (isset($address['house_number']))
                    $addressParts[] = $address['house_number'];
                if (isset($address['neighbourhood']))
                    $addressParts[] = $address['neighbourhood'];
                if (isset($address['suburb']))
                    $addressParts[] = $address['suburb'];
                if (isset($address['city']))
                    $addressParts[] = $address['city'];
                if (isset($address['town']))
                    $addressParts[] = $address['town'];
                if (isset($address['county']))
                    $addressParts[] = $address['county'];
                if (isset($address['state']))
                    $addressParts[] = $address['state'];
                if (isset($address['country']))
                    $addressParts[] = $address['country'];

                $fullAddress = implode(', ', array_filter($addressParts));

                // Fallback to display_name if components are empty
                if (empty($fullAddress) && isset($data['display_name'])) {
                    $fullAddress = $data['display_name'];
                }

                return $fullAddress;
            }

            return null;
        } catch (\Exception $e) {
            \Log::error('Address lookup error: ' . $e->getMessage());
            return null;
        }
    }

    private function addAddressWatermark($imagePath, $address, $latitude, $longitude, $accuracy = null)
    {
        try {
            // Check if GD extension is loaded
            if (!extension_loaded('gd')) {
                \Log::error('GD extension not loaded');
                return false;
            }

            // Get image info
            $imageInfo = @getimagesize($imagePath);
            if (!$imageInfo) {
                \Log::error('Failed to get image size');
                return false;
            }

            $imageType = $imageInfo[2];

            // Create image resource based on type
            switch ($imageType) {
                case IMAGETYPE_JPEG:
                    $image = @imagecreatefromjpeg($imagePath);
                    break;
                case IMAGETYPE_PNG:
                    $image = @imagecreatefrompng($imagePath);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                    break;
                case IMAGETYPE_GIF:
                    $image = @imagecreatefromgif($imagePath);
                    break;
                default:
                    \Log::error('Unsupported image type: ' . $imageType);
                    return false;
            }

            if (!$image) {
                \Log::error('Failed to create image resource');
                return false;
            }

            // Get image dimensions
            $width = imagesx($image);
            $height = imagesy($image);

            // Prepare watermark text
            $timestamp = date('Y-m-d H:i:s');
            $locationText = $address ?: sprintf("GPS: %.6f, %.6f", $latitude, $longitude);
            $accuracyText = $accuracy ? sprintf("Accuracy: ±%.0fm", $accuracy) : "";

            // Create colors
            $bgColor = imagecolorallocatealpha($image, 0, 0, 0, 40); // Black with transparency
            $textColor = imagecolorallocate($image, 255, 255, 255); // White text
            $borderColor = imagecolorallocate($image, 16, 185, 129); // Green border

            // Calculate text box dimensions
            $font = 3; // Using font 3 for better readability with longer addresses
            $fontHeight = imagefontheight($font);
            $fontWidth = imagefontwidth($font);
            $padding = 8;
            $lineSpacing = 3;

            // Split address into lines if too long
            $maxLineLength = 40; // characters per line
            $addressLines = [];
            if ($address && strlen($address) > $maxLineLength) {
                $words = explode(' ', $address);
                $currentLine = '';

                foreach ($words as $word) {
                    if (strlen($currentLine . $word) > $maxLineLength) {
                        if ($currentLine) {
                            $addressLines[] = trim($currentLine);
                            $currentLine = $word . ' ';
                        } else {
                            $addressLines[] = $word;
                            $currentLine = '';
                        }
                    } else {
                        $currentLine .= $word . ' ';
                    }
                }
                if ($currentLine) {
                    $addressLines[] = trim($currentLine);
                }
            } else {
                $addressLines = [$address ?: ''];
            }

            // Calculate total lines and box height
            $totalLines = 2 + count($addressLines) + ($accuracy ? 1 : 0);
            $boxHeight = ($totalLines * $fontHeight) + (($totalLines - 1) * $lineSpacing) + (2 * $padding);

            // Draw green border at bottom
            imagefilledrectangle(
                $image,
                0,
                $height - $boxHeight - 3,
                $width,
                $height - $boxHeight,
                $borderColor
            );

            // Draw semi-transparent background
            imagefilledrectangle(
                $image,
                0,
                $height - $boxHeight,
                $width,
                $height,
                $bgColor
            );

            // Calculate starting Y position
            $yPosition = $height - $boxHeight + $padding;

            // Add timestamp
            imagestring($image, $font, $padding, $yPosition, "Date: " . $timestamp, $textColor);
            $yPosition += $fontHeight + $lineSpacing;

            // Add address lines
            foreach ($addressLines as $line) {
                imagestring($image, $font, $padding, $yPosition, $line, $textColor);
                $yPosition += $fontHeight + $lineSpacing;
            }

            // Add accuracy if available
            if ($accuracy) {
                imagestring($image, $font, $padding, $yPosition, $accuracyText, $textColor);
            }

            // Save watermarked image
            $saveSuccess = false;
            switch ($imageType) {
                case IMAGETYPE_JPEG:
                    $saveSuccess = imagejpeg($image, $imagePath, 95);
                    break;
                case IMAGETYPE_PNG:
                    $saveSuccess = imagepng($image, $imagePath, 9);
                    break;
                case IMAGETYPE_GIF:
                    $saveSuccess = imagegif($image, $imagePath);
                    break;
            }

            // Free memory
            imagedestroy($image);

            return $saveSuccess;
        } catch (\Exception $e) {
            \Log::error('Address watermark error: ' . $e->getMessage());
            return false;
        }
    }

    public function showPayment($id)
    {
        $building = Building::with('factors')->findOrFail($id);
        $totalFine = $building->factors->sum('fine');

        // Check if payment already exists
        $existingPayment = BuildingPayment::where('building_id', $id)
            ->where('status', 'PAID')
            ->first();

        return view('payment', compact('building', 'totalFine', 'existingPayment'));
    }

    public function processPayment(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'consumer_number' => ['required', 'regex:/^[0-9]+$/u', 'size:19'],
            'payment_method' => 'required|in:bank,online,mobile_banking',
            'amount' => 'required|numeric|min:1'
        ], [
            'consumer_number.required' => 'Consumer Number is required',
            'consumer_number.size' => 'Consumer Number must be exactly 19 digits',
            'consumer_number.regex' => 'Consumer Number must contain only numbers',
            'payment_method.required' => 'Please select a payment method',
            'amount.required' => 'Payment amount is required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $building = Building::findOrFail($id);
            $totalFine = $building->factors->sum('fine');

            // Generate unique challan number
            $challanNo = 'CH-' . $building->id . '-' . date('YmdHis');

            // Create payment record with 2-minute timeout
            $payment = BuildingPayment::create([
                'building_id' => $building->id,
                'referencenumber' => $request->consumer_number,
                'vouchernumber' => $challanNo,
                'status' => 'PENDING',
                'payment_timeout' => now()->addMinutes(2),
                'payment_expired' => false,
                'amountPaid' => $request->amount,
                'payment_method' => $request->payment_method,
                'paidDate' => now()->format('Y-m-d'),
                'paidTime' => now()->format('H:i:s')
            ]);

            // Here you would integrate with actual payment gateway
            // For now, we'll simulate successful payment
            $paymentGatewayResponse = $this->simulatePaymentGateway($payment);

            if ($paymentGatewayResponse['success']) {
                // Update payment status to PAID
                $payment->update([
                    'status' => 'PAID',
                    'bankCode' => $paymentGatewayResponse['bank_code'],
                    'payment_details' => $paymentGatewayResponse
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment processed successfully',
                    'payment' => [
                        'challan_no' => $challanNo,
                        'amount_paid' => number_format($request->amount, 2),
                        'payment_date' => now()->format('F j, Y'),
                        'payment_time' => now()->format('g:i A'),
                        'consumer_number' => $request->consumer_number,
                        'transaction_id' => $paymentGatewayResponse['transaction_id'],
                        'timeout_at' => $payment->payment_timeout->format('g:i A')
                    ]
                ]);
            } else {
                $payment->update(['status' => 'FAILED']);

                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed: ' . $paymentGatewayResponse['message']
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Payment processing error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed. Please try again.'
            ], 500);
        }
    }

    public function paymentLogin(Request $request)
    {
        Log::info('Payment gateway login attempt', ['request' => $request->all()]);

        // Validate the request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            Log::warning('Payment login validation failed', ['errors' => $validator->errors()]);
            return response()->json(['error' => $validator->errors()], 422);
        }

        // Get user record
        $user = User::where('email', $request->input('email'))->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            Log::warning('Payment gateway incorrect credentials', ['email' => $request->input('email')]);
            return response()->json([
                'error' => 'Incorrect Credentials!'
            ], 401);
        }

        Log::info('Payment gateway logged in successfully', ['user_id' => $user->id]);

        // Create token that expires in 10 minutes
        $tokenResult = $user->createToken('payment-gateway-token', ['*'], now()->addMinutes(10));

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'token' => $tokenResult->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => now()->addMinutes(10)->toDateTimeString()
        ]);
    }

    public function paymentIntimation(Request $request)
    {
        // Get authenticated user
        $user = $request->user();

        Log::info('Payment intimation attempt', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'ip' => $request->ip()
        ]);

        // Validate the payment data
        $validator = Validator::make($request->all(), [
            'ConsumerNo' => ['required', 'regex:/^[0-9]+$/u', 'size:19'],
            'psidStatus' => 'required|string|in:PAID',
            'ChallanNo' => 'required|string',
            'amountPaid' => 'required|numeric',
            'paidDate' => 'required|date_format:Y-m-d',
            'paidTime' => 'required|date_format:H:i:s',
            'bankCode' => 'required|alpha_num',
        ], [
            'ConsumerNo.required' => 'The Consumer Number field is required.',
            'ConsumerNo.size' => 'The Consumer Number field must be exactly 19 characters long.',
            'ConsumerNo.regex' => 'Consumer Number must contain only numeric characters.',

            'psidStatus.required' => 'The psidStatus field is required.',
            'psidStatus.string' => 'The psidStatus field must be a string.',
            'psidStatus.in' => 'The psidStatus field must be "PAID".',

            'ChallanNo.required' => 'The Challan No. field is required.',
            'ChallanNo.string' => 'The Challan No. field must be a string.',

            'amountPaid.required' => 'The Paid amount field is required.',
            'amountPaid.numeric' => 'The Paid amount field must be a number.',

            'paidDate.required' => 'The Paid Date field is required.',
            'paidDate.date_format' => 'The Paid Date field must be in the format Y-m-d.',

            'paidTime.required' => 'The paid Time field is required.',
            'paidTime.date_format' => 'The paid Time field must be in the format H:i:s.',

            'bankCode.required' => 'The Bank Code field is required.',
            'bankCode.alpha_num' => 'The Bank Code field must be alphanumeric.',
        ]);

        if ($validator->fails()) {
            Log::warning('Payment intimation validation failed', [
                'errors' => $validator->errors(),
                'user_id' => $user->id
            ]);
            return response()->json([
                'Status' => 'Fail',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            // Find payment record with ConsumerNo validation
            $payment = BuildingPayment::where('vouchernumber', $request->ChallanNo)
                ->where('referencenumber', $request->ConsumerNo)
                ->first();

            if (!$payment) {
                Log::warning('Invalid challan or consumer number', [
                    'challan_no' => $request->ChallanNo,
                    'consumer_no' => $request->ConsumerNo,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'Status' => 'Fail',
                    'errors' => 'Invalid Challan Number or Consumer Number',
                ], 400);
            }

            // Check if payment expired (2-minute timeout)
            if ($payment->payment_timeout && now()->gt($payment->payment_timeout)) {
                // Mark as expired
                $payment->update(['payment_expired' => true, 'status' => 'EXPIRED']);

                Log::warning('Payment intimation rejected - timeout', [
                    'challan_no' => $request->ChallanNo,
                    'timeout_at' => $payment->payment_timeout,
                    'user_id' => $user->id
                ]);

                return response()->json([
                    'Status' => 'Fail',
                    'errors' => 'Payment timeout. Please initiate payment again.',
                ], 400);
            }

            if ($payment->payment_expired) {
                Log::warning('Payment intimation rejected - already expired', [
                    'challan_no' => $request->ChallanNo,
                    'user_id' => $user->id
                ]);

                return response()->json([
                    'Status' => 'Fail',
                    'errors' => 'Payment has expired. Please initiate new payment.',
                ], 400);
            }

            if ($payment->status === 'PAID') {
                Log::info('Payment already marked as PAID', [
                    'challan_no' => $request->ChallanNo,
                    'user_id' => $user->id
                ]);
                return response()->json([
                    'status' => 'OK',
                    'message' => 'Payment already intimated successfully',
                ], 200);
            }

            // Update payment record
            $payment->update([
                'status' => $request->psidStatus,
                'bankCode' => $request->bankCode,
                'amountPaid' => $request->amountPaid,
                'paidDate' => $request->paidDate,
                'paidTime' => $request->paidTime,
            ]);

            Log::info('Payment intimation successful', [
                'challan_no' => $request->ChallanNo,
                'consumer_no' => $request->ConsumerNo,
                'amount' => $request->amountPaid,
                'user_id' => $user->id,
                'time_remaining' => $payment->payment_timeout ? now()->diffInSeconds($payment->payment_timeout) . ' seconds' : 'N/A'
            ]);

            return response()->json([
                'status' => 'OK',
                'message' => 'Payment intimated successfully',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Payment intimation error: ' . $e->getMessage(), [
                'challan_no' => $request->ChallanNo,
                'user_id' => $user->id
            ]);

            return response()->json([
                'Status' => 'Fail',
                'errors' => 'Internal server error',
            ], 500);
        }
    }

    private function simulatePaymentGateway($payment)
    {
        // Simulate payment gateway response
        // Replace this with actual payment gateway integration
        $success = rand(0, 1) === 1; // 50% success rate for simulation

        if ($success) {
            return [
                'success' => true,
                'transaction_id' => 'TXN' . rand(100000, 999999),
                'bank_code' => 'BANK' . rand(100, 999),
                'gateway_response' => 'APPROVED',
                'authorization_code' => 'AUTH' . rand(1000, 9999),
                'message' => 'Payment processed successfully'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Insufficient funds',
                'error_code' => 'INSUFFICIENT_FUNDS'
            ];
        }
    }



    public function showForm()
    {
        return view('amm/challanVerification');
    }
    public function verify(Request $request)
    {
        // Step 1: Validation
        $request->validate([
            'cnic'  => 'required|digits:13',
            'phone' => 'required|digits:11',
        ]);

        $cnic = $request->cnic;
        $phone = $request->phone;

        // Step 2: Buildings query — pending + approved (rejected EXCLUDE)
        $buildings = Building::with(['factors', 'latestApproval'])
            ->where(function ($q) use ($cnic, $phone) {
                $q->where('focalperson', 'LIKE', "%{$cnic}%")
                    ->orWhere('phoneno', $phone);
            })
            ->whereHas('latestApproval', function ($q) {
                $q->whereIn('status', [
                    'pending',
                    'certificate_approved',
                    'challan_approved',
                    'report_generated',
                ]);
            })
            ->select(
                'id',
                'buildingname',
                'buildingaddress',
                'created_at',
                'certificate_number',
                'buildingtype'
            )
            ->orderByDesc('created_at')
            ->get();

        $results = [];
        foreach ($buildings as $building) {
            $approval = $building->latestApproval;
            $status   = $approval ? $approval->status : null;

            $violations = BuildingFactor::where('building_id', $building->id)
                ->whereIn('assessment', ['No', 'Needs Improvement'])
                ->get();

            $results[] = [
                'building'                 => $building,
                'status'                   => $status,        // pending / certificate_approved / challan_approved
                'status_id'                => $approval ? $approval->id : null,
                'is_report'                => $status === 'report_generated',
                'eligible_for_certificate' => $status === 'certificate_approved',
                'is_pending'               => $status === 'pending',
                'is_challan_approved'      => $status === 'challan_approved',
                'violations'               => $violations,
                'total_fine'               => $violations->sum('fine'),
                'redirect_url'             => $status === 'certificate_approved'
                    ? route('certificate.show', $building->id)
                    : route('challan.show', $building->id),
                'certificate_number'       => $building->certificate_number ?? null,
            ];
        }

        return response()->json([
            'buildings'     => $results,
            'has_buildings' => count($buildings) > 0,
        ]);
    }
}
