<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HimmatcardController extends Controller
{
    $data = DB::select("SELECT 
    pwdpinfos.id,
    pwdpinfos.phone,
    pwdpinfos.gender,
    pwdpinfos.paddress,
    pwdpinfos.tehsil,
    btehsils.name as tname,
    assessmentreports.adistrict,
    pwdpinfos.firstname,
    pwdpinfos.lastname,
    pwdpinfos.cnic,
    mboards.name as bname,
    mboards.id as mid,
    assessmentreports.regnum,
    assessmentreports.fittowork,
    pwdpinfos.pmtscore
    CASE
        WHEN pwdpinfos.updated_status = '1' OR users.appphone IS NOT NULL OR users.apptaddress IS NOT NULL OR users.appimage IS NOT NULL 
        THEN 1 
        When pwdpinfos.phone in (SELECT phone from duplicate_phones)
        THEN 2
        When assessmentreports.regnum in (SELECT regnum from duplicate_pcrdp)
        THEN 3
        When pwdpinfos.cnic in (SELECT cnic from duplicate_cnic)
        THEN 4

        ELSE 5
        
    END AS priority
FROM 
    pwdpinfos
LEFT JOIN 
    users ON users.id = pwdpinfos.user_id
LEFT JOIN 
    assessmentreports ON pwdpinfos.id = assessmentreports.pwdpinfos_id
LEFT JOIN 
    mboards ON mboards.id = assessmentreports.aboard
LEFT JOIN 
    btehsils  ON btehsils.id = pwdpinfos.tehsil
WHERE 
    assessmentreports.fittowork LIKE 'No'
    AND pwdpinfos.pmtscore <= '32'
    AND pwdpinfos.cnic NOT IN (
        SELECT cnic FROM pwdconcessions 
        WHERE servicename  IN ('ZAKAT', 'kafalat programe', 'Job', 'Ham Qadam')
    )
    AND pwdpinfos.cnic IN (
        SELECT cnic FROM pwdconcessioncnic
    )
    AND pwdpinfos.id  IN (
            SELECT pwdpinfos_id FROM himmatcards WHERE assigned_to IS NULL
        ) 
    AND pwdpinfos.cnic = '$cnic'");
}
