<?php

namespace App\Http\Controllers;
use App\Http\Controllers\PwdApiController;


use Illuminate\Http\Request;
use App\Models\Bdistrict;
use App\Models\Guardian;
use Carbon\Carbon;
use DB;
use Auth;
use PDF;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http; // ← Required for Http::get
use Illuminate\Support\Facades\Log;
use App\Services\MkbMarriageGrantStatusService;



class CampofficerController extends Controller
{
    protected function dashboard()
    {
        // dd(auth()->user()->hasRole('campofficer'));
        return view('campofficer.dashboard');
    }

    public function campofficerdash()
    {
        return view('campofficer.cmp_campoffier');
    }

    protected function tvcCommitee()
    {
        return view('campofficer.tvcCommiteemeeting');
    }

     public function mkbcampofficer()
    {
        return view('campofficer.mkbcampofficer');
    }

    protected function mkbtvcCommitee()
    {
        $source = 'MKB';

        return view('campofficer.mkbtvcCommiteemeeting', compact('source'));
    }

    protected function tvcviewapplilist()
    {
        $district = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('brideinfos.updated_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('brideinfos.updated_at', '>', '2025-07-18 00:00:00')
                    ->where('brideinfos.updated_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('brideinfos.updated_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'users.id as uid', 'brideinfos.created_at as date')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
                ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
                ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $district)
                ->where('brideinfos.source', '!=', 'MKB');

            $applyDateFilter($data);

            $data = $data->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'users.id as uid', 'brideinfos.created_at as date')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
                ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
                ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $district)
                ->where('brideinfos.source', $source);

            $applyDateFilter($data);

            $data = $data->get();
        }

        return view('campofficer.tvcviewapplilist', compact('data'));
    }


    protected function tvcapplipdf($id)
    {
        $district = Auth::user()->district;

        $pwd = DB::connection('mysql10')
            ->table('brideinfos')
            ->select('*', 'users.id as uid')
            ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
            ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
            ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
            ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
            ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
            ->where('brideinfos.user_id', $id)

            ->get();

        return view('campofficer.tvcapplipdf', compact('pwd'));
    }

    protected function cmpviewappli(Request $request, $rand)
    {
        $source = request('source');
        $id = Auth::user()->id;
        $year = request('year');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'brideinfos.created_at as date')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('brideinfos.source', '!=', 'MKB')
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                })
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('tvcverifications');
                })
                ->whereNotIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('tvc_committees');
                });

            $applyDateFilter($data);

            $data = $data->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'brideinfos.created_at as date')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                })
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('tvcverifications');
                })
                ->whereNotIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('tvc_committees');
                })
                ->where('brideinfos.source', $source);

            $applyDateFilter($data);

            $data = $data->get();
        }

        return view('campofficer.cmp_viewapplicantslist', compact('data', 'rand', 'source'));
    }


    protected function verifiedappli()
    {
        $id = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('brideinfos.source', '!=', 'MKB')
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                })
                ->whereNotIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('tvc_committees');
                });

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('brideinfos.source', $source)
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                })
                ->whereNotIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('tvc_committees');
                });

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        }

        return view('campofficer.verifiedappli', compact('data'));
    }

    protected function verifiedappliaftertvc()
    {
        $id = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('tvc_committees.concern', 'Verified')
                ->where('brideinfos.source', '!=', 'MKB')
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                });

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('tvc_committees.concern', 'Verified')
                ->where('brideinfos.source', $source)
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                });

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        }

        return view('campofficer.verifiedappli', compact('data'));
    }

     protected function rejectedappliaftertvc()
    {
        $id = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('tvc_committees.concern', 'Verified')
                ->where('brideinfos.source', '!=', 'MKB')
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                });

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid', 'tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvc_committees', 'tvc_committees.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Verified')
                ->where('tvc_committees.concern', 'Verified')
                ->where('brideinfos.source', $source)
                ->whereIn('brideinfos.user_id', function ($query) {
                    $query->select('user_id')->from('accounts');
                });

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        }

        return view('campofficer.verifiedappli', compact('data'));
    }

    protected function alreadynikkah()
    {
        $id = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid','tvcrejections.created_at as date')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('brideinfos.source', '!=', 'MKB')
                ->where('tvcrejections.rejected', 'Rejected because already married');

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid','tvcrejections.created_at as date')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Rejected because already married')
                ->where('brideinfos.source', $source);

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        }

        return view('campofficer.verifiedappli', compact('data'));
    }


    protected function notinterested()
    {
        $id = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid','tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('brideinfos.source', '!=', 'MKB')
                ->where('tvcrejections.rejected', 'Rejected because not interested');

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid','tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Rejected because not interested')
                ->where('brideinfos.source', $source);

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        }

        return view('campofficer.verifiedappli', compact('data'));
    }


    protected function noteligible()
    {
        $id = Auth::user()->id;
        $year = request('year');
        $source = request('source');

        $applyDateFilter = function ($query) use ($year) {
            if (in_array($year, ['2024-25', '2024-2025'])) {
                $query->where('tvcrejections.created_at', '<', '2025-07-18 00:00:00');
            } elseif (in_array($year, ['2025-26', '2025-2026'])) {
                $query->where('tvcrejections.created_at', '>', '2025-07-18 00:00:00')
                    ->where('tvcrejections.created_at', '<=', '2026-02-16 00:00:00');
            } elseif (in_array($year, ['2026-27', '2026-2027'])) {
                $query->where('tvcrejections.created_at', '>', '2026-02-16 00:00:00');
            }
        };

        if (!$source) {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid','tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('brideinfos.source', '!=', 'MKB')
                ->where('tvcrejections.rejected', 'Rejected because not eligible');

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        } else {
            $data = DB::connection('mysql10')
                ->table('brideinfos')
                ->select('*', 'brideinfos.user_id as uid','tvcrejections.created_at as date')
                ->leftJoin('brideparents', 'brideparents.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('tvcrejections', 'tvcrejections.user_id', '=', 'brideinfos.user_id')
                ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
                ->where('brideinfos.swoid', $id)
                ->where('tvcrejections.rejected', 'Rejected because not eligible')
                ->where('brideinfos.source', $source);

            $applyDateFilter($data);

            $data = $data->orderby('tvcrejections.created_at', 'DESC')->get();
        }

        return view('campofficer.verifiedappli', compact('data'));
    }


    protected function verifyapplidetail($id)
    {

        $data = DB::connection('mysql10')
            ->table('brideinfos')
            ->select('*', 'brideinfos.user_id as uid')
            ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
            ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
            ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
            ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
            ->where('brideinfos.user_id', $id)
            ->get();

        $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();

        $account = DB::connection('mysql10')->table('accounts')
            ->select('accounts.*', 'tehsils.tehsil_name as tehsil', 'districts.name as district')
            ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
            ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')

            ->where('accounts.user_id', $id)->get();

        return view('campofficer.verifyapplidetail', compact('data', 'tvc', 'id', 'account'));
    }


    protected function cmpappliverify($id, $mid)
    {

        $data = DB::connection('mysql10')
            ->table('brideinfos')
            ->select('*')
            ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
            ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
            ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
            ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
            ->where('brideinfos.user_id', $id)
            ->get();

        $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();

        $account = DB::connection('mysql10')->table('accounts')
            ->select('accounts.*', 'tehsils.tehsil_name as tehsil', 'districts.name as district')
            ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
            ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')

            ->where('accounts.user_id', $id)->get();

        return view('campofficer.cmp_appliverify', compact('data', 'tvc', 'mid', 'id', 'account'));
    }

        protected function mkbcmpappliverify(Request $request, $id, $mid)
    {
        $source = $request->query('source', null);

        $data = DB::connection('mysql10')
            ->table('brideinfos')
            ->select('*')
            ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
            ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
            ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
            ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
            ->where('brideinfos.user_id', $id)
            ->get();

        $tvc = DB::connection('mysql10')->table('tvcverifications')->where('tvcverifications.user_id', $id)->get();

        $account = DB::connection('mysql10')->table('accounts')
            ->select('accounts.*', 'tehsils.tehsil_name as tehsil', 'districts.name as district')
            ->leftJoin('districts', 'districts.id', '=', 'accounts.district')
            ->leftJoin('tehsils', 'tehsils.id', '=', 'accounts.tehsil')

            ->where('accounts.user_id', $id)->get();

        return view('campofficer.mkbcmp_appliverify', compact('data', 'tvc', 'mid', 'id', 'account', 'source'));
    }



    protected function releventperson()
    {

        $tehsil = Auth::user()->tehsil;

                // $tehsil = '1';

        $local = DB::connection('mysql10')
            ->table('localgovs')
            ->select('*')
            ->where('tehsil', $tehsil)
            ->get();


            $special = DB::connection('mysql10')
            ->table('specialbranchs')
            ->select('*')
            ->where('tehsil', $tehsil)
            ->get();


            $ads = DB::connection('mysql10')
            ->table('ad_infos')
            ->select('*')
            ->where('tehsil', $tehsil)
            ->get();

            $acs = DB::connection('mysql10')
            ->table('users')
            ->select('*')
            ->where('tehsil', $tehsil)
            ->where('role', 'AC')
            ->get();

        return view('campofficer.releventperson', compact('local', 'special','ads','acs'));
    }

    public function generatepdf($id)

    {
        ini_set('max_execution_time', 300);
ini_set('memory_limit', '-1');

$pwd = DB::connection('mysql10')
    ->table('brideinfos')
    ->select('*', 'users.id as uid')
    ->leftJoin('users', 'users.id', '=', 'brideinfos.user_id')
    ->leftJoin('groominfos', 'brideinfos.user_id', '=', 'groominfos.user_id')
    ->leftJoin('brideparents', 'brideinfos.user_id', '=', 'brideparents.user_id')
    ->leftJoin('groomparents', 'groomparents.user_id', '=', 'brideinfos.user_id')
    ->leftJoin('attachments', 'attachments.user_id', '=', 'brideinfos.user_id')
    ->where('brideinfos.user_id', $id)
    ->get();

foreach ($pwd as $p) {
    // List of all image fields from your blade
    $fields = [
        'bride_profile', 'bridecnic', 'bridecnicback',
        'bridefathercnic', 'bridefathercnicback',
        'bridemothercnic', 'bridemothercnicback',
        'brideguardiancnic', 'brideguardiancnicback',
        'groom_profile', 'groomcnic', 'groomcnicback',
        'groomfathercnic', 'groomfathercnicback',
        'groommothercnic', 'groommothercnicback',
        'groomguardiancnic', 'groomguardiancnicback',
        'disable'
    ];


    foreach ($fields as $field) {
        $p->{$field . '_base64'} = null;

        if (!empty($p->$field)) {
            $url = "https://cmp.punjab.gov.pk/pics/" . $p->$field;

            try {
                $imgContent = @file_get_contents($url);

                if ($imgContent !== false) {
                    $p->{$field . '_base64'} =
                        'data:image/jpeg;base64,' . base64_encode($imgContent);
                }
            } catch (\Exception $e) {
                $p->{$field . '_base64'} = null;
            }
        }
    }
}

    // return view('campofficer.pdfview', ['pwd' => $pwd]);

$pdf = PDF::loadView('campofficer.pdfview', ['pwd' => $pwd]);
return $pdf->download('ApplicantDetail.pdf');


    }



    public function tvcmeetingstore(Request $request)
    {
        $date = Carbon::now();
        $rand = rand(0, 99999);
        $id   = Auth::user()->id;

        $tvc = $request->validate([
            'id' => '',
            'user_id' => '',
            'meeting_date' => '',
            'meeting_id' => '',
            'member1' => '',
            'name1' => '',
            'cnic1' => '',
            'contact1' => '',
            'member2' => '',
            'name2' => '',
            'cnic2' => '',
            'contact2' => '',
            'member3' => '',
            'name3' => '',
            'cnic3' => '',
            'contact3' => '',
            'member4' => '',
            'name4' => '',
            'cnic4' => '',
            'contact4' => '',
        ]);

        $tvc['user_id'] = $id;
        $tvc['created_at'] = $date;
        $tvc['meeting_date'] = $date;
        $tvc['meeting_id'] = $rand;

        $userinfo = DB::connection('mysql10')->table('tvc_meetings')->updateOrInsert(
            $tvc
        );

        return redirect()->route('campofficer.cmp_viewapplicantslist', ['id' => $rand]);
    }


      public function mkbtvcmeetingstore(Request $request)
    {
        $source= $request->source;

                // dd($source);

        $date = Carbon::now();
        $rand = rand(0, 99999);
        $id   = Auth::user()->id;

        $tvc = $request->validate([
            'id' => '',
            'user_id' => '',
            'meeting_date' => '',
            'meeting_id' => '',
            'member1' => '',
            'name1' => '',
            'cnic1' => '',
            'contact1' => '',
            'member2' => '',
            'name2' => '',
            'cnic2' => '',
            'contact2' => '',
            'member3' => '',
            'name3' => '',
            'cnic3' => '',
            'contact3' => '',
            'member4' => '',
            'name4' => '',
            'cnic4' => '',
            'contact4' => '',
        ]);

        $tvc['user_id'] = $id;
        $tvc['created_at'] = $date;
        $tvc['meeting_date'] = $date;
        $tvc['meeting_id'] = $rand;

        $userinfo = DB::connection('mysql10')->table('tvc_meetings')->updateOrInsert(
            $tvc
        );

        return redirect()->route('campofficer.cmp_viewapplicantslist', ['id' => $rand, 'source' => $source]);
    }

    public function storetvccommiteeverifi(Request $request)
    {

        $date = Carbon::now();

        $verify = $request->validate([

            'id' => '',
            'user_id' => '',
            'meeting_id' => '',
            'ac_verify' => '',
            'ac_feedback' => '',
            'ad_verify' => '',
            'ad_feedback' => '',
            'sb_verify' => '',
            'sb_feedback' => '',
            'sw_verify' => '',
            'sw_feedback' => '',
            'concern' => '',
        ]);

        $verify['created_at'] = $date;

        $userinfo = DB::connection('mysql10')->table('tvc_committees')->updateOrInsert(
            $verify
        );

        // Runtime CRM push (statusCode 12 Tehsil Approved / 13 Rejected) — not via cron
        if (!empty($verify['user_id']) && !empty($verify['concern'])) {
            try {
                app(MkbMarriageGrantStatusService::class)->syncByUserId($verify['user_id'], true);
            } catch (\Throwable $e) {
                Log::error('MarriageGrantStatus runtime sync failed after TVC concern store', [
                    'user_id' => $verify['user_id'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('campofficer.cmp_viewapplicantslist', $verify['meeting_id'] );
    }

        public function mkbstoretvccommiteeverifi(Request $request)
    {
        $source = 'MKB';

        $date = Carbon::now();

        $verify = $request->validate([

            'id' => '',
            'user_id' => '',
            'meeting_id' => '',
            'ac_verify' => '',
            'ac_feedback' => '',
            'ad_verify' => '',
            'ad_feedback' => '',
            'sb_verify' => '',
            'sb_feedback' => '',
            'sw_verify' => '',
            'sw_feedback' => '',
            'concern' => '',
        ]);

        $verify['created_at'] = $date;

        $userinfo = DB::connection('mysql10')->table('tvc_committees')->updateOrInsert(
            $verify
        );

        // Runtime CRM push (statusCode 12 Tehsil Approved / 13 Rejected) — not via cron
        if (!empty($verify['user_id']) && !empty($verify['concern'])) {
            try {
                app(MkbMarriageGrantStatusService::class)->syncByUserId($verify['user_id'], true);
            } catch (\Throwable $e) {
                Log::error('MarriageGrantStatus runtime sync failed after MKB TVC concern store', [
                    'user_id' => $verify['user_id'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('campofficer.cmp_viewapplicantslist', ['id' => $verify['meeting_id'], 'source' => $source]);
    }

    public function campofficer_hc_bvs_accounts(Request $request)
    {
        $district = auth()->user()->district;

        // Get the multi-tehsil value and clean it
        $ids = [auth()->user()->multitehsil]; // e.g. ["\"55\",\"56\""]
        $idString = $ids[0]; // This will give you '"55","56"'

        // Step 1: Remove the outer double quotes and split the string into an array
        $cleanedIds = explode(',', trim($idString, '"'));

        // Step 2: Clean up each ID (remove additional quotes if necessary)
        $cleanedTehsilIds = array_map(function ($id) {
            return trim($id, '"'); // Removes any remaining double quotes
        }, $cleanedIds);

        // Query the hc_accounts table
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->whereNull('hcbop_registrations.block_bop')
            ->whereNull('hcbop_registrations.update_bop')
            ->whereNull('hc_accounts.card_no')
            ->whereNotNull('account_no')
            // ->whereIn('hc_accounts.tehsil', $cleanedTehsilIds) // Use cleaned tehsil IDs
            ->where('hc_accounts.district', $district)
            // ->where('date', '>=','2024-10-08')
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

        return view('campofficer.campofficer_hc_bvs_accounts_list', [
            'hc_accounts' => $hc_accounts
        ]);
    }

//     public function campofficer_hc_bvs_accounts_submitted(Request $request)
//     {
//         ini_set('max_execution_time', 300);
//         $user_id = auth()->user()->id;
//         $hc_accounts = DB::table('hc_accounts')
//             ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
//             ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
//             ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
//             ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
//             ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
//             ->select(
//                 'hc_accounts.pwdpinfos_id',
//                 'hc_accounts.name as name',
//                 'hc_accounts.relationship',
//                 'hc_accounts.father_spouse_name',
//                 'hc_accounts.cnic',
//                 'hc_accounts.account_no',
//                 'hc_accounts.beneficiary_status',
//                 'hcbop_registrations.phone',
//                 'hcbop_registrations.district',
//                 'hcbop_registrations.tehsil',
//                 'hcbop_bvsissues.name as bvsissue',
//                 'hc_accounts.remarks as bvsremarks',
//                 'pwdpinfos.firstname as pwd_fname',
//                 'pwdpinfos.lastname as pwd_lname',
//                 'pwdpinfos.gender as pwd_gender',
//                 'pwdpinfos.cnic as pwd_cnic',
//                 'HC_sms.date as sms_date'
//             )
//             ->whereNULL('hcbop_registrations.soft_del')
//             ->where('hc_accounts.bvs_status', '4')
//             ->where('hc_accounts.bvs', 'yes')
//             ->whereNotNull('account_no')
//             ->where('hc_accounts.campofficer_id', $user_id)
//             ->where(function ($query) {
//                 $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
//                     $subQuery->select('pwdpinfos_id')
//                         ->from('hcboptrans_responses')
//                         ->where('responsecode', '=', '200');
//                 });
//             })

//             ->get();

//             $total_count = $hc_accounts->count();
// $status_counts = $hc_accounts->groupBy('beneficiary_status')->map->count()->toArray();
//         return view('campofficer.campofficer_hc_bvs_accountsubmitted_list',  [
//             'hc_accounts' => $hc_accounts,
//             'total_count' => $total_count, // Pass the count to the view
//             'status_counts' => $status_counts

//         ]);
//     }



public function campofficer_hc_bvs_accounts_submitted(Request $request)
    {
        ini_set('max_execution_time', 900);
        $user_id = auth()->user()->id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftJoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->leftJoin('himmatcards', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id') // Add this join
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date'
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->where('hc_accounts.bvs_status', '4')
            ->where('hc_accounts.bvs', 'yes')
            ->whereNotNull('account_no')
            ->where('hc_accounts.campofficer_id', $user_id)
            ->whereNull('hc_accounts.updated_bvs_status')
            ->where(function ($query) {
    $query->where('himmatcards.sed', '!=', 2)
          ->orWhereNull('himmatcards.sed');
}) // to hide the sped cases from main campofficer
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

        $total_count = $hc_accounts->count();
        $status_counts = $hc_accounts->groupBy('beneficiary_status')->map->count()->toArray();

        return view('campofficer.campofficer_hc_bvs_accountsubmitted_list', [
            'hc_accounts' => $hc_accounts,
            'total_count' => $total_count,
            'status_counts' => $status_counts
        ]);
    }

    public function update_bvs_status(Request $request)
    {
        $request->validate([
            'applicant_id' => 'required|integer|exists:pwdpinfos,id',
            'issue_id' => 'required|integer|in:9,10'
        ]);

        $user_id = Auth::user()->id;
        $applicant_id = $request->input('applicant_id');
        $issue_id = $request->input('issue_id');

        $updated = DB::table('hc_accounts')
            ->where('pwdpinfos_id', $applicant_id)
            ->where('campofficer_id', $user_id)
            ->update(['updated_bvs_status' => $issue_id]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'BVS status updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update BVS status'], 400);
        }
    }

    public function campofficer_hc_bvs_accounts_issues()
    {
        $user_id = auth()->user()->id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftjoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->leftJoin('himmatcards', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id') // Add this join
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.card_no',
                'hc_accounts.bvs',
                'hc_accounts.remarks',
                'hc_accounts.bvs_status',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
            )
            ->whereNULL('hcbop_registrations.soft_del')
            ->whereNULL('hcbop_registrations.block_bop')
            ->where(function ($query) {
    $query->where('himmatcards.sed', '!=', 2)
          ->orWhereNull('himmatcards.sed');
}) // to hide the sped cases from main campofficer
            // ->whereNull('hcbop_registrations.update_bop')
            ->whereNotNull('hc_accounts.card_no')
            ->where(function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('hc_accounts.bvs_status', '!=', '4')
                        ->whereNotNull('hc_accounts.bvs_status');
                })
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('hc_accounts.bvs_status', '4')
                            ->where('hc_accounts.bvs', 'no');
                    });
            })
            ->whereNotNull('account_no')
            ->where('hc_accounts.campofficer_id', $user_id)
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();

            $total_count = $hc_accounts->count();
        return view('campofficer.campofficer_hc_bvs_accountsissues_list',  [
            'hc_accounts' => $hc_accounts,
            'total_count' => $total_count
        ]);
    }

    public function campofficer_hc_bvs_accounts_issues_submitted()
    {
        $user_id = auth()->user()->id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftjoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->leftJoin('himmatcards', 'hc_accounts.pwdpinfos_id', '=', 'himmatcards.pwdpinfos_id') // Add this join
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.card_no',
                'hc_accounts.bvs',
                'hc_accounts.remarks',
                'hc_accounts.bvs_status',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
            )
            ->whereNull('hcbop_registrations.soft_del')
            ->whereNull('hcbop_registrations.block_bop')
            ->whereNotNull('hc_accounts.card_no')
            ->where('hcbop_registrations.update_bop', '1')
            ->whereNotNull('account_no')

            ->where(function ($query) {
                $query->whereNull('himmatcards.sed')
                    ->orWhere('himmatcards.sed', '!=', 2);
            })

            ->where('hc_accounts.campofficer_id', $user_id)

            ->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '200');
            })

            ->get();

        return view('campofficer.campofficer_hc_bvs_accounts_sub_issues_list',  [
            'hc_accounts' => $hc_accounts
        ]);
    }


    public function beneficiary_issues_submitted()
    {
        $user_id = auth()->user()->id;
        $hc_accounts = DB::table('hc_accounts')
            ->join('fund_transactions', 'hc_accounts.id', '=', 'fund_transactions.hc_acc_id')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->leftjoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
            ->leftjoin('HC_sms', 'pwdpinfos.id', '=', 'HC_sms.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hc_accounts.card_no',
                'hc_accounts.bvs',
                'hc_accounts.remarks',
                'hc_accounts.bvs_status',
                'hc_accounts.beneficiary_status',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                'hcbop_bvsissues.name as bvsissue',
                'hc_accounts.remarks as bvsremarks',
                'pwdpinfos.firstname as pwd_fname',
                'pwdpinfos.lastname as pwd_lname',
                'pwdpinfos.gender as pwd_gender',
                'pwdpinfos.cnic as pwd_cnic',
                'HC_sms.date as sms_date',
            )
            ->whereNULL('hcbop_registrations.soft_del')
            ->where('hcbop_registrations.block_bop', '1')
            ->whereNotNull('hc_accounts.card_no')
            ->where('hcbop_registrations.update_bop', '1')
            ->where(function ($query) {
                // $query->where(function ($subQuery) {
                //     $subQuery->where('hc_accounts.bvs_status', '4')
                //     ->whereNotNull('hc_accounts.bvs_status');
                // });
                //  $query->where(function ($subQuery) {
                //     $subQuery->where('hcbop_registrations.update_bop', '1')
                //     ->whereNotNull('hc_accounts.bvs_status');
                // });
                //     ->orWhere(function ($subQuery) {
                //         $subQuery->where('hc_accounts.bvs_status', '4')
                //         ->where('hc_accounts.bvs', 'yes');
                //     });
            })
            ->whereNotNull('account_no')
            ->where('hc_accounts.campofficer_id', $user_id)
            ->where(function ($query) {
                $query->whereIn('hc_accounts.pwdpinfos_id', function ($subQuery) {
                    $subQuery->select('pwdpinfos_id')
                        ->from('hcboptrans_responses')
                        ->where('responsecode', '=', '200');
                });
            })
            ->get();
        // dd($hc_accounts);

        return view('campofficer.beneficiary_issues_submitted',  [
            'hc_accounts' => $hc_accounts
        ]);
    }

    public function pwds_outside_campofficer()
    {
            ini_set('max_execution_time', 900);

        $district = auth()->user()->district;
        $results = DB::table('hc_accounts')
            ->join('account_transactions', 'account_transactions.Accountnumber', '=', 'hc_accounts.account_no')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            // ->where('hc_accounts.card_no', 'not like', 'yes')
            ->where(function ($query) {
        $query->where('hc_accounts.card_no', 'not like', 'yes')
              ->orWhereNull('hc_accounts.card_no');
    })
            ->where('account_transactions.transactiontype', 'like', 'debit')
            ->where('account_transactions.transaction_code', '!=', 'BLB')
            ->whereNull('hcbop_registrations.block_bop')
            // ->where(function ($query) {
            //     $query->where('hcbop_registrations.temp_block', 'not like', 'Blocked Debit%');
            // })
             ->where(function ($query) {
             $query->where('hcbop_registrations.temp_block', 'not like', 'Blocked Debit%')
              ->orWhereNull('hcbop_registrations.temp_block');
    })
            ->whereIn('hc_accounts.batch_no', [
            'Batch-1',
            'Batch-2',
            'Batch-3',
            'Batch-3-B'
        ])
            ->where('hc_accounts.district', $district)
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.name as name',
                'hc_accounts.relationship',
                'hc_accounts.father_spouse_name',
                'hc_accounts.cnic',
                'hc_accounts.account_no',
                'hcbop_registrations.phone',
                'hcbop_registrations.district',
                'hcbop_registrations.tehsil',
                   'hc_accounts.batch_no',
            'hcbop_registrations.temp_block'
            )
            ->get();
        // dd($results);
        $totalCount = $results->count();

        return view('campofficer.campofficer_hc_campoutside_accounts', compact('results', 'totalCount'));
    }
 public function storeGuardianUpdate(Request $request)
    {
        $request->validate([
            'pwdpinfos_id'       => 'required|integer',
            'account_no'         => 'nullable|string',
            'guardian_otp'=>'required|digits:5',
            'batch_no'           => 'nullable|string',
            'name'               => ['required','regex:/^[\p{L}\s]+$/u'],
            'relationship'       => 'required|in:father,mother,son,daughter,husband,wife,Close Relative,Guardian',
            'father_spouse_name' => ['required','regex:/^[\p{L}\s]+$/u'],
            'cnic'               => ['required','regex:/^\d{13}$/'],
            'phone'              => ['required','regex:/^03\d{9}$/'],
            'gender'             => 'required|in:Male,Female,Other',
            'dob'                => 'required|date|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
            'cnic_issuedate'     => 'required|date|before_or_equal:today',
            'district'           => 'required|string',
            'tehsil'             => 'required|string',
            'address'            => ['required','regex:/^[\p{L}0-9\s\.,\/\-]+$/u'],
        ]);
         // ✅ OPTIONAL BUT RECOMMENDED: Verify OTP from guardians table
    $guardian = Guardian::where('pwdpinfos_id', $request->pwdpinfos_id)->first();

    if (!$guardian || $guardian->guardian_otp != $request->guardian_otp) {
        return back()->withErrors(['guardian_otp' => 'Invalid OTP. Please enter the correct OTP.'])->withInput();
    }

        if ($request->guardian_otp) {
        Guardian::updateOrCreate(
            ['pwdpinfos_id' => $request->pwdpinfos_id],
            ['guardian_otp' => $request->guardian_otp]
        );
    }

DB::table('hc_guardian_updates')->updateOrInsert(
    ['pwdpinfos_id' => $request->pwdpinfos_id], // condition to check
    [
        'registrations_id'   => $request->registrations_id,
        'account_no'         => $request->account_no,
        'batch_no'           => $request->batch_no,
        'name'               => $request->name,
        'relationship'       => $request->relationship,
        'father_spouse_name' => $request->father_spouse_name,
        'cnic'               => $request->cnic,
        'phone'              => $request->phone,
        'dob'                => $request->dob,
        'cnic_issuedate'     => $request->cnic_issuedate,
        'gender'             => $request->gender,
        'district'           => $request->district,
        'tehsil'             => $request->tehsil,
        'address'            => $request->address,
        'campofficer_id'     => auth()->id(),
        'source'              => 'web',
        'trans_send'         => false,
        'updated_at'         => now(),
        'created_at'         => now(), // will be ignored if row exists
    ]
);



     return redirect('/campofficer/himmatcard/bvs/hc_accounts_submitted')
           ->with('success', 'Guardian info saved successfully!');
        }

    /**
     * Unified AJAX endpoint to get districts or tehsils by district
     * Used for populating dropdowns dynamically
     */
    public function getTehsilsByDistrict($districtId = null)
    {
        // If no districtId provided, return all districts
        if ($districtId === null) {
            $districts = DB::table('bdistricts')
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'districts' => $districts
            ]);
        }

        // If districtId provided, return tehsils for that district
        $tehsils = DB::table('btehsils')
            ->where('bdistricts_id', $districtId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'tehsils' => $tehsils
        ]);
    }
    /**
     * Load Guardian Update Form
     * Passes only applicant data - Districts and Tehsils loaded via AJAX
     */
    public function guardianUpdateForm($id, Request $request)
    {
        // Get applicant basic information only (NO JOINS for district/tehsil)
        $applicant = DB::table('hc_accounts')
            ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
            ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
            ->select(
                'hc_accounts.pwdpinfos_id',
                'hc_accounts.account_no',
                'hc_accounts.batch_no',
                'hcbop_registrations.phone',
                'hcbop_registrations.id as registrations_id'
            )
            ->where('hc_accounts.pwdpinfos_id', $id)
            ->first();

        if (!$applicant) {
            return redirect()->route('campofficer.campofficer_hc_bvs_accounts_submitted')
                ->with('error', 'Applicant not found');
        }

        // Pass only applicant data - Districts and Tehsils will be loaded via AJAX
        return view('campofficer.guardian_update_form', compact('applicant'));
    }

