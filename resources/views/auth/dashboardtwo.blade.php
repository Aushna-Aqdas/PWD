@extends('frontside.layouts.multiapp')

@section('content')
    <div class="container">
        @php
            $roleCardData = [
                'Admin' => '/admindashboard',
                'DD' => '/dddashboard',
                'nadra' => '/dashnadra',
                'NASHEMAN' => '/SNASHEMANdashboard',
                'Medical Board' => '/MBdashboard',
                'AMIS' => '/amisdashboard',
                'Assessment Board' => '/abdashboard',
                'MS DHQ' => '/abdashboard',
                'Vocational Trainer' => '/abdashboard',
                'tevta' => '/abdashboard',
                'DO Welfare' => '/abdashboard',
                'QA role' => '/vendordashboard',
                'vendor' => '/filesentrydashboard',
                'Directorpcrdp' => '/pwddashboard',
                'Secretary' => '/pwddashboard',
                'consultantdoc' => '/consultantdashboard',
                'Drtc Swo' => '/DSdashboard',
                'PAC' => '/pacdashboard',
                'PSPA' => '/PSPAdashboard',
                'assessmentrechecking' => '/assessmentRecheckingDashboard',
                'divisionaldirector' => '/divisiondashboard',
                'FocalPerson' => '/focalperson/dashboard',
                'thqswo' => '/thqdashboard',
                'employers' => '/employer/dashboard',
                'serviceprovider' => '/serviceprovider/dashboard',
                'minister' => '/minister/dashboard',
                'BISP' => '/bisp/dashboard',
                'user' => '/dashboard',
                'verifier' => '/verifier/dashboard',
                'HCBOP' => '/HCBOP/dashboard',
                'campofficer' => '/campofficer/dashboard'

            ];

            $roleCardTitles = [
                'Admin' => 'Admin Dashboard',
                'DD' => 'DD Dashboard',
                'nadra' => 'Nadra Dashboard',
                'NASHEMAN' => 'NASHEMAN Dashboard',
                'Medical Board' => 'Medical Board Dashboard',
                'AMIS' => 'AMIS Dashboard',
                'Assessment Board' => 'MSO Dashboard',
                'MS DHQ' => 'MS Dashboard',
                'Vocational Trainer' => 'Vocational Trainer Dashboard',
                'tevta' => 'Tevta Dashboard',
                'DO Welfare' => 'DO Welfare Dashboard',
                'QA role' => 'QA Role Dashboard',
                'vendor' => 'Vendor Dashboard',
                'Directorpcrdp' => 'Director PCRDP Dashboard',
                'Secretary' => 'Secretary Dashboard',
                'consultantdoc' => 'Consultant Dashboard',
                'Drtc Swo' => 'Drtc SWO Dashboard',
                'PAC' => 'PAC Dashboard',
                'PSPA' => 'PSPA Dashboard',
                'assessmentrechecking' => 'Assessment Rechecking Dashboard',
                'divisionaldirector' => 'Divisional Director Dashboard',
                'FocalPerson' => 'Focal Person Dashboard',
                'thqswo' => 'THQ Dashboard',
                'employers' => 'Employer Dashboard',
                'serviceprovider' => 'Service Provider Dashboard',
                'minister' => 'Minister Dashboard',
                'BISP' => 'BISP Dashboard',
                'user' => 'PWD Dashboard',
                'verifier' => 'Verifier Dashboard',
                'HCBOP' => 'HC BOP Dashboard',
                'campofficer' => 'CAMP Dashboard'
            ];
        @endphp

        <div class="row justify-content-center m-3">
            @foreach ($roleCardData as $role => $link)
                @if (isset($userRoles) && in_array($role, $userRoles))
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header text-center" style="background-color: #394a87; color: white; font-size: 200%; padding: 10% 0;">
                                <a href="#" onclick="setRole('{{ $role }}', '{{ $link }}')" style="color: white; text-decoration: none;">{{ $roleCardTitles[$role] }}</a>
                            </div>
                        </div>
                    </div>                    
                @endif
                @if (($loop->iteration % 3) == 0)
                    </div><div class="row justify-content-center m-3">
                @endif
            @endforeach
        </div>
    </div>
    <script>
        function setRole(role, link) {
            fetch('/set-role-session', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ role: role })
            }).then(response => {
                if (response.ok) {
                    window.location.href = link;
                } else {
                    console.error('Failed to set session role');
                }
            });
        }
    </script>    
@endsection
