<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AwarenessForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AwarenessFormController extends Controller
{
    /**
     * Display the awareness form
     */
    public function showAwarenessForm()
    {
        return view('DD.awarenessform');
    }

    /**
     * Anti-beggars hub: two tiles (form + list)
     */
    public function antiBeggarsDashboard()
    {
        $userDistrict = Auth::user()->district ?? null;
        $registrationCount = $this->getBeggarsRegistrationCountByDistrict($userDistrict);
        $awarenessCount = $userDistrict
            ? AwarenessForm::where('district', $userDistrict)->count()
            : AwarenessForm::count();

        return view('DD.anti_beggars_dashboard', compact('registrationCount', 'awarenessCount'));
    }

    private function getBeggarsRegistrationCountByDistrict($districtId): int
    {
        if (empty($districtId)) {
            return 0;
        }

        try {
            $connection = DB::connection('beggars');
            $table = $this->resolveBeggarsTableName($connection);

            if (!$table) {
                Log::warning('Anti-Beggars dashboard: no beggars table found in beggars connection.');
                return 0;
            }

            $query = $connection->table($table);

            if ($connection->getSchemaBuilder()->hasColumn($table, 'capturesource')) {
                $query->where('capturesource', 'DD');
            }

            $districtColumns = ['dd_district', 'district', 'district_id', 'dd_district_id'];
            $districtFilterApplied = false;

            foreach ($districtColumns as $column) {
                if ($connection->getSchemaBuilder()->hasColumn($table, $column)) {
                    $query->where($column, $districtId);
                    $districtFilterApplied = true;
                    break;
                }
            }

            if (!$districtFilterApplied) {
                Log::warning("Anti-Beggars dashboard: no district column found in table {$table}. Returning overall count.");
            }

            $count = $query->count();

            if ($count === 0 && $districtFilterApplied && is_numeric($districtId)) {
                $districtName = $this->resolveDistrictName((int) $districtId);
                if ($districtName) {
                    $alternateQuery = $connection->table($table);
                    if ($connection->getSchemaBuilder()->hasColumn($table, 'capturesource')) {
                        $alternateQuery->where('capturesource', 'DD');
                    }
                    foreach ($districtColumns as $column) {
                        if ($connection->getSchemaBuilder()->hasColumn($table, $column)) {
                            $alternateQuery->where($column, $districtName);
                            break;
                        }
                    }
                    $count = $alternateQuery->count();
                }
            }

            return $count;
        } catch (\Exception $e) {
            Log::warning('Anti-Beggars dashboard count error: ' . $e->getMessage());
            return 0;
        }
    }

    private function resolveBeggarsTableName($connection): ?string
    {
        $candidateTables = [
            'beggars',
            'tbl_beggars',
            'ddstore',
            'tbl_ddstore',
            'dd_stores',
            'beggar',
            'beggar_registrations',
            'dd_registration',
            'dd_registrations',
            'beggar_entries',
            'tbl_beggar_entries',
            'registrations',
            'anti_beggars',
            'antibeggar',
            'anti_beggar_entries',
            'beggar_forms',
        ];

        foreach ($candidateTables as $table) {
            if ($connection->getSchemaBuilder()->hasTable($table)) {
                return $table;
            }
        }

        return null;
    }

    private function resolveDistrictName(int $districtId): ?string
    {
        $districtName = DB::table('bdistricts')
            ->where('id', $districtId)
            ->value('name');

        if ($districtName) {
            return $districtName;
        }

        return DB::table('districts')
            ->where('id', $districtId)
            ->value('name');
    }

    /**
     * Placeholder until district-wise list API is wired
     */
    public function beggarsListPlaceholder()
    {
        return view('DD.beggars_list_placeholder');
    }

    /**
     * Get departments list (for form dropdown)
     */
    public function getDepartments()
    {
        try {
            $departments = DB::connection('beggars')
                ->table('departments')
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $departments
            ]);
        } catch (\Exception $e) {
            Log::error('Get Departments Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch departments'
            ], 500);
        }
    }

    /**
     * Store the awareness form data
     */
    public function storeAwarenessForm(Request $request)
    {
        try {
            Log::info('Incoming Awareness Form Data:', $request->all());

            $validated = $request->validate([
                'title_of_awareness' => 'required|string|max:255',
                'date_time'          => 'required|date',
                'no_of_participants' => 'required|integer|min:1',
                'agenda'             => 'required|string',
                'objectives'         => 'required|string',
                'departments'        => 'required|string|max:255',
                'district'           => 'required|integer|min:1',
                'walk_away'          => 'required|integer|min:0',
                'attachment'         => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            ]);

            // Convert walk_away to string if DB column is VARCHAR
            $validated['walk_away'] = (string) $validated['walk_away'];

            // Handle file upload
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('awareness_attachments', 'public');
                $validated['attachment'] = $attachmentPath;
            } else {
                $validated['attachment'] = null;
            }

            $awarenessForm = AwarenessForm::create($validated);

            Log::info('Awareness Form Created Successfully:', $awarenessForm->toArray());

            return response()->json([
                'success' => true,
                'message' => 'Awareness program created successfully!',
                'data'    => $awarenessForm
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Store Awareness Form Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error occurred'
            ], 500);
        }
    }
}