public function sendGuardianOTP(Request $request)
    {
        // Call PwdApiController directly
        $pwdApiController = app(PwdApiController::class);

        // Call the method and pass the request
        return $pwdApiController->generateOTPForGuardian($request);
    }

 public function verifyGuardianOTP(Request $request)
    {
        $pwdApiController = app(PwdApiController::class);

        return $pwdApiController->verifyOtp($request);
    }
    public function pwdcomplaints(Request $request)
    {
        $client = new \GuzzleHttp\Client();
        $cat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/category',  [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds = json_decode($cat->getBody());
        $category = $pwds->category;
        $subcat = $client->request('GET', 'https://complaint-swbm-mis.punjab.gov.pk/api/subcategory',  [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
        $pwds2 = json_decode($subcat->getBody());
        $subcategory = $pwds2->subcategory;
        $districts = Bdistrict::select('id', 'name')->get();
        return view('campofficer.pwdcomplain', compact('category', 'subcategory', 'districts'));
    }

    public function updateBeneficiaryInfo($type, $pwdpinfos_id)
    {
        if ($type === 'guardian') {
            $beneficiaryInfo = DB::table('guardians')->where('pwdpinfos_id', $pwdpinfos_id)->first();
        } else {
            $beneficiaryInfo = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();
        }

        return view('campofficer.updateBeneficiaryInfo', [
            'beneficiaryInfo' => $beneficiaryInfo,
            'beneficiaryStatus' => $type,
            'pwdpinfos_id' => $pwdpinfos_id,

        ]);
    }

    public function changeSelfBeneficiary(Request $request, $type, $pwdpinfos_id)
    {
        $beneficiaryInfo = DB::table('pwdpinfos')->where('id', $pwdpinfos_id)->first();
        return view('campofficer.changeSelfBeneficiary', [
            'beneficiaryInfo' => $beneficiaryInfo,
            'beneficiaryStatus' => $type,
            'pwdpinfos_id' => $pwdpinfos_id,

        ]);
    }

    public function saveAccountDetails(Request $request)
    {
        $request->validate([
            'card_no' => 'required|in:yes,no',
            'bvs' => 'required|in:yes,no',
            'bvs_status' => 'required|nullable',
            'remarks' => 'nullable|string',
            'account_no' => 'required|string',
            'cash_from' =>  'required|in:within_camp,outside_camp,pwd_died',
            'pwdpinfos_id' => 'required|integer',
            // 'selfie' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $campofficer_id = auth()->user()->id;
        $user_tehsil = auth()->user()->tehsil;

        $camp_center = DB::table('hcbop_branches')
            ->where('Tehsil', $user_tehsil)
            ->value('Office_Address');

        // $selfiePath = null;
        // if ($request->hasFile('selfie')) {
        //     $selfie = $request->file('selfie');
        //     $selfieName = time() . '_' . $request->pwdpinfos_id . '_' . $selfie->getClientOriginalName();
        //     $selfiePath = $selfie->move(public_path('assets/hc/campofficer'), $selfieName);
        // }

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'campofficer_id' => $campofficer_id,
                'card_no' => $request->card_no,
                'bvs' => $request->bvs,
                'bvs_status' => $request->bvs_status,
                'remarks' => $request->remarks,
                'cash_from' => $request->cash_from,
                'camp_date' => now(),
                // 'camp_photo' => $selfieName ?? null,
                'updated_at' => now(),
            ]);


        DB::table('hc_bvsrequests')->insert([
            'campofficer_id' => $campofficer_id,
            'card_no' => $request->card_no,
            'bvs' => $request->bvs,
            'bvs_status' => $request->bvs_status,
            'remarks' => $request->remarks,
            'account_no' => $request->account_no,
            'pwdpinfos_id' => $request->pwdpinfos_id,
            'camp_center' => $camp_center,
            'cash_from' => $request->cash_from,
            'date' => now()->format('Y-m-d'),
            'datetime' => now()->format('Y-m-d H:i:s'),
            // 'camp_photo' => $selfieName ?? null,
            'app_data' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Details updated successfully!',
            'account_no' => $request->account_no
        ]);
    }

   public function saveBeneficiaryInfo(Request $request)
{
    $request->validate([
        'pwdpinfos_id' => 'required|integer',
        'beneficiary_status' => 'required|string'
    ]);

    $campofficer_id = auth()->user()->id;
    $user_tehsil = auth()->user()->tehsil;

    // Fetch the camp center for the officer's tehsil
    $camp_center = DB::table('hcbop_branches')
        ->where('Tehsil', $user_tehsil)
        ->value('Office_Address');

    // If the beneficiary is a guardian
    if ($request['beneficiary_status'] == 'guardian') {
        $oldguadians = DB::table('guardians')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->first();

        DB::table('hc_updates')
            ->insert([
                'pwdpinfos_id' =>  $request->pwdpinfos_id,
                'beneficiary_status' => $request->beneficiary_status,
                'old_firstname' => $oldguadians->firstname ?? null,
                'new_firstname' => $request->fname,
                'old_lastname' => $oldguadians->lastname ?? null,
                'new_lastname' => $request->lname,
                'old_father_spouse_name' => $oldguadians->father_spouse_name ?? null,
                'new_father_spouse_name' => $request->fsname,
                'old_cnic' => $oldguadians->cnic ?? null,
                'new_cnic' => $request->cnic,
                'old_gender' => $oldguadians->gender ?? null,
                'new_gender' => $request->gender,
                'old_phone' => $oldguadians->phoneno ?? null,
                'new_phone' => $request->phone,
                'old_relationship' => $oldguadians->relation ?? null,
                'new_relationship' => $request->relationship,
                'old_cnic_issuedate' => $oldguadians->cnic_issuedate ?? null,
                'new_cnic_issuedate' => $request->idate,
                'old_dob' => $oldguadians->dob ?? null,
                'new_dob' => $request->dob,
                'old_address' => $oldguadians->address ?? null,
                'new_address' => $request->address,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'campofficer_id' => $campofficer_id,
                'camp_center' => $camp_center,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    // Update HC accounts
    DB::table('hc_accounts')
        ->where('pwdpinfos_id', $request->pwdpinfos_id)
        ->update([
            'name' => $request->fname . ' ' . $request->lname,
            'father_spouse_name' => $request->fsname,
            'cnic' => $request->cnic,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'relationship' => $request->relationship,
            'cnic_issuedate' => $request->idate,
            'dob' => $request->dob,
            'district' => $request->district,
            'tehsil' => $request->tehsil,
            'address' => $request->address,
            'beneficiary_status' => $request->beneficiary_status,
            'camp_date' => now(),
            'updated_at' => now(),
        ]);

    // Update guardians
    DB::table('guardians')
        ->where('pwdpinfos_id', $request->pwdpinfos_id)
        ->update([
            'firstname' => $request->fname,
            'lastname' => $request->lname,
            'father_spouse_name' => $request->fsname,
            'cnic' => $request->cnic,
            'gender' => $request->gender,
            'phoneno' => $request->phone,
            'relation' => $request->relationship,
            'cnic_issuedate' => $request->idate,
            'dob' => $request->dob,
            'district' => $request->district,
            'tehsil' => $request->tehsil,
            'address' => $request->address,
            'updated_at' => now(),
        ]);

    // Update BOP registration
    DB::table('hcbop_registrations')
        ->where('pwdpinfos_id', $request->pwdpinfos_id)
        ->update(['update_bop' => 1]);

    // Check if the request came from bvs_changed
    if ($request->query('source') === 'hc_accounts_submitted') {
        return redirect()->route('campofficer.campofficer_hc_bvs_accounts_submitted')
            ->with('success', 'Guardian details updated successfully!');
    }
    // if ($request->query('source') === 'bvs_changed') {
    //     return redirect()->route('campofficer.bvs_changed')
    //         ->with('success', 'Guardian details updated successfully!');
    // }


    // Default redirect for other cases
    return redirect()->route('campofficer.campofficer_hc_bvs_accounts_issues')
        ->with('success', 'Details updated successfully!');
}

    public function saveSelfBeneficiaryInfo(Request $request)
    {
        $request->validate([
            'pwdpinfos_id' => 'required|integer',
            'beneficiary_status' => 'required|string',
            'fname' => 'required|string',
            'lname' => 'required|string',
            'fsname' => 'required|string',
            'address' => 'required|string',
            'cnic' => 'required|string',
            'phone' => 'required|string',
            'idate' => 'required|string',
            'relationship' => 'required|string',
            'dob' => 'required|string',
            'gender' => 'required|string',
            'district' => 'required|string',
            'tehsil' => 'required|string',
            'block_reason' => 'required|string',
        ]);

        $campofficer_id = auth()->user()->id;
        $user_tehsil = auth()->user()->tehsil;

        $camp_center = DB::table('hcbop_branches')
            ->where('Tehsil', $user_tehsil)
            ->value('Office_Address');

        $oldguadians = DB::table('hc_accounts')->where('pwdpinfos_id', $request->pwdpinfos_id)->first();
        $oldFirstName = null;
        $oldLastName = null;

        if ($oldguadians && !empty($oldguadians->name)) {
            $nameParts = explode(' ', $oldguadians->name, 2);
            $oldFirstName = $nameParts[0];
            $oldLastName = $nameParts[1] ?? null;
        }

        $blockBop = null;

        if ($oldguadians && ($request->cnic !== $oldguadians->cnic || !empty($request->block_reason))) {
            $blockBop = 1;
        }

        DB::table('hc_updates')
            ->insert([
                'pwdpinfos_id' =>  $request->pwdpinfos_id,
                'beneficiary_status' => $request->beneficiary_status,
                'old_firstname' => $oldFirstName,
                'new_firstname' => $request->fname,
                'old_lastname' => $oldLastName,
                'new_lastname' => $request->lname,
                'old_father_spouse_name' => $oldguadians->father_spouse_name ?? null,
                'new_father_spouse_name' => $request->fsname,
                'old_cnic' => $oldguadians->cnic ?? null,
                'new_cnic' => $request->cnic,
                'old_gender' => $oldguadians->gender ?? null,
                'new_gender' => $request->gender,
                'old_phone' => $oldguadians->phoneno ?? null,
                'new_phone' => $request->phone,
                'old_relationship' => $oldguadians->relation ?? null,
                'new_relationship' => $request->relationship,
                'old_cnic_issuedate' => $oldguadians->cnic_issuedate ?? null,
                'new_cnic_issuedate' => $request->idate,
                'old_dob' => $oldguadians->dob ?? null,
                'new_dob' => $request->dob,
                'old_address' => $oldguadians->address ?? null,
                'new_address' => $request->address,
                'district' => $request->district,
                'tehsil' => $request->tehsil,
                'campofficer_id' => $campofficer_id,
                'camp_center' => $camp_center,
                'account_no' => $oldguadians->account_no ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        DB::table('hc_accounts')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update([
                'name' => $request->fname . ' ' . $request->lname,
                'father_spouse_name' => $request->fsname,
                'cnic' => $request->cnic,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'relationship' => $request->relationship,
                'cnic_issuedate' => $request->idate,
                'dob' => $request->dob,
                'district' => $request->district,
                'beneficiary_status' => $request->beneficiary_status,
                'tehsil' => $request->tehsil,
                'address' => $request->address,
                'camp_date' => now(),
                'updated_at' => now(),
            ]);

        DB::table('guardians')
            ->updateOrInsert(
                ['pwdpinfos_id' => $request->pwdpinfos_id],
                [
                    'firstname' => $request->fname,
                    'lastname' => $request->lname,
                    'father_spouse_name' => $request->fsname,
                    'cnic' => $request->cnic,
                    'gender' => $request->gender,
                    'phoneno' => $request->phone,
                    'relation' => $request->relationship,
                    'cnic_issuedate' => $request->idate,
                    'dob' => $request->dob,
                    'district' => $request->district,
                    'tehsil' => $request->tehsil,
                    'address' => $request->address,
                    'updated_at' => now(),
                ]
            );


        DB::table('hcbop_registrations')
            ->where('pwdpinfos_id', $request->pwdpinfos_id)
            ->update(['update_bop' => 1, 'block_bop' => $blockBop, 'block_reason' => $request->block_reason]);


        return redirect()->route('campofficer.campofficer_hc_bvs_accounts_issues')
            ->with('success', 'Details updated successfully!');
    }


    public function batch01()
    {
        ini_set('max_execution_time', 2000);
        $district = auth()->user()->district;

        // Fetch the initial user list
        $usersList = DB::select(
            "
         SELECT
            ha.name,
            ha.cnic,
            ha.phone,
            ha.account_no,
            bd.name AS district_name,
            bt.name AS tehsil_name
        FROM
            hc_accounts ha
        INNER JOIN
            bdistricts bd ON ha.district = bd.id
            INNER JOIN
            btehsils bt ON ha.tehsil = bt.id
        WHERE
            ha.batch_no = 'Batch-1'
            AND ha.pwdpinfos_id IN (
                SELECT
                    hr.pwdpinfos_id
                FROM
                    hcbop_registrations hr
                WHERE
                    hr.temp_block IS NULL and hr.update_bop is null and hr.block_bop is null
            )
            AND ha.account_no IN (
                SELECT
                    t.AccountNumber
                FROM
                    pwd.account_transactions t
                INNER JOIN (
                    SELECT
                        Accountnumber,
                        MAX(adate) AS last_entry_date
                    FROM
                        pwd.account_transactions
                    WHERE
                        transactiontype = 'debit'
                    GROUP BY
                        Accountnumber
                ) subquery
                ON
                    t.Accountnumber = subquery.Accountnumber
                    AND t.adate = subquery.last_entry_date
                WHERE
                    t.transactiontype = 'debit'
                    AND t.Accountnumber IN (
                        SELECT
                            account_no
                        FROM
                            hcbopinquiry_responses
                    )
            )  and bvs_status = 4 and bvs = 'yes' and card_no = 'yes' and ha.account_no is not null and
            ha.pwdpinfos_id in (select pwdpinfos_id from hcbop_responses where responseCode = '200')

       AND ha.district = ?",
            [$district]
        );

        $totalUsers = count($usersList);

        $duplicateAccounts = DB::select(
            "
            SELECT account_no, COUNT(account_no) AS beneficiary_count
            FROM pwd.hc_accounts
            GROUP BY account_no
            HAVING COUNT(account_no) >= 1
            "
        );

        // Convert the result of duplicate accounts into a more accessible format
        $duplicateAccountMap = [];
        foreach ($duplicateAccounts as $account) {
            $duplicateAccountMap[$account->account_no] = $account->beneficiary_count;
        }

        // Merge the duplicate count data into the users list
        foreach ($usersList as &$user) {
            // Add beneficiary count if available in duplicateAccountMap
            $user->beneficiary_count = isset($duplicateAccountMap[$user->account_no]) ? $duplicateAccountMap[$user->account_no] : 1; // Default to 1 if not found
        }
    // Pass both the user list and beneficiary counts to the view
    return view('campofficer.batch01_list', ['usersList' => $usersList, 'totalUsers' => $totalUsers]);

    }


    public function batch02()
{
    ini_set('max_execution_time', 2000);
    $district = auth()->user()->district;

    // Original query to get users' details
    $usersList = DB::select(
        "
      SELECT
            ha.name,
            ha.cnic,
            ha.phone,
            ha.account_no,
            bd.name AS district_name,
            bt.name AS tehsil_name
        FROM
            hc_accounts ha
        INNER JOIN
            bdistricts bd ON ha.district = bd.id
            INNER JOIN
            btehsils bt ON ha.tehsil = bt.id
        WHERE
            ha.batch_no = 'Batch-2'
            AND ha.cnic IN (
                SELECT
                    hr.cnic
                FROM
                    hcbop_registrations hr
                WHERE
                    hr.temp_block IS NULL and hr.update_bop is null and hr.block_bop is null
            )
            AND ha.account_no IN (
                SELECT
                    t.AccountNumber
                FROM
                    pwd.account_transactions t
                INNER JOIN (
                    SELECT
                        Accountnumber,
                        MAX(adate) AS last_entry_date
                    FROM
                        pwd.account_transactions
                    WHERE
                        transactiontype = 'debit'
                    GROUP BY
                        Accountnumber
                ) subquery
                ON
                    t.Accountnumber = subquery.Accountnumber
                    AND t.adate = subquery.last_entry_date
                WHERE
                    t.transactiontype = 'debit'
                    AND t.Accountnumber IN (
                        SELECT
                            account_no
                        FROM
                            hcbopinquiry_responses
                    )
            )  and bvs_status = 4 and bvs = 'yes' and card_no = 'yes' and ha.account_no is not null and
            ha.pwdpinfos_id in (select pwdpinfos_id from hcbop_responses where responseCode = '200')
            AND ha.district = ?",
        [$district]
    );
    $totalUsers = count($usersList);
    // New query to get account_no count
    $duplicateAccounts = DB::select(
        "
        SELECT account_no, COUNT(account_no) AS beneficiary_count
        FROM pwd.hc_accounts
        GROUP BY account_no
        HAVING COUNT(account_no) >= 1
        "
    );

    // Convert the result of duplicate accounts into a more accessible format
    $duplicateAccountMap = [];
    foreach ($duplicateAccounts as $account) {
        $duplicateAccountMap[$account->account_no] = $account->beneficiary_count;
    }

    // Merge the duplicate count data into the users list
    foreach ($usersList as &$user) {
        // Add beneficiary count if available in duplicateAccountMap
        $user->beneficiary_count = isset($duplicateAccountMap[$user->account_no]) ? $duplicateAccountMap[$user->account_no] : 1; // Default to 1 if not found
    }



    return view('campofficer.batch02_list', ['usersList' => $usersList, 'totalUsers' => $totalUsers]);
}



public function blocked_pwds()
{
    $user_id = auth()->user()->id;
    $hc_accounts = DB::table('hc_accounts')
        ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('pwdpinfos', 'pwdpinfos.id', '=', 'hc_accounts.pwdpinfos_id')
        ->leftjoin('guardians', 'guardians.pwdpinfos_id', '=', 'hc_accounts.pwdpinfos_id')
        ->join('hcbop_bvsissues', 'hcbop_bvsissues.id', '=', 'hc_accounts.bvs_status')
        ->select(
            'hc_accounts.pwdpinfos_id',
            'hc_accounts.name as name',
            'hc_accounts.relationship',
            'hc_accounts.father_spouse_name',
            'hc_accounts.cnic',
            'hc_accounts.beneficiary_status',
            'hcbop_registrations.phone',
            'hcbop_registrations.district',
            'hcbop_registrations.tehsil',
            'hcbop_bvsissues.name as bvsissue',
            'hc_accounts.remarks as bvsremarks',
            'pwdpinfos.firstname as pwd_fname',
            'pwdpinfos.lastname as pwd_lname',
            'pwdpinfos.gender as pwd_gender',
            'pwdpinfos.cnic as pwd_cnic'
        )
        ->whereNotNull('hcbop_registrations.temp_block')
        ->where('hc_accounts.campofficer_id', $user_id)
        ->get();

    // Get the total count of the results
    $total_count = $hc_accounts->count();

    return view('campofficer.blocked_pwds', [
        'hc_accounts' => $hc_accounts,
        'total_count' => $total_count // Pass the count to the view
    ]);
}


// bvs changed work





// public function bvs_changed()
//     {
//         ini_set('max_execution_time', 300);
//         $user_id = Auth::user()->id;

//         $hc_accounts = DB::table('pwdpinfos')
//             ->join('hc_accounts', 'hc_accounts.pwdpinfos_id', '=', 'pwdpinfos.id')
//             ->join('hcbop_registrations', 'hcbop_registrations.pwdpinfos_id', '=', 'pwdpinfos.id')
//             ->select(
//                 'pwdpinfos.id as applicant_id', // Maps to applicant_id in the DataGrid
//                 'pwdpinfos.firstname as name', // Name from pwdpinfos
//                 'pwdpinfos.cnic as cnic', // CNIC from pwdpinfos
//                 'hcbop_registrations.district as districtName', // District name
//                 'hcbop_registrations.tehsil as tehsilName', // Tehsil name
//                 'hc_accounts.beneficiary_status' // Beneficiary status from hc_accounts
//             )
//             ->where('hc_accounts.campofficer_id', $user_id) // Restrict to the logged-in camp officer
//             ->where('hc_accounts.bvs_status', 4) // Main condition for BVS changed
//             ->whereNull('hc_accounts.updated_bvs_status') // Exclude records with updated_bvs_status set
//             ->get();

//         $total_count = $hc_accounts->count();

//         return view('campofficer.bvs_changed', [
//             'combined' => $hc_accounts,
//             'totalCount' => $total_count
//         ]);
//     }

//     public function update_bvs_status(Request $request)
//     {
//         $request->validate([
//             'applicant_id' => 'required|integer|exists:pwdpinfos,id',
//             'issue_id' => 'required|integer|in:9,10' // Validate issue_id is 9 (PWD Died) or 10 (Guardian Died)
//         ]);

//         $user_id = Auth::user()->id;
//         $applicant_id = $request->input('applicant_id');
//         $issue_id = $request->input('issue_id');

//         // Update updated_bvs_status in hc_accounts for the given pwdpinfos_id
//         $updated = DB::table('hc_accounts')
//             ->where('pwdpinfos_id', $applicant_id)
//             ->where('campofficer_id', $user_id) // Ensure the record belongs to the logged-in camp officer
//             ->update(['updated_bvs_status' => $issue_id]);

//         if ($updated) {
//             return response()->json(['success' => true, 'message' => 'BVS status updated successfully']);
//         } else {
//             return response()->json(['success' => false, 'message' => 'Failed to update BVS status'], 400);
//         }
//     }

}
