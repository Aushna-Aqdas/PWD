    <?php
    $i = 0;
    ?>
    <div class="form-group" style="margin-top:20px; padding:10px;">
        <b> Select Month & Year:</b>
        <input type="text" name="date" id="date" />
    </div>

    <div class="container" style="">
        <div class="card" style="width:1100px;">
            <div class="card-body">
                <div class="row">
                    <form action="" method="post">
                        @csrf


                        <div class="col-md-12">
                            <h4 class="pt-2 pb-3 text-center font-bold font-up danger-text" style="margin-left:400px;">
                                DISABILITY WISE-DATA

                            </h4>
                        </div>
                    </form> <br>
                    <table id="myTable" class="table table-bordered red-border text-center" style="">

                        <thead>


                            <tr>

                                <th style="text-align:center;"><strong>Sr#</strong></th>
                                <th style="text-align:center;"><strong>Disability Types</strong></th>
                                @foreach ($date as $dat)
                                    <th style="text-align:center; font-size:9px;"><strong>{{ $dat->board }}</strong>
                                    </th>
                                @endforeach
                            </tr>



                        </thead>
                        @while ($i < count($types))
                            <tbody>

                                <td style="text-align:center;"> {{ $types[$i]->id }}</td>



                                <td style="text-align:left;">{{ $types[$i]->name }}</td>
                                <?php
                                $j = 0; ?>
                                @while ($j < count($date))
                                    <?php
                                    try {
                                        $data = DB::table('pwdpinfos')
                                    
                                            ->leftjoin('appointments', 'pwdpinfos.id', '=', 'appointments.pwdpinfos_id')
                                            ->select(DB::raw('COUNT(DISTINCT(pwdpinfos.id)) as c'))
                                            ->where('pwdpinfos.typeofd', $types[$i]->id)
                                            ->where('appointments.ddate', $date[$j]->board)
                                            ->get();
                                    } catch (\Exception $e) {
                                        // Do something exceptional
                                        $data = 'zain';
                                    }
                                    ?>
                                    @if ($data == 'zain')
                                        <td style="text-align:center;">0</td>
                                    @else
                                        <td style="text-align:center;"><a
                                                href="/dusd/{{ $types[$i]->id }}/{{ $date[$j]->board }}">{{ $data[0]->c }}</a>
                                        </td>
                                    @endif
                                    <?php
                                    $j++;
                                    
                                    ?>
                                @endwhile
                                <?php $i++; ?>
                        @endwhile
                        </tbody>


                    </table>
                </div>
            </div>

        </div>

        <div class="box" style="background-color: white">
            <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
            <small style="margin-top: 15px"><b>A Project of Government of Punjab</b></small>
            <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
        </div>

    </div>
    </body>
    <script>
        $(document).ready(() => {
            $(document.body).on("click", ".card[data-clickable=true]", (e) => {
                var href = $(e.currentTarget).data("href");
                window.location = href;
            });
        });
    </script>

    </html>

@endsection
</x-app-layout>
<script type="text/javascript">
    $("#date").datepicker({
        format: "mm-yyyy",
        startView: "months",
        minViewMode: "months"
    });
</script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
