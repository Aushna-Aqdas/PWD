{{--
  Verifier dashboard: "Account approval (Top-up)" section.
  Controller index() must pass:
    apWaiting      accounts opened with no row in sped_topup_approvals
    apApproved     verifier approved count
    apRejected     verifier rejected count
    apAtDeo        stage = verifier_approved (waiting at DEO)
    apDeoApproved  deo approved (deo_by NOT NULL and stage in deo_approved/admin_*)
    apDeoRejected  stage = deo_rejected
    apFinal        stage = admin_approved
  All filtered to THIS verifier's school (himmatcards.emis_code).
  Uses total, cnt, pct from the dashboard's php block at the top of the page.
--}}
@php
    $apWaitingMe   = (int) ($apWaiting ?? 0);
    $apApproved    = (int) ($apApproved ?? 0);
    $apRejected    = (int) ($apRejected ?? 0);
    $apAtDeo       = (int) ($apAtDeo ?? 0);
    $apDeoApproved = (int) ($apDeoApproved ?? 0);
    $apDeoRejected = (int) ($apDeoRejected ?? 0);
    $apFinal       = (int) ($apFinal ?? 0);
    $rejListUrl    = Route::has('sed.verifier.account.rejected') ? route('sed.verifier.account.rejected') : '#';
@endphp

<section class="card" style="--n:4">
  <div class="ch">
    <div><h3>Account approval For (Top-up)</h3><span class="sub">Your decision &rarr; DEO &rarr; Administrator final; uske baad alag T1 tranche queue khulti hai</span></div>
    <span class="tag">{{ number_format($apWaitingMe) }} awaiting you</span>
  </div>

  <div class="health h3">
    <a class="ht" href="{{ route('sed.verifier.accounts.opened') }}" style="--c:#d98b00"><b>{!! $cnt($apWaitingMe) !!}</b><small>Awaiting your decision</small><span class="pc">Opened accounts, not yet approved or rejected</span></a>
    <a class="ht" href="{{ route('sed.verifier.accounts.opened') }}" style="--c:#1e8e3e"><b>{!! $cnt($apApproved) !!}</b><small>Approved by you</small><span class="pc">Sent to DEO</span></a>
    <a class="ht" href="{{ $rejListUrl }}?by=verifier" style="--c:#c62f35"><b>{!! $cnt($apRejected) !!}</b><small>Rejected by you</small><span class="pc">Open rejected list</span></a>
    <div class="ht" style="--c:#d98b00"><b>{!! $cnt($apAtDeo) !!}</b><small>Pending at DEO</small><span class="pc">Waiting for DEO decision</span></div>
    <div class="ht" style="--c:#2f6fd0"><b>{!! $cnt($apDeoApproved) !!}</b><small>DEO approved</small><span class="pc">Sent to Administrator</span></div>
    <a class="ht" href="{{ $rejListUrl }}?by=deo" style="--c:#c62f35"><b>{!! $cnt($apDeoRejected) !!}</b><small>Rejected by DEO</small><span class="pc">Open rejected list</span></a>
    <a class="ht" href="{{ route('sed.verifier.accounts.opened', ['tranche' => 't1']) }}" style="--c:#1e8e3e"><b>{!! $cnt($apFinal) !!}</b><small>Admin final (account)</small><span class="pc">Account done — open T1 tranche queue next</span></a>
  </div>
</section>