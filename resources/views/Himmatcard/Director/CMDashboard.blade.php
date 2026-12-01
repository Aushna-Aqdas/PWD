<html lang="en" data-arp="">
<script src="chrome-extension://nllcnknpjnininklegdoijpljgdjkijc/bundles/enableVersionAnnotations.js?ver=7.0.12">
</script>

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
  
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Social Welfare Department</title>
    <link rel="shortcut icon" href="{{ asset('images/Logo png-01.png')}}">
    <!-- CSS Files -->
    <link href="https://cmdashboard.punjab.gov.pk/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cmdashboard.punjab.gov.pk/assets/css/label-bootstrap.css" rel="stylesheet" type="text/css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cmdashboard.punjab.gov.pk/assets/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cmdashboard.punjab.gov.pk/assets/css/slick.css">
    <link rel="stylesheet" href="https://cmdashboard.punjab.gov.pk/assets/css/slick-theme.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cmdashboard.punjab.gov.pk/assets/css/style.css" rel="stylesheet">
    <link href="https://cmdashboard.punjab.gov.pk/assets/css/custom.css" rel="stylesheet">
    <script src="https://cmdashboard.punjab.gov.pk/assets/high_chart/highcharts.js"></script>
    <script src="https://cmdashboard.punjab.gov.pk/assets/high_chart/drilldown.js"></script>
    <style>
        .cls_graph svg {
            max-width: 100% !important
        }
    </style>

    <style type="text/css">
        .lf-progress {
            -webkit-appearance: none;
            -moz-apperance: none;
            width: 100%;
            /* margin: 0 10px; */
            height: 4px;
            border-radius: 3px;
            cursor: pointer;
        }

        .lf-progress:focus {
            outline: none;
            border: none;
        }

        .lf-progress::-moz-range-track {
            cursor: pointer;
            background: none;
            border: none;
            outline: none;
        }

        .lf-progress::-webkit-slider-thumb {
            -webkit-appearance: none !important;
            height: 13px;
            width: 13px;
            border: 0;
            border-radius: 50%;
            background: #0fccce;
            cursor: pointer;
        }

        .lf-progress::-moz-range-thumb {
            -moz-appearance: none !important;
            height: 13px;
            width: 13px;
            border: 0;
            border-radius: 50%;
            background: #0fccce;
            cursor: pointer;
        }

        .lf-progress::-ms-track {
            width: 100%;
            height: 3px;
            cursor: pointer;
            background: transparent;
            border-color: transparent;
            color: transparent;
        }

        .lf-progress::-ms-fill-lower {
            background: #ccc;
            border-radius: 3px;
        }

        .lf-progress::-ms-fill-upper {
            background: #ccc;
            border-radius: 3px;
        }

        .lf-progress::-ms-thumb {
            border: 0;
            height: 15px;
            width: 15px;
            border-radius: 50%;
            background: #0fccce;
            cursor: pointer;
        }

        .lf-progress:focus::-ms-fill-lower {
            background: #ccc;
        }

        .lf-progress:focus::-ms-fill-upper {
            background: #ccc;
        }

        .lf-player-container :focus {
            outline: 0;
        }

        .lf-popover {
            position: relative;
        }

        .lf-popover-content {
            display: inline-block;
            position: absolute;
            opacity: 1;
            visibility: visible;
            transform: translate(0, -10px);
            box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.26);
            transition: all 0.3s cubic-bezier(0.75, -0.02, 0.2, 0.97);
        }

        .lf-popover-content.hidden {
            opacity: 0;
            visibility: hidden;
            transform: translate(0, 0px);
        }

        .lf-player-btn-container {
            display: flex;
            align-items: center;
        }

        .lf-player-btn {
            cursor: pointer;
            fill: #999;
            width: 14px;
        }

        .lf-player-btn.active {
            fill: #555;
        }

        .lf-popover {
            position: relative;
        }

        .lf-popover-content {
            display: inline-block;
            position: absolute;
            background-color: #ffffff;
            opacity: 1;

            transform: translate(0, -10px);
            box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.26);
            transition: all 0.3s cubic-bezier(0.75, -0.02, 0.2, 0.97);
            padding: 10px;
        }

        .lf-popover-content.hidden {
            opacity: 0;
            visibility: hidden;
            transform: translate(0, 0px);
        }

        .lf-arrow {
            position: absolute;
            z-index: -1;
            content: '';
            bottom: -9px;
            border-style: solid;
            border-width: 10px 10px 0px 10px;
        }

        .lf-left-align,
        .lf-left-align .lfarrow {
            left: 0;
            right: unset;
        }

        .lf-right-align,
        .lf-right-align .lf-arrow {
            right: 0;
            left: unset;
        }

        .lf-text-input {
            border: 1px #ccc solid;
            border-radius: 5px;
            padding: 3px;
            width: 60px;
            margin: 0;
        }

        .lf-color-picker {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            height: 90px;
        }

        .lf-color-selectors {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .lf-color-component {
            display: flex;
            flex-direction: row;
            font-size: 12px;
            align-items: center;
            justify-content: center;
        }

        .lf-color-component strong {
            width: 40px;
        }

        .lf-color-component input[type='range'] {
            margin: 0 0 0 10px;
        }

        .lf-color-component input[type='number'] {
            width: 50px;
            margin: 0 0 0 10px;
        }

        .lf-color-preview {
            font-size: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding-left: 5px;
        }

        .lf-preview {
            height: 60px;
            width: 60px;
        }

        .lf-popover-snapshot {
            width: 150px;
        }

        .lf-popover-snapshot h5 {
            margin: 5px 0 10px 0;
            font-size: 0.75rem;
        }

        .lf-popover-snapshot a {
            display: block;
            text-decoration: none;
        }

        .lf-popover-snapshot a:before {
            content: '⥼';
            margin-right: 5px;
        }

        .lf-popover-snapshot .lf-note {
            display: block;
            margin-top: 10px;
            color: #999;
        }

        .lf-player-controls>div {
            margin-right: 5px;
            margin-left: 5px;
        }

        .lf-player-controls>div:first-child {
            margin-left: 0px;
        }

        .lf-player-controls>div:last-child {
            margin-right: 0px;
        }
    </style>
    
    <style></style>
    <style>
        @font-face {
            font-family: "wticons";
            font-display: block;
            src: url(data:font/woff2;charset=utf-8;base64,d09GMgABAAAAAB0oAAsAAAAAN9gAABzVAAEAAAAAAAAAAAAAAAAAAAAAAAAAAAAAHIlCBmAAjEIKyES7NwE2AiQDglALgSoABCAFhAoHhWob2C91BGwcgBDmb+eICk5vFKVis5b9/1+SG2NEiUg9BK2txZLRkJaG0CIWnaG5MDWJeUSj/RuuU69+E8k63elDli8+/lh7hhiq4o3ksr+iSUpfrt0fU+QMcIfJ7Hkg9qu9/3cPMa26oicqTcQTFjURMsN0kmii2XTResvYnBd5VRDluwNgeNrmvwta8I42KQkLEaygLQzKGnMYc9OtdRnGKsxVORfdLjrdDzIAAGYGuyZh1XRz+f3aqM3FUoTESqxA4rA2/1sz1V8XJTvUgaUAOwQsCADd/Nq5SD1Kr7cZjXedsGFsbxDLZNhmqtP7+sOUNmYrpcwyCJ4YJE6IfzsRYP+/X8tiUbTaJLTHf9763MH0sYkkJiXgHSIhrqWNiDZSpJI6IWR6ZP7nTJseUoZ05O5NKCKLSv6fprv85Oj3qHBEGacHhENPoIBk2lFhkIywHaKaMHt+coqMZm3HOlXEIPUGUzwlos+OMfffSWuIo22IRoiKeC2k8f6MQAZkt88IgD1mVjxVNU1dDswMrsw5A/EvBuCwMZiZHB+0azQI5VQEfH9ItMNhPSdf+s0ruBK0hdrQHW4MP8F/2STyIvIR5UfzPLAMi9fCAkExnIdNELxiJg76TFhzNyJiThIUzXAtaSvS3BoWsJW3sFOpSsxGmd30NnFSyyZ2ghPKf5RFMAg2Z9C8RIEXVZHcBUlmDiBjGLOR4DtmtiCOaBIgP3FQJY8R5jhXrRmR8SHfYjVHSG4Fy0NYRZDeT1ykXLVpDPBy7RCbQeGn/tx9/rFv/eyqWnWpn4qsbaV9JBbjSWt6XjMa3bwhK919RfvmdUnR8x0huWPmFLS9djG+kdNaubWbIozWhTG1/M3PjKWEYTMnsYpmQxxSTWbJ5jPg6onpYTwuWGT6umXuoEaZsb7Pp8x4FbNrxuDGJxOkRLiagrRfY7xMWgbC3CTmqws6knyPWKazZglrREoXx2RqcQTiukmLrq4ZyAoadiIClnuYnKzldw87ysMiZh5GrLh9VgxvP7eO/Un5w3UENV8V1nD3QRHqoMS4gvndjUuCfN8q+bgXXDjG8+c4sJrTymxkVluQCVTxLIME8B2/OUid2gDzecLqYe1+3IiGiwNM8/1d7PbZ4RvZLa3NDiHjSGsLMhXxArd1r/3two3C1fsRv41ZkabGlXpLfBR2DibMKDc+u7ZRo06DFh2i4a3giQKwPxq+xIPN9wffQSwIQciJ8F/QNlY94m3l2yP/AQNRvYM7AtkvAQVABLjmBofCivypoIi9m73GFuB9VTQ4BJwQY8NOmrTo1K3XpAVb23s8yntFHa0HTVvadoo/G8io0aLG8gXXg/BjneqV+GrVrE3OXocWMXdx4gFMlA67FNkpU2WWOMne9szUUZ1bzopZLncaceBRKh+/gKCQ8Hx3VExcQtJKfpEzsnLyCopKyiqqauoamlraOrp6+gaGRsYmpmYg2MHP0NRZX9L+hoZOkhtEvW2xxkVG39bl8O8vq0olTpAt5PR4uVW7BOf2gRfoOl0oD9GECnSiEvWoQglQjXbUdLfKOvDNYOEAbejozqmMqu3u9tCBXrRgEDFgCI0YRhwYQQYYRR4YQwPGUQpMoByTKAKmUYEZlGEWVZhDCphHAlhADZaQBZZRCKwgDawiCayhGuuowwZuAZuoxVZLMdgGaCMwR4KQYCQECUXCkHAkAolEopBoJAaJReKQeCQBSUSSkGQkBUlF0pB0JAPJRLKQbCQHyUXykHykAClEipBipAQpRcqQcqQCqUSqkGqkBqlF6pB6hcLjM/GMpxz2c0/IQH4N3YcEo80DIJdwm1kY8EUALwXSjbwEGyYUOAkXm5q7sJuzvUzs7Ik/U7zrvjsPbCG0MK1OCBzrRAf6Yh6C0YYd+u5mLq1KqVT6oF6bmLSrNYtvXhkuBAWllPkP3R1WS4GUWgv71hDhdNyMpo2Zw2yhMcty2AYyi7fVtPX6PXq9WliI/mr3g5Iy8z92OyjQtFEBkjUDjGgHKN76NO+rLX4+/7me+3Tuy+z9Fqh22zSbSDaOqye/m18fyYe/6N8eS3H0DRhHwKVhOCqbTdNuq1ZLNxowFA35fMjIDThXcNxiPS7MI4SLb1GH/JcMFrkoUC1KseCuu4jiS4O0BRg60DjDd7Izu0EsPZ3lF7KMThJBBqU7cEp9fSytJW28IxnzNaTU+73pVCZgN0RSGZYhPJlJpXO7qSJDukuwPTy37yNOaF3HEFasYMgfU/y77TzPP1bib7cZKOXvNe0reoJVvsC6puqEcDsyjMtoGKb1BC5iU5UOJT0jCcYskk4YDKpD8gdCO0xTl8jLmCrqkAk3dVXTiawSLpPnqtJNlZ4e7AITAf9+ThtqxqGBSWLaO1jVTInVF6rmrElhJbBayIJg1HG3ub5grr/D18dxBDhgKjDiGM0MML/Rwlg3einWLx8iNBSlEYY0ko9eXQH8+xMNpTz+7biqEGJKiOFc/UF34YZnjsgWs/lOx3r9Xu2vVja81im7quuezSNm4ovj0fhXrL+7n3+p5Qm46IR5JE+EWSfpbS+Je2JQ1rMYiidJR4upYf9Ii9InWsgQoTTsIwinzJQIHapx3TiN+ACeJ6Tj5E+VAfAM7HkWCI6GYG1tURipPA/j7AIILfiBYmLEJW4Uub1IuoCJOdV61hZI8YkYu1GAESpO7TiHeELSYXiRhW5QXhnrf+S/5n+4yZUCRiiePQpzMnos2QW35lJlomtblNWhjEwMotNinUcIA0EFYgTZJYThfZFnIrfzLK1AmAuXcBRLxggSdBGQoc6jC4EaHspUGY6I8d2wWBBvqmiCKucgTq4A72Y9QjdaefNNEdNc1NeFmvTWVARxflzMhviAAmnKL/QU7vbEnvLsMYzjnZAYyXfmb93ucp1kXAlqawULW1/1jIV+GZB67UDLQgpvgkEU+3U/RhAaZS1CaFS+U6I+N+qLSiYtszIF3BHjpu3SCz+u+/We2O8p9NwdW6Do0q3ORmWCOpljvRsjC8FyvBSjwXDWQoVpRjId6QPPLiJh466lzUkrrGOZVKsjFAqDSDqURVdI7fEnVBubCybyvQ3W14UAbvc8xNS0bBieuNZ5rbdBmwmhcQaywMVxlJ2Al3i520PJwnFhsajLNUPeXc33FEaKHkRA0m0hlkzFYehZv1B40MhfsS7BkYs/7qRWgdw2gcQqMUsqU3zvRqs98uaMgh/T6NJ5cISRrD7nWiPrJAGpTFyZEh+y54loc7jR/RdvYfOdvnT66lKgzVtHlYYL+peH8tG06rLqLtf/f8rXUx48sdkzwfqX7NTptd+oareJ+XVS/XfisjVTB5ZWhGTnzt3/TX4/vc99LpnKVvIUFi7ISUnWxJoe0N0OHBzpGM+yM5OPD/5g0JHOi4DdwmldA5S8pCt0ttWIbg0jsm6WNCD2xJZSbkOHUhYz1sg4IVAukANOUU+wpWZ+bd4drU8F9IF89CvJcLuI/lChGrHOSI0PXeyE3F10nHXXsBQI1vZjRDjKAKRRhpuJdqYlpVwLGMpGQ7da0MD4o217iewyER6gVonX/l59TQLzL5JvxzXooBYvvwf1v/lXZqu/EtMea/uPPa43Nb9PqT0WrsJgJEM8SNsDIq7U9RQll/Xdyp5Mfph8unbnirnubpSorwoXmpXA5o5QIRq1MJTuvGnSwNgVVv4KnIlvdnNbRvM6ig7Nd/W57qmqOYAEPyGrhJg6AD7yQkj7dhtKgc8E/bLgA4LwZWDO8IhA2U5+SeyiBwGfhQ6jQb3LuY0dL9UNcb+94TPb++Dni98Yj9//pn95+xDJ5jpUlce+hcth8fvp330oaFcO5AxNLTp7jQ+s+Afan0HE2XR2AKXYS3LOhIKsIDbuC/W20FDXlC+4VRf0wpdLk6lvFrxY1F6z782Ur2c8gD82NumF8lOjp6w9zgHVTTtRaCp7kpUz+e3CZFxhyoMVk18ufdsYdUQ3GlO8qSleIewr+W9WfD3jok1UrVYmXRDIThZFuhwfa48n46gMMdbW488nnyJrhpF+1cOt9UVMan74+kQRx4SYCLFnkzwUGe3oPqq8EWI6XVybMJ9jOreYXcinst687BpOp4lF1fHzGBELKlOWsBl8ZIHXJvKryhqV78zX6r1+e4KGTqg78Aa/TAwvYRGrmnaKFd3ITIyVx8knxlsWHGWICRCIpDDlYh/lwMQBV6tsQ7SvtploRWxwx0tJDJuIlsFg7S1Hgy3A0sHKX4Fh09ByGGTcZdAusPkgGUPUxbpT9mNLwB7YUTfv5Fs9efHWZTZGNYhyYVkUdibP42mYSYt2LK/9lsOgvvtL//INIl2FECGsE9RxDyoyKNWQRl8UBzsIBO1HBHJvgDm82R45QdJvsudMUObHCr9HDdy0Czjf7F48WvMRNwZTN5U2LtI1U1aXcVQBsG3wUSvhfxMYQoqzw7NCQ7PCLLvCskMzs964sJ0OBK4dwrJ3hVlCs7JCs8NHfSpemXrWnGA+m7qyeJ6/LSw9bfTotLkOPC49bFcu6xL8zNHm/EyNewIUWGn02rp6Q32dHtSha+eEmTDHzi24HDj7Rv0mZWKz91yDeaI7d7ItfgAQPnky17umhrp2xg1zwHJ5gWJjUu/ExN7JmdbadfxF7VW7d6/Rd/50P7xdzZm7Ea1EDbGQKRTUGNeubXz86PHjBjC8eObMzwcOzF/wPwge+amid8n7NHUqwBdElySWtCa0+uCXanV8nL9l+X2mrd8m3jVdqw7Ia6JL+LhPa0JbSUFC7qDCLl1buY83Gh4/fvJ4BHg8GQFLEjx5Ah5POux7dnaLg+9NR6wROeHhORHWwwTacU64NeIwo0vcbCaiXeaEzRapNveHVtoa2//IlWpbE9LBfS6Fv1683pl/Cx8hHoFfczrbxFHizp2+wi7NyWsUhcBBnYyurdiZ61Jjof0BmHlCqApoDDDOmPGOMEPbSOqeMyZTE8PIeNcjwhb1ms/ulNOIG1g1StYG9355duc1HWsjlG9gA4n5ii8VLFGVbNlaP4CnNw2M7RXtcsW44572ihG4YGsHD4oF1ONU+uC0SaGJW7bgEvyiXBO53xFslhuNcnNwB4EKFEaFuQNYYWIIBaGwm9wUbJ5UUivOqnI69U6TucoyyORMd3KyysdICARMSyQOUxBm2mYNOPasBjErNW2U8glpKRFLI8wpE6jlrQH/bO3N3ZE73HgoY+Je/63/BDz1p231t9rrQ/tbRFN6tXml0ChFH8HdO+5GFOpeHxlfJIUd9zS2pd6c3JIO2va/h3kn8hP7ukcLu2rykvtRRtnIzgXnl/4+m6SCsIMVvckYU93kP3tQndW7/193Dyqpl/E8DlSzWj4qDnAuchIuRYJf27ITt/7cCicotgHKh1/efTygAKWTIKaUGBbAk2QqCSQizNT5kBAGlqTgDIg1mdQV81CdTiQRA2f5DhTRanAURslRCJRZMIaLft/6MkI4JJOZWJFqTAhH4hw0iIRCMMBgwi4jDssivCNiWGINpoVVURCEwgQyMXVADBSEYzgBxkT66ChpcUpxACARxgfIh+eOyO0jR4p6ZbtJPv55LPQHa2Txn3xhPelgNgS1SFuCGr5RDuAHWKH9KG6FSU+izMX9eVYebsPJmcHccVxq9EsSNkI2HCO9jKZTLuAHmAfrthSpmHgqN9Wb6R3IDXRyrVy67DXJG2GF8UIp0xgd1JGEMO4OhaqJY/D+3BYMKQ1IUuL0aZfyFTTWCFl90HBmb1IHGYsA7ztY7LFpRSk9XIbGErabtFuJ2c38X/RQu/ymS3gQsZpbvCOtf1pR3+fUuiHawcLBOlFFH8mYwpv7mrt5App3AD/XLBlu0F/Lm9tckT9t/OkBxfx1rbHDofixGOo2RSPBNAqdE96fCVnSe2t0ujzKfKDHyls2Tu8xti4ZMWiZ1E3TPXXLWkTMknsxxqaiDDoeIh/8nsN8eqPs1Ewj6HtoT/mUoZMg8p21vaejd2MG7q8fe7VP0q+4jHyJUIQzWT48OpUmKzA2l461hI9bYgbyE6GVxysbc4Q5f8zCS8K40HJXl8USB+riYqfWpdZl1aXUdafdtrmMNR7es6tI/FHmUMoBRQ3a6Nv43Acqgvs2dnc3Rv824P2WUePv1TD0XoYo28nWy0xzBA6URItEgpXnNcIcPIOaxzLuPWppmjLB2P/qQ2+KxdQ8dPuOk3WhzzZBH0X8VVK7b6OuX3qSlg+h/iXUfAQkcAx51l17LnZuRodBcKnIxi2/ot/89F3t7htHB5fWOBoGlJGpCMmeSWMzoCRZRsVkIh8/3Nie8IOeDVnr2/DVj6bV33k2UVxb4TBGVyUl+Kp5TE7UuoWC9NQZ1TMWrVGXrcibW7r97EDX4lljJ55lZgimUJphrGedjqVnpU8aqO2XktJPOxAmcHDBZpDgqleVJoFCgTUwZ8LfmOz+plPgfyyxc9vsvQ9enT//6kHH0m3ticf8A32JyLZjCPFaf43K7lBphDcXTLkp0thVH1FNeCKRf/zDhz9dz/7MobYriInENoH/tsR2+SW66G5DDC8rNFwTIWcG/KiUuaSF06cXSl2yiwQCd+fSQpnrIkd82QVXT8/YsV5en16dak9RsHYSXcK4TtfQAaNHX2dIGPU8ja5hANbhNIaE/jFQh+ZCBISSVYkh8NQRMAGmG1ZgSNOsSqKoHHbD3iOcSSIOUkgMKkwMYle5sh0GfFk1bPHfHE3OXzFb7DF4ggMCU7oEsYKu5MDWZ8ZdeCMzltmIb9s8XwtNm/SCrpTAt7zFVPVSzlYi/8hktzpYW0+Nm8meiwrWzxqjiZdOcpEC+sIklDHOkooThLlEoYtJRJkD7VaRzJa/KnbVnf6rvFcBSvJucPrmSCJWRUhyQGFKRK5Smes2ILZkp1MB1cg8rRwzFw/RCvTCrMKs0PTQkPDI2goCDi46tDBLL9QKiodg5v3CDSkbhCC2TCnTBwVOeOk9Vmo56sBfyJcTAoP0WXrzyOhWUXReyvLzj5lBeos+ff2WvJRoUWv0SLO+43VyazLN4+X28gD/sN/CJZ/xW/ijxQNm/wwSO4qjthqLHWLj2bDeRGEZ4ka8h9vbb4iwgCAxyqrqkY1zLv+fjvLMrT6I6rgAnpuXS2EtxMjSxmDs+J3f/odV0Mj+AMYm82EEnrcDYgLlAFDsfmh5OmXjjBmMHYzFMyZuO4Yyl4jLeoLI1H//XVbUF4LGcUxDE0NZobeqf1tNCoNcblCYrOnhxjH/lqahW7Bi6b9jwo3pVliSGwxykwKo51fW5tQ+zI48r1wx8c5ts1ZarURf67psh1bWLsPysZyQYxmldIh1OrFDmZpSnWPCKrH2XpwpZ62YqhQ7dDpHmL1i89fZowUjOxtSGjpHCqKxzv1tNTLPup9RNrEs48t9UWRCXGlZfC2BXsiESNF9UH7jSfZuOUaWh91oq8gZfB8vfhgLkaKor447S8BCQztF3cRejvJ2THJFKrR1lJg6Fg0VLJtRqw6mPxpOlA1BBiP4tFKjiKuqIIVUJN5b3sjqQrGMOfk7lvuOh5GlPufnOJLJV7H8K3KIGNl9f09FT8BloY2uLgbvAF8BUDJIOm8lvh8iwxojX5s28y62AQ/ly6b+kaepDepGDB/ujrerEvM1GXz7iBEFfulqZ6LKGlsyDGbiy27zPOH04rmvt1oRvcIYzNczHY6rpVwvY6X4aAwiK5OAX10ReUraIyI2qQDBMmg9SFpuWshguD5bsuRSRA4nk5dbFqHMy1PeUXVHynM83MwFWZsOqewLVNd+YOycZENYTObEDBqickl/f2CUkTpIzaRWIqOMfsslFaK0jMyJMWEGU7OFYjOFR3sSW2fTQZKa6U0PyMyI35gv9skbNcHLFUV3Daoa7LPLLM6Iz2RirAz1WVzAHzShaAhfuCQjLhO/tPRjTic32j7tYm27xTVNggMp9HaAgy/PnKkcomVrh1R2yjpLSl6x2mRtrPflJZ0yp6xzZfurEkg4c0aEix8S78Wl78BIQ2DjrdnZt7obYvyWWfYrPaDp+9RBj8dtL2XrIvMg9vLY5KrEyj5JVcl/qpMrk25BStWflGoBgJ35pyq5z8R8cnVkMKxGdA9xgpiAP9TDo5HA+o8nKsnRIWqU7yVBgzQEtVIIwkXFWu/lEHwssBaiuXRKnA0bUH8jnAdjVnNiOKJxvkIvl+tz5Qa9TBFgUusTwWowqI/+kf6hfoQyrNRoCswkZIBAVhUBTsn4QSCvUv9R/0k/MiBLOpiX6+sKStyRflEaFC08Zngocn3kfuKSOM0k/eI4JJgBIw1NQ9xxJTExJXHuZwRCJV/XHT9jXrP2wXaH3b7sr+MvQDumT3hf653mZTKX7+64ysoUMSElPzFIg5W7ZyNESRbVwU4/f6xn88I5abOufcR8s3uvm3L8xKmmMHgp+F8dvyq6Yvk6e//0ZCsfJtLdFAsDYSVIjUTrqT0PO68QWgDL/Ur/7FRx1XTl6T/No2zYy6ODh9Y4WgbWUGgoOT+bzmEwk3hFwyYTfdSP2xYl/BzdB3I2bGTuftTe/PbpJM3UCofJVJWd4Kfhs7jR+1pEWdaZo2cu2q0u2+aeO2THnQkDNs0eO+89M1s0jboUYpbsMbLNnKzKl2flyp5Cp8C+wAz80ZGTH3a+qR/pwBUP+EnrI3okZEO+RfSkA/4YRIWP5EBb4dHJlZBoGAZ/Qhjx8BSe3o7YgFwPNQfZEGE2fApOB/IY0qG/jhCBzEDqUh+Ar3Wgq44mqFCpCgfPQxgej34f8hRS58G/dHV+S7bDq/T+yCkgl8K3RnfBQzz/6e8gCSRhCSybIkRWJGdC3gyFdyP30y4jC6pUAiMqpUdugW+QZUh/8jy0nxyHBAY9Q9qy4TOIymOaXKnzQh0Zvqv+u/H8wPlZfVm9vJN+kmnIG4CgYsrzwxM3Sn1p8SVkAAMwVOnJv/FMHg+/wb+7RjkWTQj7woWki+tF1hR5DWhvlfWgnZCs0jPJrSn8SU3DVdFqfxx+ZQgA4IBkgAE8DACg0nQAPJCKgdO3IBUCJGEO/D09mnRQIK4MBerKCSYAGvAPJgISkAdTQShQnpgGWKAIIABCKQACDNC/p4BdRysQ10YF6tocTABcsDqYCBhgfzAV5IOz50IDMsjv5jQYpvKBvkaQkWp9pB+UEpiaE6WKeRK3SCigaJvhpCmdP1V1jRNOzQ2TYozcZOE/NHrYquazo4hK3jt3aDgNeg2GqXygrxGE30BC+INSCDXcvebk8DhfccuRSHhQtNrhJC5fOn+qVOuasLJwam7kKEEUCeI5l/n8HxqiP2wl+Hx2RDtyotxhxdHJPrkHo1HftpOGxAjESZAkRfqfnT93R54CRUqCKMmKqumGadmO6/lBGMVJmuVFWdVN2/XDOM3Luu3Hed3P+/3lFZVV1TW1dfUNjU3NLa1t7R2dXd0hBhKM4Uo6A9auGxD7gSX845WAnzdQKsQ506IZLceCzwQxLuxNdMI0azhPliI6LcOGkli0rFju6TL7EudQhGUexxnILjpEOwQz2nAhRrRXIuh8aaSfdYHsvGMpwtqsD04XvcDkiT3Pbc/hdz54YsHZQI5XIjpVjGdjNozkdrhF/IGGU0KyoIGpbGaoP+A15fYDewmKcxmK4kwOtJAFU6hpbVP8ChVCXEns8qbGuCMF7dFT8K0esOgSq84aXqUX/qzeY9FCOy9oWgouyDx+VaRo7UXnhc0IdbMgKWUbvB5DyhHLYkHVQL4slJYl3dKiVmUJEJe+KYakgrfzlaLkSz7bg9D6L4vVSnhRVZnIMWCwiihLfEBF8O+KF7VGPiWdbKJ3yRk69+TXjRfXvl0EAAAA) format("woff2");
        }

        .wticons {
            line-height: 1;
        }

        .wticons:before {
            font-family: wticons !important;
            font-style: normal;
            font-weight: normal !important;
            vertical-align: top;
        }

        .wticon-account:before {
            content: "\f101";
        }

        .wticon-add:before {
            content: "\f102";
        }

        .wticon-cardResizeDrag:before {
            content: "\f103";
        }

        .wticon-casual:before {
            content: "\f104";
        }

        .wticon-check:before {
            content: "\f105";
        }

        .wticon-checkSmall:before {
            content: "\f106";
        }

        .wticon-chevron:before {
            content: "\f107";
        }

        .wticon-copy:before {
            content: "\f108";
        }

        .wticon-copySmall:before {
            content: "\f109";
        }

        .wticon-dismiss:before {
            content: "\f10a";
        }

        .wticon-downChevron:before {
            content: "\f10b";
        }

        .wticon-error:before {
            content: "\f10c";
        }

        .wticon-expand:before {
            content: "\f10d";
        }

        .wticon-feedback:before {
            content: "\f10e";
        }

        .wticon-filledDownArrow:before {
            content: "\f10f";
        }

        .wticon-find:before {
            content: "\f110";
        }

        .wticon-formal:before {
            content: "\f111";
        }

        .wticon-gift:before {
            content: "\f112";
        }

        .wticon-grayLogo:before {
            content: "\f113";
        }

        .wticon-grayW:before {
            content: "\f114";
        }

        .wticon-ignore:before {
            content: "\f115";
        }

        .wticon-info:before {
            content: "\f116";
        }

        .wticon-leftChevron:before {
            content: "\f117";
        }

        .wticon-logo:before {
            content: "\f118";
        }

        .wticon-love:before {
            content: "\f119";
        }

        .wticon-noRecommendations:before {
            content: "\f11a";
        }

        .wticon-paragraphRewrite:before {
            content: "\f11b";
        }

        .wticon-paste:before {
            content: "\f11c";
        }

        .wticon-pin:before {
            content: "\f11d";
        }

        .wticon-premium:before {
            content: "\f11e";
        }

        .wticon-premiumDetail:before {
            content: "\f11f";
        }

        .wticon-premiumFull:before {
            content: "\f120";
        }

        .wticon-recommendationLight:before {
            content: "\f121";
        }

        .wticon-recommendationLightCard:before {
            content: "\f122";
        }

        .wticon-recommendationLightNoSuggestions:before {
            content: "\f123";
        }

        .wticon-refine:before {
            content: "\f124";
        }

        .wticon-rewrite:before {
            content: "\f125";
        }

        .wticon-rightChevron:before {
            content: "\f126";
        }

        .wticon-rocket:before {
            content: "\f127";
        }

        .wticon-sentenceExamples:before {
            content: "\f128";
        }

        .wticon-settings:before {
            content: "\f129";
        }

        .wticon-shorten:before {
            content: "\f12a";
        }

        .wticon-tutorial:before {
            content: "\f12b";
        }

        .wticon-Unlimited:before {
            content: "\f12c";
        }

        .wticon-unlock:before {
            content: "\f12d";
        }

        .wticon-warn:before {
            content: "\f12e";
        }

        .wticon-WordtuneButton:before {
            content: "\f12f";
        }

        .wticon-x:before {
            content: "\f130";
        }

        /*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL3NyYy9jbGllbnQvc2hhcmVkL0ljb25zLmZvbnQuanMiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7Q0FDQyxzQkFBc0I7Q0FDdEIsbUJBQW1CO0NBQ25CLDREQUFpeVQ7QUFDbHlUOztBQUVBO0NBQ0MsY0FBYztBQUNmOztBQUVBO0NBQ0MsK0JBQStCO0NBQy9CLGtCQUFrQjtDQUNsQiw4QkFBOEI7Q0FDOUIsbUJBQW1CO0FBQ3BCOztBQUVBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQjtBQUNBO0NBQ0MsZ0JBQWdCO0FBQ2pCO0FBQ0E7Q0FDQyxnQkFBZ0I7QUFDakI7QUFDQTtDQUNDLGdCQUFnQjtBQUNqQiIsInNvdXJjZXNDb250ZW50IjpbIkBmb250LWZhY2Uge1xuXHRmb250LWZhbWlseTogXCJ3dGljb25zXCI7XG5cdGZvbnQtZGlzcGxheTogYmxvY2s7XG5cdHNyYzogdXJsKFwiZGF0YTpmb250L3dvZmYyO2NoYXJzZXQ9dXRmLTg7YmFzZTY0LGQwOUdNZ0FCQUFBQUFCMG9BQXNBQUFBQU45Z0FBQnpWQUFFQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFISWxDQm1BQWpFSUt5RVM3TndFMkFpUURnbEFMZ1NvQUJDQUZoQW9IaFdvYjJDOTFCR3djZ0JEbWIrZUlDazV2RktWaXM1YjkvMStTRzJORWlVZzlCSzJ0eFpMUmtKYUcwQ0lXbmFHNU1EV0plVVNqL1J1dVU2OStFOGs2M2VsRGxpOCsvbGg3aGhpcTRvM2tzcitpU1VwZnJ0MGZVK1FNY0lmSjdIa2c5cXU5LzNjUE1hMjZvaWNxVGNRVEZqVVJNc04wa21paTJYVFJlc3ZZbkJkNVZSRGx1d05nZU5ybXZ3dGE4STQyS1FrTEVheWdMUXpLR25NWWM5T3RkUm5HS3N4Vk9SZmRManJkRHpJQUFHWUd1eVpoMVhSeitmM2FxTTNGVW9URVNxeEE0ckEyLzFzejFWOFhKVHZVZ2FVQU93UXNDQURkL05xNVNEMUtyN2NaalhlZHNHRnNieERMWk5obXF0UDcrc09VTm1ZcnBjd3lDSjRZSkU2SWZ6c1JZUCsvWDh0aVViVGFKTFRIZjk3NjNNSDBzWWtrSmlYZ0hTSWhycVdOaURaU3BKSTZJV1I2WlA3blRKc2VVb1owNU81TktDS0xTdjZmcHJ2ODVPajNxSEJFR2FjSGhFTlBvSUJrMmxGaGtJeXdIYUthTUh0K2NvcU1abTNIT2xYRUlQVUdVendsb3MrT01mZmZTV3VJbzIySVJvaUtlQzJrOGY2TVFBWmt0ODhJZ0QxbVZqeFZOVTFkRHN3TXJzdzVBL0V2QnVDd01aaVpIQiswYXpRSTVWUUVmSDlJdE1OaFBTZGYrczBydUJLMGhkclFIVzRNUDhGLzJTVHlJdklSNVVmelBMQU1pOWZDQWtFeG5JZE5FTHhpSmc3NlRGaHpOeUppVGhJVXpYQXRhU3ZTM0JvV3NKVzNzRk9wU3N4R21kMzBObkZTeXlaMmdoUEtmNVJGTUFnMlo5QzhSSUVYVlpIY0JVbG1EaUJqR0xPUjREdG10aUNPYUJJZ1AzRlFKWThSNWpoWHJSbVI4U0hmWWpWSFNHNEZ5ME5ZUlpEZVQxeWtYTFZwRFBCeTdSQ2JRZUduL3R4OS9yRnYvZXlxV25XcG40cXNiYVY5SkJialNXdDZYak1hM2J3aEs5MTlSZnZtZFVuUjh4MGh1V1BtRkxTOWRqRytrZE5hdWJXYklveldoVEcxL00zUGpLV0VZVE1uc1lwbVF4eFNUV2JKNWpQZzZvbnBZVHd1V0dUNnVtWHVvRWFac2I3UHA4eDRGYk5yeHVER0p4T2tSTGlhZ3JSZlk3eE1XZ2JDM0NUbXF3czZrbnlQV0thelpnbHJSRW9YeDJScWNRVGl1a21McnE0WnlBb2FkaUlDbG51WW5Lemxkdzg3eXNNaVpoNUdyTGg5Vmd4dlA3ZU8vVW41dzNVRU5WOFYxbkQzUVJIcW9NUzRndm5kalV1Q2ZOOHErYmdYWERqRzgrYzRzSnJUeW14a1ZsdVFDVlR4TElNRThCMi9PVWlkMmdEemVjTHFZZTErM0lpR2l3Tk04LzFkN1BiWjRSdlpMYTNORGlIalNHc0xNaFh4QXJkMXIvM3R3bzNDMWZzUnY0MVprYWJHbFhwTGZCUjJEaWJNS0RjK3U3WlJvMDZERmgyaTRhM2dpUUt3UHhxK3hJUE45d2ZmUVN3SVFjaUo4Ri9RTmxZOTRtM2wyeVAvQVFOUnZZTTdBdGt2QVFWQUJMam1Cb2ZDaXZ5cG9JaTltNzNHRnVCOVZUUTRCSndRWThOT21yVG8xSzNYcEFWYjIzczh5bnRGSGEwSFRWdmFkb28vRzhpbzBhTEc4Z1hYZy9Cam5lcVYrR3JWckUzT1hvY1dNWGR4NGdGTWxBNjdGTmtwVTJXV09NbmU5c3pVVVoxYnpvcFpMbmNhY2VCUktoKy9nS0NROEh4M1ZFeGNRdEpLZnBFenNuTHlDb3BLeWlxcWF1b2FtbHJhT3JwNitnYUdSc1ltcG1ZZzJNSFAwTlJaWDlMK2hvWk9raHRFdlcyeHhrVkczOWJsOE84dnEwb2xUcEF0NVBSNHVWVzdCT2YyZ1Jmb09sMG9EOUdFQ25TaUV2V29RZ2xRalhiVWRMZktPdkROWU9FQWJlam96cW1NcXUzdTl0Q0JYclJnRURGZ0NJMFlSaHdZUVFZWVJSNFlRd1BHVVFwTW9CeVRLQUttVVlFWmxHRVdWWmhEQ3BoSEFsaEFEWmFRQlpaUkNLd2dEYXdpQ2F5aEd1dW93d1p1QVp1b3hWWkxNZGdHYUNNd1I0S1FZQ1FFQ1VYQ2tIQWtBb2xFb3BCb0pBYUpSZUtRZUNRQlNVU1NrR1FrQlVsRjBwQjBKQVBKUkxLUWJDUUh5VVh5a0h5a0FDbEVpcEJpcEFRcFJjcVFjcVFDcVVTcWtHcWtCcWxGNnBCNmhjTGpNL0dNcHh6MmMwL0lRSDROM1ljRW84MERJSmR3bTFrWThFVUFMd1hTamJ3RUd5WVVPQWtYbTVxN3NKdXp2VXpzN0lrL1U3enJ2anNQYkNHME1LMU9DQnpyUkFmNlloNkMwWVlkK3U1bUxxMUtxVlQ2b0Y2Ym1MU3JOWXR2WGhrdUJBV2xsUGtQM1IxV1M0R1VXZ3Y3MWhEaGROeU1wbzJadzJ5aE1jdHkyQVl5aTdmVnRQWDZQWHE5V2xpSS9tcjNnNUl5OHo5Mk95alF0RkVCa2pVRGpHZ0hLTjc2Tk8rckxYNCsvN21lKzNUdXkrejlGcWgyMnpTYlNEYU9xeWUvbTE4ZnlZZS82TjhlUzNIMERSaEh3S1ZoT0NxYlRkTnVxMVpMTnhvd0ZBMzVmTWpJRFRoWGNOeGlQUzdNSTRTTGIxR0gvSmNNRnJrb1VDMUtzZUN1dTRqaVM0TzBCUmc2MERqRGQ3SXp1MEVzUFozbEY3S01UaEpCQnFVN2NFcDlmU3l0SlcyOEl4bnpOYVRVKzczcFZDWmdOMFJTR1pZaFBKbEpwWE83cVNKRHVrdXdQVHkzN3lOT2FGM0hFRmFzWU1nZlUveTc3VHpQUDFiaWI3Y1pLT1h2TmUwcmVvSlZ2c0M2cHVxRWNEc3lqTXRvR0tiMUJDNWlVNVVPSlQwakNjWXNrazRZREtwRDhnZENPMHhUbDhqTG1DcnFrQWszZFZYVGlhd1NMcFBucXRKTmxaNGU3QUlUQWY5K1RodHF4cUdCU1dMYU8xalZUSW5WRjZybXJFbGhKYkJheUlKZzFIRzN1YjVncnIvRDE4ZHhCRGhnS2pEaUdNME1NTC9Sd2xnM2VpbldMeDhpTkJTbEVZWTBrbzllWFFIOCt4TU5wVHorN2JpcUVHSktpT0ZjL1VGMzRZWm5qc2dXcy9sT3gzcjlYdTJ2VmphODFpbTdxdXVlelNObTRvdmowZmhYckwrN24zK3A1UW00NklSNUpFK0VXU2ZwYlMrSmUySlExck1ZaWlkSlI0dXBZZjlJaTlJbldzZ1FvVFRzSXdpbnpKUUlIYXB4M1RpTitBQ2VKNlRqNUUrVkFmQU03SGtXQ0k2R1lHMXRVUmlwUEEvajdBSUlMZmlCWW1MRUpXNFV1YjFJdW9DSk9kVjYxaFpJOFlrWXUxR0FFU3BPN1RpSGVFTFNZWGlSaFc1UVhobnJmK1MvNW4rNHlaVUNSaWllUFFwek1ub3MyUVczNWxKbG9tdGJsTldoakV3TW90TmluVWNJQTBFRllnVFpKWVRoZlpGbklyZnpMSzFBbUF1WGNCUkx4Z2dTZEJHUW9jNmpDNEVhSHNwVUdZNkk4ZDJ3V0JCdnFtaUNLdWNnVHE0QTcyWTlRamRhZWZOTkVkTmMxTmVGbXZUV1ZBUnhmbHpNaHZpQUFtbktML1FVN3ZiRW52THNNWXpqblpBWXlYZm1iOTN1Y3Axa1hBbHFhd1VMVzEvMWpJVitHWkI2N1VETFFncHZna0VVKzNVL1JoQWFaUzFDYUZTK1U2SStOK3FMU2lZdHN6SUYzQkhqcHUzU0N6K3UrL1dlMk84cDlOd2RXNkRvMHEzT1JtV0NPcGxqdlJzakM4Rnl2QlNqd1hEV1FvVnBSaklkNlFQUExpSmg0NjZselVrcnJHT1pWS3NqRkFxRFNEcVVSVmRJN2ZFblZCdWJDeWJ5dlEzVzE0VUFidmM4eE5TMGJCaWV1Tlo1cmJkQm13bWhjUWF5d01WeGxKMkFsM2k1MjBQSnduRmhzYWpMTlVQZVhjMzNGRWFLSGtSQTBtMGhsa3pGWWVoWnYxQjQwTWhmc1M3QmtZcy83cVJXZ2R3MmdjUXFNVXNxVTN6dlJxczk4dWFNZ2gvVDZOSjVjSVNSckQ3bldpUHJKQUdwVEZ5WkVoK3k1NGxvYzdqUi9SZHZZZk9kdm5UNjZsS2d6VnRIbFlZTCtwZUg4dEcwNnJMcUx0Zi9mOHJYVXg0OHNka3p3ZnFYN05UcHRkK29hcmVKK1hWUy9YZmlzalZUQjVaV2hHVG56dDMvVFg0L3ZjOTlMcG5LVnZJVUZpN0lTVW5XeEpvZTBOME9IQnpwR00reU01T1BELzVnMEpIT2k0RGR3bWxkQTVTOHBDdDB0dFdJYmcwanNtNldOQ0QyeEpaU2JrT0hVaFl6MXNnNElWQXVrQU5PVVUrd3BXWitiZDRkclU4RjlJRjg5Q3ZKY0x1SS9sQ2hHckhPU0kwUFhleUUzRjEwbkhYWHNCUUkxdlpqUkRqS0FLUlJocHVKZHFZbHBWd0xHTXBHUTdkYTBNRDRvMjE3aWV3eUVSNmdWb25YL2w1OVRRTHpMNUp2eHpYb29CWXZ2d2Yxdi9sWFpxdS9FdE1lYS91UFBhNDNOYjlQcVQwV3JzSmdKRU04U05zRElxN1U5UlFsbC9YZHlwNU1mcGg4dW5ibmlybnVicFNvcndvWG1wWEE1bzVRSVJxMU1KVHV2R25Td05nVlZ2NEtuSWx2ZG5OYlJ2TTZpZzdOZC9XNTdxbXFPWUFFUHlHcmhKZzZBRDd5UWtqN2RodEtnYzhFL2JMZ0E0THdaV0RPOEloQTJVNStTZXlpQndHZmhRNmpRYjNMdVkwZEw5VU5jYis5NFRQYisrRG5pOThZajkvL3BuOTUreERKNWpwVWxjZStoY3RoOGZ2cDMzMG9hRmNPNUF4TkxUcDdqUStzK0FmYW4wSEUyWFIyQUtYWVMzTE9oSUtzSURidUMvVzIwRkRYbEMrNFZSZjB3cGRMazZsdkZyeFkxRjZ6NzgyVXIyYzhnRDgyTnVtRjhsT2pwNnc5emdIVlRUdFJhQ3A3a3BVeitlM0NaRnhoeW9NVmsxOHVmZHNZZFVRM0dsTzhxU2xlSWV3citXOVdmRDNqb2sxVXJWWW1YUkRJVGhaRnVod2ZhNDhuNDZnTU1kYlc0ODhubnlKcmhwRisxY090OVVWTWFuNzQra1FSeDRTWUNMRm5rendVR2Uzb1BxcThFV0k2WFZ5Yk1KOWpPcmVZWGNpbnN0Njg3QnBPcDRsRjFmSHpHQkVMS2xPV3NCbDhaSUhYSnZLcnlocVY3OHpYNnIxK2U0S0dUcWc3OEFhL1RBd3ZZUkdybW5hS0ZkM0lUSXlWeDhrbnhsc1dIR1dJQ1JDSXBERGxZaC9sd01RQlY2dHNRN1N2dHBsb1JXeHd4MHRKREp1SWxzRmc3UzFIZ3kzQTBzSEtYNEZoMDlCeUdHVGNaZEF1c1BrZ0dVUFV4YnBUOW1OTHdCN1lVVGZ2NUZzOWVmSFdaVFpHTlloeVlWa1VkaWJQNDJtWVNZdDJMSy85bHNPZ3Z2dEwvL0lOSWwyRkVDR3NFOVJ4RHlveUtOV1FSbDhVQnpzSUJPMUhCSEp2Z0RtODJSNDVRZEp2c3VkTVVPYkhDcjlIRGR5MEN6amY3RjQ4V3ZNUk53WlRONVUyTHRJMVUxYVhjVlFCc0czd1VTdmhmeE1ZUW9xenc3TkNRN1BDTEx2Q3NrTXpzOTY0c0owT0JLNGR3ckozaFZsQ3M3SkNzOE5IZlNwZW1YclduR0ErbTdxeWVKNi9MU3c5YmZUb3RMa09QQzQ5YkZjdTZ4TDh6TkhtL0V5TmV3SVVXR24wMnJwNlEzMmRIdFNoYStlRW1UREh6aTI0SERqN1J2MG1aV0t6OTF5RGVhSTdkN0l0ZmdBUVBua3kxN3VtaHJwMnhnMXp3SEo1Z1dKalV1L0V4TjdKbWRiYWRmeEY3Vlc3ZDYvUmQvNTBQN3hkelptN0VhMUVEYkdRS1JUVUdOZXViWHo4NlBIakJqQzhlT2JNendjT3pGL3dQd2dlK2FtaWQ4bjdOSFVxd0JkRWx5U1d0Q2EwK3VDWGFuVjhuTDlsK1gybXJkOG0zalZkcXc3SWE2SkwrTGhQYTBKYlNVRkM3cURDTGwxYnVZODNHaDQvZnZKNEJIZzhHUUZMRWp4NUFoNVBPdXg3ZG5hTGcrOU5SNndST2VIaE9SSFd3d1RhY1U2NE5lSXdvMHZjYkNhaVhlYUV6UmFwTnZlSFZ0b2EyLy9JbFdwYkU5TEJmUzZGdjE2ODNwbC9DeDhoSG9GZmN6cmJ4RkhpenAyK3dpN055V3NVaGNCQm5ZeXVyZGlaNjFKam9mMEJtSGxDcUFwb0RERE9tUEdPTUVQYlNPcWVNeVpURThQSWVOY2p3aGIxbXMvdWxOT0lHMWcxU3RZRzkzNTVkdWMxSFdzamxHOWdBNG41aWk4VkxGR1ZiTmxhUDRDbk53Mk03Ulh0Y3NXNDQ1NzJpaEc0WUdzSEQ0b0YxT05VK3VDMFNhR0pXN2JnRXZ5aVhCTzUzeEZzbGh1TmNuTndCNEVLRkVhRnVRTllZV0lJQmFHd205d1ViSjVVVWl2T3FuSTY5VTZUdWNveXlPUk1kM0t5eXNkSUNBUk1TeVFPVXhCbTJtWU5PUGFzQmpFck5XMlU4Z2xwS1JGTEk4d3BFNmpsclFIL2JPM04zWkU3M0hnb1krSmUvNjMvQkR6MXAyMzF0OXJyUS90YlJGTjZ0WG1sMENoRkg4SGRPKzVHRk9wZUh4bGZKSVVkOXpTMnBkNmMzSklPMnZhL2gza244aFA3dWtjTHUycnlrdnRSUnRuSXpnWG5sLzQrbTZTQ3NJTVZ2Y2tZVTkza1AzdFFuZFc3LzE5M0R5cXBsL0U4RGxTeldqNHFEbkF1Y2hJdVJZSmYyN0lUdC83Y0NpY290Z0hLaDEvZWZUeWdBS1dUSUthVUdCYkFrMlFxQ1NRaXpOVDVrQkFHbHFUZ0RJZzFtZFFWODFDZFRpUVJBMmY1RGhUUmFuQVVSc2xSQ0pSWk1JYUxmdC82TWtJNEpKT1pXSkZxVEFoSDRodzBpSVJDTU1CZ3dpNGpEc3NpdkNOaVdHSU5wb1ZWVVJDRXdnUXlNWFZBREJTRVl6Z0J4a1Q2NkNocGNVcHhBQ0FSeGdmSWgrZU95TzBqUjRwNlpidEpQdjU1TFBRSGEyVHhuM3hoUGVsZ05nUzFTRnVDR3I1UkR1QUhXS0g5S0c2RlNVK2l6TVg5ZVZZZWJzUEptY0hjY1Z4cTlFc1NOa0kySENPOWpLWlRMdUFIbUFmcnRoU3BtSGdxTjlXYjZSM0lEWFJ5clZ5NjdEWEpHMkdGOFVJcDB4Z2QxSkdFTU80T2hhcUpZL0QrM0JZTUtRMUlVdUwwYVpmeUZUVFdDRmw5MEhCbWIxSUhHWXNBN3p0WTdMRnBSU2s5WEliR0VyYWJ0RnVKMmMzOFgvUlF1L3ltUzNnUXNacGJ2Q090ZjFwUjMrZlV1aUhhd2NMQk9sRkZIOG1Zd3B2N21ydDVBcHAzQUQvWExCbHUwRi9MbTl0Y2tUOXQvT2tCeGZ4MXJiSERvZml4R09vMlJTUEJOQXFkRTk2ZkNWblNlMnQwdWp6S2ZLREh5bHMyVHU4eHRpNFpNV2laMUUzVFBYWExXa1RNa25zeHhxYWlERG9lSWgvOG5zTjhlcVBzMUV3ajZIdG9UL21Vb1pNZzhwMjF2YWVqZDJNRzdxOGZlN1ZQMHErNGpIeUpVSVF6V1Q0OE9wVW1LekEybDQ2MWhJOWJZZ2J5RTZHVnh5c2JjNFE1Zjh6Q1M4SzQwSEpYbDhVU0IrcmlZcWZXcGRabDFhWFVkYWZkdHJtTU5SN2VzNnRJL0ZIbVVNb0JSUTNhNk52NDNBY3FndnMyZG5jM1J2ODI0UDJXVWVQdjFURDBYb1lvMjhuV3kweHpCQTZVUkl0RWdwWG5OY0ljUElPYXh6THVQV3BwbWpMQjJQL3FRMitLeGRROGRQdU9rM1doenpaQkgwWDhWVks3YjZPdVgzcVNsZytoL2lYVWZBUWtjQXg1MWwxN0xuWnVSb2RCY0tuSXhpMi9vdC84OUYzdDdodEhCNWZXT0JvR2xKR3BDTW1lU1dNem9DUlpSc1ZrSWg4LzNOaWU4SU9lRFZucjIvRFZqNmJWMzNrMlVWeGI0VEJHVnlVbCtLcDVURTdVdW9XQzlOUVoxVE1XclZHWHJjaWJXN3I5N0VEWDRsbGpKNTVsWmdpbVVKcGhyR2VkanFWbnBVOGFxTzJYa3RKUE94QW1jSERCWnBEZ3FsZVZKb0ZDZ1RVd1o4TGZtT3orcGxQZ2Z5eXhjOXZzdlE5ZW5ULy82a0hIMG0zdGljZjhBMzJKeUxaakNQRmFmNDNLN2xCcGhEY1hUTGtwMHRoVkgxRk5lQ0tSZi96RGh6OWR6LzdNb2JZcmlJbkVOb0gvdHNSMitTVzY2RzVEREM4ck5Gd1RJV2NHL0tpVXVhU0YwNmNYU2wyeWl3UUNkK2ZTUXBucklrZDgyUVZYVDgvWXNWNWVuMTZkYWs5UnNIWVNYY0s0VHRmUUFhTkhYMmRJR1BVOGphNWhBTmJoTklhRS9qRlFoK1pDQklTU1ZZa2g4TlFSTUFHbUcxWmdTTk9zU3FLb0hIYkQzaU9jU1NJT1VrZ01La3dNWWxlNXNoMEdmRmsxYlBIZkhFM09YekZiN0RGNGdnTUNVN29Fc1lLdTVNRFdaOFpkZUNNemx0bUliOXM4WHd0Tm0vU0NycFRBdDd6RlZQVlN6bFlpLzhoa3R6cFlXMCtObThtZWl3cld6eHFqaVpkT2NwRUMrc0lrbERIT2tvb1RoTGxFb1l0SlJKa0Q3VmFSekphL0tuYlZuZjZydkZjQlN2SnVjUHJtU0NKV1JVaHlRR0ZLUks1U21lczJJTFprcDFNQjFjZzhyUnd6RncvUkN2VENyTUtzMFBUUWtQREkyZ29DRGk0NnREQkxMOVFLaW9kZzV2M0NEU2tiaENDMlRDblRCd1ZPZU9rOVZtbzU2c0JmeUpjVEFvUDBXWHJ6eU9oV1VYUmV5dkx6ajVsQmVvcytmZjJXdkpSb1VXdjBTTE8rNDNWeWF6TE40K1gyOGdEL3NOL0NKWi94Vy9panhRTm0vd3dTTzRxanRocUxIV0xqMmJEZVJHRVo0a2E4aDl2YmI0aXdnQ0F4eXFycWtZMXpMditmanZMTXJUNkk2cmdBbnB1WFMyRXR4TWpTeG1EcytKM2Yvb2RWME1qK0FNWW04MkVFbnJjRFlnTGxBRkRzZm1oNU9tWGpqQm1NSFl6Rk15WnVPNFl5bDRqTGVvTEkxSC8vWFZiVUY0TEdjVXhERTBOWm9iZXFmMXROQ29OY2JsQ1lyT25oeGpIL2xxYWhXN0JpNmI5andvM3BWbGlTR3d4eWt3S281MWZXNXRRK3pJNDhyMXd4OGM1dHMxWmFyVVJmNjdwc2gxYldMc1B5c1p5UVl4bWxkSWgxT3JGRG1acFNuV1BDS3JIMlhwd3BaNjJZcWhRN2REcEhtTDFpODlmWm93VWpPeHRTR2pwSENxS3h6djF0TlRMUHVwOVJOckVzNDh0OVVXUkNYR2xaZkMyQlhzaUVTTkY5VUg3alNmWnVPVWFXaDkxb3E4Z1pmQjh2ZmhnTGthS29yNDQ3UzhCQ1F6dEYzY1JlanZKMlRISkZLclIxbEpnNkZnMFZMSnRScXc2bVB4cE9sQTFCQmlQNHRGS2ppS3VxSUlWVUpONWIzc2pxUXJHTU9mazdsdnVPaDVHbFB1Zm5PSkxKVjdIOEszS0lHTmw5ZjA5RlQ4QmxvWTJ1TGdidkFGOEJVREpJT204bHZoOGl3eG9qWDVzMjh5NjJBUS9seTZiK2thZXBEZXBHREIvdWpyZXJFdk0xR1h6N2lCRUZmdWxxWjZMS0dsc3lER2JpeTI3elBPSDA0cm12dDFvUnZjSVl6TmN6SFk2cnBWd3ZZNlg0YUF3aUs1T0FYMTBSZVVyYUl5STJxUURCTW1nOVNGcHVXc2hndUQ1YnN1UlNSQTRuazVkYkZxSE15MVBlVVhWSHluTTgzTXdGV1pzT3Fld0xWTmQrWU95Y1pFTllUT2JFREJxaWNrbC9mMkNVa1RwSXphUldJcU9NZnNzbEZhSzBqTXlKTVdFR1U3T0ZZak9GUjNzU1cyZlRRWkthNlUwUHlNeUkzNWd2OXNrYk5jSExGVVYzRGFvYTdMUExMTTZJejJSaXJBejFXVnpBSHpTaGFBaGZ1Q1FqTGhPL3RQUmpUaWMzMmo3dFltMjd4VFZOZ2dNcDlIYUFneS9QbktrY29tVnJoMVIyeWpwTFNsNngybVJ0clBmbEpaMHlwNnh6WmZ1ckVrZzRjMGFFaXg4Uzc4V2w3OEJJUTJEanJkblp0N29iWXZ5V1dmWXJQYURwKzlSQmo4ZHRMMlhySXZNZzl2TFk1S3JFeWo1SlZjbC9xcE1yazI1QlN0V2ZsR29CZ0ozNXB5cTV6OFI4Y25Wa01LeEdkQTl4Z3BpQVA5VERvNUhBK284bktzblJJV3FVN3lWQmd6UUV0VklJd2tYRld1L2xFSHdzc0JhaXVYUktuQTBiVUg4am5BZGpWbk5pT0tKeHZrSXZsK3R6NVFhOVRCRmdVdXNUd1dvd3FJLytrZjZoZm9ReXJOUm9Dc3drWklCQVZoVUJUc240UVNDdlV2OVIvMGsvTWlCTE9waVg2K3NLU3R5UmZsRWFGQzA4Wm5nb2NuM2tmdUtTT00way9lSTRKSmdCSXcxTlE5eHhKVEV4SlhIdVp3UkNKVi9YSFQ5alhyUDJ3WGFIM2I3c3IrTXZRRHVtVDNoZjY1M21aVEtYNys2NHlzb1VNU0VsUHpGSWc1VzdaeU5FU1JiVndVNC9mNnhuODhJNWFiT3VmY1I4czN1dm0zTDh4S21tTUhncCtGOGR2eXE2WXZrNmUvLzBaQ3NmSnRMZEZBc0RZU1ZJalVUcnFUMFBPNjhRV2dETC9Vci83RlJ4MVhUbDZUL05vMnpZeTZPRGg5WTRXZ2JXVUdnb09UK2J6bUV3azNoRnd5WVRmZFNQMnhZbC9CemRCM0kyYkdUdWZ0VGUvUGJwSk0zVUNvZkpWSldkNEtmaHM3alIrMXBFV2RhWm8yY3UycTB1MithZU8yVEhuUWtETnMwZU8rODlNMXMwamJvVVlwYnNNYkxObkt6S2wyZmx5cDVDcDhDK3dBejgwWkdUSDNhK3FSL3B3QlVQK0Vuckkzb2taRU8rUmZTa0EvNFlSSVdQNUVCYjRkSEpsWkJvR0FaL1Foang4QlNlM283WWdGd1BOUWZaRUdFMmZBcE9CL0lZMHFHL2poQ0J6RURxVWgrQXIzV2dxNDRtcUZDcENnZlBReGdlajM0ZjhoUlM1OEcvZEhWK1M3YkRxL1QreUNrZ2w4SzNSbmZCUXp6LzZlOGdDU1JoQ1N5YklrUldKR2RDM2d5RmR5UDMweTRqQzZwVUFpTXFwVWR1Z1crUVpVaC84ankwbnh5SEJBWTlROXF5NFRPSXltT2FYS256UWgwWnZxdit1L0g4d1BsWmZWbTl2Sk4ra21uSUc0Q2dZc3J6d3hNM1NuMXA4U1ZrQUFNd1ZPbkp2L0ZNSGcrL3diKzdSamtXVFFqN3dvV2tpK3RGMWhSNURXaHZsZldnblpDczBqUEpyU244U1UzRFZkRnFmeHgrWlFnQTRJQmtnQUU4REFDZzBuUUFQSkNLZ2RPM0lCVUNKR0VPL0QwOW1uUlFJSzRNQmVyS0NTWUFHdkFQSmdJU2tBZFRRU2hRbnBnR1dLQUlJQUJDS1FBQ0ROQy9wNEJkUnlzUTEwWUY2dG9jVEFCY3NEcVlDQmhnZnpBVjVJT3o1MElETXNqdjVqUVlwdktCdmthUWtXcDlwQitVRXBpYUU2V0tlUkszU0NpZ2FKdmhwQ21kUDFWMWpSTk96UTJUWW96Y1pPRS9OSHJZcXVhem80aEszanQzYURnTmVnMkdxWHlncnhHRTMwQkMrSU5TQ0RYY3ZlYms4RGhmY2N1UlNIaFF0TnJoSkM1Zk9uK3FWT3Vhc0xKd2FtN2tLRUVVQ2VJNWwvbjhIeHFpUDJ3bCtIeDJSRHR5b3R4aHhkSEpQcmtIbzFIZnRwT0d4QWpFU1pBa1JmcWZuVDkzUjU0Q1JVcUNLTW1LcXVtR2FkbU82L2xCR01WSm11VkZXZFZOMi9YRE9NM0x1dTNIZWQzUCsvM2xGWlZWMVRXMWRmVU5qVTNOTGExdDdSMmRYZDBoQmhLTTRVbzZBOWF1R3hEN2dTWDg0NVdBbnpkUUtzUTUwNklaTGNlQ3p3UXhMdXhOZE1JMGF6aFBsaUk2TGNPR2tsaTByRmp1NlRMN0V1ZFFoR1VleHhuSUxqcEVPd1F6Mm5BaFJyUlhJdWg4YWFTZmRZSHN2R01wd3Rxc0QwNFh2Y0RraVQzUGJjL2hkejU0WXNIWlFJNVhJanBWakdkak5vemtkcmhGL0lHR1UwS3lvSUdwYkdhb1ArQTE1ZllEZXdtS2N4bUs0a3dPdEpBRlU2aHBiVlA4Q2hWQ1hFbnM4cWJHdUNNRjdkRlQ4SzBlc09nU3E4NGFYcVVYL3F6ZVk5RkNPeTlvV2dvdXlEeCtWYVJvN1VYbmhjMElkYk1nS1dVYnZCNUR5aEhMWWtIVlFMNHNsSllsM2RLaVZtVUpFSmUrS1lha2dyZnpsYUxrU3o3Ymc5RDZMNHZWU25oUlZabklNV0N3aWloTGZFQkY4TytLRjdWR1BpV2RiS0ozeVJrNjkrVFhqUmZYdmwwRUFBQUFcIikgZm9ybWF0KFwid29mZjJcIik7XG59XG5cbi53dGljb25zIHtcblx0bGluZS1oZWlnaHQ6IDE7XG59XG5cbi53dGljb25zOmJlZm9yZSB7XG5cdGZvbnQtZmFtaWx5OiB3dGljb25zICFpbXBvcnRhbnQ7XG5cdGZvbnQtc3R5bGU6IG5vcm1hbDtcblx0Zm9udC13ZWlnaHQ6IG5vcm1hbCAhaW1wb3J0YW50O1xuXHR2ZXJ0aWNhbC1hbGlnbjogdG9wO1xufVxuXG4ud3RpY29uLWFjY291bnQ6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMDFcIjtcbn1cbi53dGljb24tYWRkOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTAyXCI7XG59XG4ud3RpY29uLWNhcmRSZXNpemVEcmFnOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTAzXCI7XG59XG4ud3RpY29uLWNhc3VhbDpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEwNFwiO1xufVxuLnd0aWNvbi1jaGVjazpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEwNVwiO1xufVxuLnd0aWNvbi1jaGVja1NtYWxsOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTA2XCI7XG59XG4ud3RpY29uLWNoZXZyb246YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMDdcIjtcbn1cbi53dGljb24tY29weTpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEwOFwiO1xufVxuLnd0aWNvbi1jb3B5U21hbGw6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMDlcIjtcbn1cbi53dGljb24tZGlzbWlzczpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEwYVwiO1xufVxuLnd0aWNvbi1kb3duQ2hldnJvbjpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEwYlwiO1xufVxuLnd0aWNvbi1lcnJvcjpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEwY1wiO1xufVxuLnd0aWNvbi1leHBhbmQ6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMGRcIjtcbn1cbi53dGljb24tZmVlZGJhY2s6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMGVcIjtcbn1cbi53dGljb24tZmlsbGVkRG93bkFycm93OmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTBmXCI7XG59XG4ud3RpY29uLWZpbmQ6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMTBcIjtcbn1cbi53dGljb24tZm9ybWFsOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTExXCI7XG59XG4ud3RpY29uLWdpZnQ6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMTJcIjtcbn1cbi53dGljb24tZ3JheUxvZ286YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMTNcIjtcbn1cbi53dGljb24tZ3JheVc6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMTRcIjtcbn1cbi53dGljb24taWdub3JlOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTE1XCI7XG59XG4ud3RpY29uLWluZm86YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMTZcIjtcbn1cbi53dGljb24tbGVmdENoZXZyb246YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMTdcIjtcbn1cbi53dGljb24tbG9nbzpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjExOFwiO1xufVxuLnd0aWNvbi1sb3ZlOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTE5XCI7XG59XG4ud3RpY29uLW5vUmVjb21tZW5kYXRpb25zOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTFhXCI7XG59XG4ud3RpY29uLXBhcmFncmFwaFJld3JpdGU6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMWJcIjtcbn1cbi53dGljb24tcGFzdGU6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMWNcIjtcbn1cbi53dGljb24tcGluOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTFkXCI7XG59XG4ud3RpY29uLXByZW1pdW06YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMWVcIjtcbn1cbi53dGljb24tcHJlbWl1bURldGFpbDpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjExZlwiO1xufVxuLnd0aWNvbi1wcmVtaXVtRnVsbDpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyMFwiO1xufVxuLnd0aWNvbi1yZWNvbW1lbmRhdGlvbkxpZ2h0OmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTIxXCI7XG59XG4ud3RpY29uLXJlY29tbWVuZGF0aW9uTGlnaHRDYXJkOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTIyXCI7XG59XG4ud3RpY29uLXJlY29tbWVuZGF0aW9uTGlnaHROb1N1Z2dlc3Rpb25zOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTIzXCI7XG59XG4ud3RpY29uLXJlZmluZTpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyNFwiO1xufVxuLnd0aWNvbi1yZXdyaXRlOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTI1XCI7XG59XG4ud3RpY29uLXJpZ2h0Q2hldnJvbjpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyNlwiO1xufVxuLnd0aWNvbi1yb2NrZXQ6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMjdcIjtcbn1cbi53dGljb24tc2VudGVuY2VFeGFtcGxlczpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyOFwiO1xufVxuLnd0aWNvbi1zZXR0aW5nczpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyOVwiO1xufVxuLnd0aWNvbi1zaG9ydGVuOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTJhXCI7XG59XG4ud3RpY29uLXR1dG9yaWFsOmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTJiXCI7XG59XG4ud3RpY29uLVVubGltaXRlZDpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyY1wiO1xufVxuLnd0aWNvbi11bmxvY2s6YmVmb3JlIHtcblx0Y29udGVudDogXCJcXGYxMmRcIjtcbn1cbi53dGljb24td2FybjpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyZVwiO1xufVxuLnd0aWNvbi1Xb3JkdHVuZUJ1dHRvbjpiZWZvcmUge1xuXHRjb250ZW50OiBcIlxcZjEyZlwiO1xufVxuLnd0aWNvbi14OmJlZm9yZSB7XG5cdGNvbnRlbnQ6IFwiXFxmMTMwXCI7XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */
    </style>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&amp;family=Nunito&amp;display=swap">
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="hold-transition skin-blue sidebar-mini dashboard_bg" inmaintabuse="1">
    <div class="wrapper">
        <header>
            <nav class="navbar navbar-expand-sm">
                <div class="container-fluid">
                    <a class="navbar-brand me-3" href="https://cmdashboard.punjab.gov.pk/cm/dashboard">
                        <img src="https://cmdashboard.punjab.gov.pk/assets/img/main_logo.svg"
                            class="img-fluid main_logo">
                    </a>
                    <button aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation"
                        class="navbar-toggler" data-bs-target="#navbarNavDropdown" data-bs-toggle="collapse"
                        type="button">
                        <span class="navbar-toggler-icon">
                        </span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavDropdown">
                        <ul class="navbar-nav ms-auto align-items-center">

                            <!--<li class="nav-item me-3 d-none d-sm-block">
                        <a class="nav-link  text-white" href="#">
                            <i class="fa fa-bell" style="font-size: 20px;"></i>
                        </a>
                    </li>-->
                            <li class="nav-item dropdown">
                                <a aria-expanded="false" class="nav-link dropdown-toggle  text-white"
                                    data-bs-toggle="dropdown" href="#" id="navbarDropdownMenuLink" role="button">

                                    &nbsp; Secretary (Social Welfare &amp; Bait-ul-Maal) &nbsp;

                                </a>
                                <ul class="dropdown-menu">
                                    <li class="user-footer">
                                        <a style="font-size:14px;" href="javascript:void(0)"
                                            onclick="show_change_password()" class="btn btn-default btn-flat">Change
                                            Password</a>
                                    </li>
                                    <!-- Menu Footer-->
                                    <form id="logout-form" action="https://cmdashboard.punjab.gov.pk/logout"
                                        method="POST" style="display: none;">
                                        <input type="hidden" name="_token"
                                            value="3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0">
                                    </form>

                                    <li class="user-footer">
                                        <a style="font-size:14px;" href="javascript;void(0)"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                            class="btn btn-default btn-flat">Log out</a>
                                    </li>
                                </ul>

                                <ul aria-labelledby="navbarDropdownMenuLink" class="dropdown-menu">


                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>




        </header>
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <!-- Main content -->
            <style>

            </style>

            <main class="container-fluid mt-4">
                <div class="main_cards mb-4 card border-0 cls_mt_home">
                    <!-- html by Naveed start -->
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class=" col-xl col-lg-3 col-md-4 mb-xl-0 mb-3">

                                <a class="collapse_tile " data-bs-toggle="collapse" href="#HimmatCard" role="button"
                                    aria-expanded="true" aria-controls="HimmatCard">

                                    <div class="card card_8_bg">
                                        <div class="card-body text-center">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <div class="icon mb-0 me-3">
                                                        <svg width="60" height="60" viewBox="0 0 74 74"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="36.8427" cy="36.8434" r="36.5871"
                                                                fill="#7B5900" fill-opacity="0.88"></circle>
                                                            <g clip-path="url(#clip0_1498_617)">
                                                                <path
                                                                    d="M35.4033 25.4894C37.4693 25.4894 39.1478 23.8128 39.1478 21.7447C39.1478 19.676 37.4693 18 35.4033 18C33.3349 18 31.6578 19.676 31.6578 21.7447C31.6578 23.8128 33.3349 25.4894 35.4033 25.4894ZM41.19 46.7091C40.1949 50.1642 37.0097 52.7016 33.2384 52.7016C28.6716 52.7016 24.9576 48.9875 24.9576 44.422C24.9576 41.0425 26.9965 38.1337 29.9061 36.8483V33.3383C25.1412 34.7735 21.6597 39.1967 21.6597 44.422C21.6597 50.8058 26.8538 56 33.2384 56C37.8911 56 41.9015 53.2347 43.7403 49.2671L42.433 46.6985C42.066 46.7015 41.6409 46.7054 41.19 46.7091Z"
                                                                    fill="white"></path>
                                                                <path
                                                                    d="M52.0998 51.1543L47.0839 41.2929C46.9003 40.9311 46.6201 40.6272 46.2743 40.415C45.9285 40.2027 45.5306 40.0905 45.1249 40.0906H38.7006V38.6257H44.2296C44.7817 38.6257 45.2458 38.3371 45.5455 37.9214C45.7403 37.6506 45.8789 37.336 45.8789 36.9763C45.8789 36.0657 45.1413 35.3272 44.2296 35.3272H38.7006V30.3585C38.7006 28.992 37.6874 27.0601 35.4033 27.0601C33.5817 27.0601 32.105 28.537 32.105 30.3585V41.1236C32.105 42.9818 33.6114 44.4882 35.4697 44.4882H43.7767L48.1813 53.1481C48.5683 53.9108 49.3407 54.3509 50.1423 54.3509C50.4883 54.3512 50.8294 54.269 51.1374 54.1112C52.2214 53.5614 52.6519 52.2367 52.0998 51.1543Z"
                                                                    fill="white"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_1498_617">
                                                                    <rect width="38" height="38"
                                                                        fill="white" transform="translate(18 18)">
                                                                    </rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>




                                                    </div>

                                                    <div class="card_title_inner">
                                                        Himmat Card
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>





                        </div>
                        <div class="row">
                            <div class="col-12 mt-3">

                                <div class="" id="HimmatCard" style="position:relative">
                                    

                                    <span id="">
                                        <div class="container-fluid">
                                            <div class="row mb-4">

                                                <div class="col-md-6 col-lg-3 mb-2 mb-lg-0">

                                                    <div class="new_dashboard_main_card cls_agac_counts"
                                                        style="background-color:#4a86e6;">
                                                        <div class="card-body " style="padding:0px;">
                                                            <div class="newdashboard_small_card clickable_div"
                                                                style="padding:0px;">
                                                                <div class="card-body">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="icon me-3">
                                                                            <svg width="65" height="65"
                                                                                viewBox="0 0 73 73" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <rect opacity="0.8" width="73"
                                                                                    height="73" rx="10"
                                                                                    fill="white"></rect>
                                                                                <path
                                                                                    d="M47.6674 20.5825H46.5091C46.5156 20.6744 46.5222 20.7715 46.5222 20.8627V21.7795C46.5201 22.6677 46.1848 23.5228 45.5826 24.1756C44.9803 24.8284 44.155 25.2314 43.2698 25.3049V26.2742C43.2703 26.4489 43.2364 26.622 43.17 26.7836C43.1036 26.9452 43.006 27.0921 42.8827 27.2159C42.7595 27.3398 42.6131 27.4381 42.4518 27.5053C42.2905 27.5726 42.1176 27.6073 41.9429 27.6077H32.0565C31.8818 27.6073 31.7088 27.5726 31.5476 27.5053C31.3863 27.4381 31.2399 27.3398 31.1166 27.2159C30.9934 27.0921 30.8958 26.9452 30.8294 26.7836C30.7629 26.622 30.729 26.4489 30.7295 26.2742V25.3049C29.8445 25.2313 29.0193 24.8282 28.4172 24.1754C27.8151 23.5226 27.4799 22.6676 27.4778 21.7795C27.4936 21.6115 27.4588 20.7512 27.4909 20.5825H26.3327C25.5776 20.5846 24.8542 20.8855 24.3203 21.4194C23.7865 21.9534 23.4858 22.6769 23.4839 23.432V52.5327C23.4861 53.287 23.7872 54.0096 24.3212 54.5423C24.8551 55.075 25.5784 55.3744 26.3327 55.3749H47.6674C48.4216 55.3744 49.1449 55.075 49.6789 54.5423C50.2128 54.0096 50.5139 53.287 50.5161 52.5327V23.432C50.5142 22.6769 50.2135 21.9534 49.6797 21.4194C49.1459 20.8855 48.4224 20.5846 47.6674 20.5825ZM37.9043 30.8528H41.6121C41.7847 30.8528 41.9502 30.9214 42.0722 31.0434C42.1943 31.1654 42.2628 31.3309 42.2628 31.5035C42.2628 31.6761 42.1943 31.8416 42.0722 31.9636C41.9502 32.0856 41.7847 32.1542 41.6121 32.1542H37.9043C37.7318 32.1542 37.5664 32.0857 37.4445 31.9637C37.3225 31.8417 37.254 31.6763 37.254 31.5038C37.254 31.3314 37.3225 31.1659 37.4445 31.044C37.5664 30.922 37.7318 30.8535 37.9043 30.8535V30.8528ZM29.8653 51.9729C25.8247 51.843 25.826 45.9879 29.8653 45.8586C33.9045 45.9886 33.9038 51.8436 29.8653 51.9729ZM29.8653 43.5696C25.8247 43.4397 25.826 37.5846 29.8653 37.4554C33.9045 37.5853 33.9032 43.4404 29.8653 43.5696ZM33.7155 31.0681L32.8827 31.6272C32.9745 32.201 32.9008 32.789 32.6703 33.3224C32.4398 33.8558 32.062 34.3124 31.5812 34.6387C31.1005 34.9651 30.5366 35.1476 29.9558 35.1648C29.375 35.1821 28.8013 35.0335 28.302 34.7363C27.8027 34.4391 27.3984 34.0058 27.1366 33.4871C26.8748 32.9683 26.7663 32.3857 26.8238 31.8075C26.8813 31.2293 27.1025 30.6794 27.4613 30.2225C27.8202 29.7655 28.302 29.4203 28.85 29.2273C29.0125 29.1724 29.1901 29.1839 29.3442 29.2592C29.4983 29.3345 29.6164 29.4676 29.673 29.6295C29.7295 29.7914 29.7199 29.9691 29.6461 30.1239C29.5724 30.2788 29.4406 30.3983 29.2792 30.4565C28.9918 30.5581 28.7358 30.7328 28.5364 30.9633C28.3369 31.1938 28.2008 31.4723 28.1415 31.7713C28.0822 32.0703 28.1017 32.3796 28.198 32.6688C28.2944 32.958 28.4643 33.2172 28.6911 33.4209C28.918 33.6246 29.1939 33.7657 29.4917 33.8305C29.7896 33.8954 30.0992 33.8816 30.3902 33.7905C30.6811 33.6995 30.9433 33.5344 31.1511 33.3113C31.359 33.0883 31.5052 32.815 31.5754 32.5184L30.4178 33.2993C29.8541 33.6964 29.3521 32.9699 28.9675 32.6615C28.8431 32.5457 28.7691 32.3857 28.7612 32.216C28.7534 32.0462 28.8123 31.8802 28.9255 31.7534C29.0386 31.6266 29.1969 31.5492 29.3665 31.5377C29.536 31.5263 29.7033 31.5817 29.8324 31.6922L30.112 31.9396L31.7572 30.8272L31.8425 30.7682L32.987 29.9945C33.1294 29.8979 33.3043 29.8618 33.4733 29.8941C33.6423 29.9265 33.7915 30.0247 33.8881 30.1671C33.9847 30.3094 34.0208 30.4843 33.9884 30.6533C33.956 30.8223 33.8579 30.9715 33.7155 31.0681ZM46.5419 51.9729H37.9043C37.7318 51.9729 37.5664 51.9044 37.4445 51.7824C37.3225 51.6605 37.254 51.4951 37.254 51.3226C37.254 51.1501 37.3225 50.9847 37.4445 50.8627C37.5664 50.7408 37.7318 50.6722 37.9043 50.6722H46.5419C46.7144 50.6722 46.8798 50.7408 47.0017 50.8627C47.1237 50.9847 47.1922 51.1501 47.1922 51.3226C47.1922 51.4951 47.1237 51.6605 47.0017 51.7824C46.8798 51.9044 46.7144 51.9729 46.5419 51.9729ZM37.254 48.3045C37.2547 48.1324 37.3233 47.9675 37.445 47.8459C37.5667 47.7242 37.7316 47.6555 37.9037 47.6548H41.6115C41.6986 47.652 41.7853 47.6668 41.8666 47.6982C41.9479 47.7296 42.022 47.7771 42.0846 47.8377C42.1472 47.8983 42.197 47.9709 42.231 48.0512C42.265 48.1314 42.2825 48.2177 42.2825 48.3048C42.2825 48.392 42.265 48.4782 42.231 48.5585C42.197 48.6387 42.1472 48.7113 42.0846 48.7719C42.022 48.8326 41.9479 48.88 41.8666 48.9114C41.7853 48.9428 41.6986 48.9576 41.6115 48.9548H37.9037C37.8183 48.955 37.7337 48.9383 37.6548 48.9057C37.5759 48.8731 37.5042 48.8253 37.4439 48.7649C37.3835 48.7046 37.3357 48.6329 37.3031 48.554C37.2705 48.4751 37.2538 48.3899 37.254 48.3045ZM46.5419 43.5696H37.9043C37.7318 43.5696 37.5663 43.5011 37.4442 43.3791C37.3222 43.257 37.2537 43.0915 37.2537 42.919C37.2537 42.7464 37.3222 42.5809 37.4442 42.4589C37.5663 42.3369 37.7318 42.2683 37.9043 42.2683H46.5419C46.7145 42.2683 46.88 42.3369 47.002 42.4589C47.124 42.5809 47.1926 42.7464 47.1926 42.919C47.1926 43.0915 47.124 43.257 47.002 43.3791C46.88 43.5011 46.7145 43.5696 46.5419 43.5696ZM37.254 39.9078C37.2536 39.8223 37.2702 39.7376 37.3027 39.6585C37.3352 39.5795 37.383 39.5076 37.4434 39.4471C37.5038 39.3866 37.5755 39.3387 37.6545 39.306C37.7335 39.2733 37.8182 39.2566 37.9037 39.2568H41.6115C41.784 39.2568 41.9495 39.3253 42.0716 39.4473C42.1936 39.5694 42.2622 39.7349 42.2622 39.9074C42.2622 40.08 42.1936 40.2455 42.0716 40.3675C41.9495 40.4896 41.784 40.5581 41.6115 40.5581H37.9037C37.7313 40.5574 37.5663 40.4886 37.4446 40.3666C37.3228 40.2446 37.2543 40.0801 37.254 39.9078ZM46.5419 35.1657H37.9043C37.7318 35.1657 37.5664 35.0972 37.4445 34.9752C37.3225 34.8533 37.254 34.6878 37.254 34.5154C37.254 34.3429 37.3225 34.1775 37.4445 34.0555C37.5664 33.9335 37.7318 33.865 37.9043 33.865H46.5419C46.7144 33.865 46.8798 33.9335 47.0017 34.0555C47.1237 34.1775 47.1922 34.3429 47.1922 34.5154C47.1922 34.6878 47.1237 34.8533 47.0017 34.9752C46.8798 35.0972 46.7144 35.1657 46.5419 35.1657Z"
                                                                                    fill="#4A86E6"></path>
                                                                                <path
                                                                                    d="M30.7295 23.9977V22.6708C30.709 22.5727 30.7103 22.4713 30.7332 22.3737C30.7561 22.2762 30.8001 22.1848 30.8621 22.1061C30.924 22.0273 31.0025 21.9631 31.0919 21.918C31.1814 21.8728 31.2796 21.8477 31.3798 21.8446C31.4837 21.8493 31.5853 21.877 31.6773 21.9257C31.7692 21.9745 31.8492 22.043 31.9115 22.1263C31.9737 22.2097 32.0167 22.3058 32.0374 22.4078C32.058 22.5098 32.0558 22.6151 32.0308 22.7161V24.0174H41.9566L41.9697 22.7161C41.9398 22.6173 41.9329 22.5131 41.9497 22.4113C41.9664 22.3095 42.0063 22.2129 42.0663 22.129C42.1263 22.0451 42.2048 21.9761 42.2957 21.9273C42.3866 21.8786 42.4875 21.8513 42.5906 21.8477C42.6937 21.8441 42.7962 21.8643 42.8903 21.9066C42.9844 21.949 43.0675 22.0123 43.1332 22.0919C43.1989 22.1714 43.2454 22.265 43.2692 22.3653C43.293 22.4657 43.2934 22.5702 43.2704 22.6708V23.9977C43.8093 23.9274 44.3042 23.6637 44.6631 23.2556C45.022 22.8476 45.2204 22.323 45.2214 21.7796V20.8628C45.219 20.2701 44.9825 19.7023 44.5633 19.2831C44.1442 18.864 43.5764 18.6274 42.9836 18.625H31.0162C30.4235 18.6274 29.8557 18.864 29.4365 19.2831C29.0174 19.7023 28.7808 20.2701 28.7784 20.8628V21.7796C28.7794 22.3231 28.978 22.8478 29.337 23.2558C29.696 23.6639 30.1905 23.9275 30.7295 23.9977ZM32.0308 26.2743L41.9435 26.3071L41.95 25.3181H32.0308V26.2743ZM29.8645 47.1601C29.3988 47.1601 28.9521 47.3451 28.6228 47.6744C28.2934 48.0038 28.1084 48.4504 28.1084 48.9162C28.1084 49.3819 28.2934 49.8286 28.6228 50.158C28.9521 50.4873 29.3988 50.6723 29.8645 50.6723C30.3303 50.6723 30.777 50.4873 31.1063 50.158C31.4356 49.8286 31.6206 49.3819 31.6206 48.9162C31.6206 48.4504 31.4356 48.0038 31.1063 47.6744C30.777 47.3451 30.3303 47.1601 29.8645 47.1601ZM29.8645 38.7561C29.3988 38.7561 28.9521 38.9411 28.6228 39.2705C28.2934 39.5998 28.1084 40.0465 28.1084 40.5123C28.1084 40.978 28.2934 41.4247 28.6228 41.754C28.9521 42.0834 29.3988 42.2684 29.8645 42.2684C30.3303 42.2684 30.777 42.0834 31.1063 41.754C31.4356 41.4247 31.6206 40.978 31.6206 40.5123C31.6206 40.0465 31.4356 39.5998 31.1063 39.2705C30.777 38.9411 30.3303 38.7561 29.8645 38.7561Z"
                                                                                    fill="#4A86E6"></path>
                                                                            </svg>



                                                                        </div>
                                                                        <div>
                                                                            <p class="mb-0 newdashboard_small_card_title_agac text-muted mb-1"
                                                                                style="color:#FFF !important;">
                                                                                Total Shortlisted PWDs
                                                                            </p>
                                                                            <h4 class="newdashboard_small_card_count mb-0"
                                                                                style="color:#FFF !important;">69,438
                                                                            </h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="col-md-6 col-lg-3 mb-2 mb-lg-0">

                                                    <div class="new_dashboard_main_card cls_agac_counts"
                                                        style="background-color:#cd6be2;">
                                                        <div class="card-body " style="padding:0px;">
                                                            <div class="newdashboard_small_card clickable_div"
                                                                style="padding:0px;">
                                                                <div class="card-body">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="icon me-3">
                                                                            <svg width="65" height="65"
                                                                                viewBox="0 0 73 73" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <rect opacity="0.8" width="73"
                                                                                    height="73" rx="10"
                                                                                    fill="white"></rect>
                                                                                <g clip-path="url(#clip0_1498_676)">
                                                                                    <path
                                                                                        d="M30.6667 42.0761L32.9056 39.8357L35.6717 42.5416L41.2387 36.9746L43.4775 39.2134L35.64 47.0509L30.6667 42.0761Z"
                                                                                        fill="#CD6BE2"></path>
                                                                                    <path fill-rule="evenodd"
                                                                                        clip-rule="evenodd"
                                                                                        d="M27.5 18C26.2402 18 25.032 18.5004 24.1412 19.3912C23.2504 20.282 22.75 21.4902 22.75 22.75V51.25C22.75 52.5098 23.2504 53.718 24.1412 54.6088C25.032 55.4996 26.2402 56 27.5 56H46.5C47.7598 56 48.968 55.4996 49.8588 54.6088C50.7496 53.718 51.25 52.5098 51.25 51.25V29.9653C51.25 29.3984 51.0472 28.8503 50.6784 28.4199L42.4609 18.8297C42.238 18.5695 41.9613 18.3606 41.65 18.2174C41.3388 18.0742 41.0002 18 40.6575 18H27.5ZM27.5 24.3333H41.75V25.9167H27.5V24.3333ZM46.5 41.75C46.5 44.2696 45.4991 46.6859 43.7175 48.4675C41.9359 50.2491 39.5196 51.25 37 51.25C34.4804 51.25 32.0641 50.2491 30.2825 48.4675C28.5009 46.6859 27.5 44.2696 27.5 41.75C27.5 39.2304 28.5009 36.8141 30.2825 35.0325C32.0641 33.2509 34.4804 32.25 37 32.25C39.5196 32.25 41.9359 33.2509 43.7175 35.0325C45.4991 36.8141 46.5 39.2304 46.5 41.75ZM27.5 27.5H38.5833V29.0833H27.5V27.5Z"
                                                                                        fill="#CD6BE2"></path>
                                                                                </g>
                                                                                <defs>
                                                                                    <clipPath id="clip0_1498_676">
                                                                                        <rect width="38"
                                                                                            height="38"
                                                                                            fill="white"
                                                                                            transform="translate(18 18)">
                                                                                        </rect>
                                                                                    </clipPath>
                                                                                </defs>
                                                                            </svg>


                                                                        </div>
                                                                        <div>
                                                                            <p class="mb-0 newdashboard_small_card_title_agac text-muted mb-1"
                                                                                style="color:#FFF !important;">
                                                                                Verified PWDs
                                                                            </p>
                                                                            <h4 class="newdashboard_small_card_count mb-0"
                                                                                style="color:#FFF !important;">43,879
                                                                            </h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="col-md-6 col-lg-3 mb-2 mb-lg-0">

                                                    <div class="new_dashboard_main_card cls_agac_counts"
                                                        style="background-color:#de991a;">
                                                        <div class="card-body " style="padding:0px;">
                                                            <div class="newdashboard_small_card clickable_div"
                                                                style="padding:0px;">
                                                                <div class="card-body">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="icon me-3">
                                                                            <svg width="65" height="65"
                                                                                viewBox="0 0 73 73" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <rect opacity="0.8" width="73"
                                                                                    height="73" rx="10"
                                                                                    fill="white"></rect>
                                                                                <path
                                                                                    d="M27.9688 43.375C28.2622 43.375 28.5 43.1372 28.5 42.8438C28.5 42.5503 28.2622 42.3125 27.9688 42.3125C27.6753 42.3125 27.4375 42.5503 27.4375 42.8438C27.4375 43.1372 27.6753 43.375 27.9688 43.375Z"
                                                                                    fill="#DE991A"></path>
                                                                                <path
                                                                                    d="M23.7188 46.5625H30.0938C30.5164 46.5625 30.9218 46.3946 31.2207 46.0957C31.5196 45.7968 31.6875 45.3914 31.6875 44.9688V40.7188C31.6875 40.2961 31.5196 39.8907 31.2207 39.5918C30.9218 39.2929 30.5164 39.125 30.0938 39.125H23.7188C23.2961 39.125 22.8907 39.2929 22.5918 39.5918C22.2929 39.8907 22.125 40.2961 22.125 40.7188V44.9688C22.125 45.3914 22.2929 45.7968 22.5918 46.0957C22.8907 46.3946 23.2961 46.5625 23.7188 46.5625ZM27.9688 41.25C28.284 41.25 28.5921 41.3435 28.8542 41.5186C29.1163 41.6937 29.3206 41.9426 29.4412 42.2338C29.5618 42.5251 29.5934 42.8455 29.5319 43.1547C29.4704 43.4638 29.3186 43.7478 29.0957 43.9707C28.8728 44.1936 28.5888 44.3454 28.2797 44.4069C27.9705 44.4684 27.6501 44.4368 27.3588 44.3162C27.0676 44.1956 26.8187 43.9913 26.6436 43.7292C26.4685 43.4671 26.375 43.159 26.375 42.8438C26.375 42.4211 26.5429 42.0157 26.8418 41.7168C27.1407 41.4179 27.5461 41.25 27.9688 41.25Z"
                                                                                    fill="#DE991A"></path>
                                                                                <path
                                                                                    d="M49.2188 33.8126H26.9062C26.202 33.8135 25.5269 34.0936 25.0289 34.5916C24.531 35.0895 24.2508 35.7647 24.25 36.4689V38.0626H30.0938C30.798 38.0635 31.4731 38.3436 31.9711 38.8416C32.469 39.3395 32.7492 40.0147 32.75 40.7189V44.9689C32.7492 45.6731 32.469 46.3483 31.9711 46.8462C31.4731 47.3442 30.798 47.6243 30.0938 47.6251H24.25V49.2189C24.2508 49.9231 24.531 50.5983 25.0289 51.0962C25.5269 51.5942 26.202 51.8743 26.9062 51.8751H49.2188C49.923 51.8743 50.5981 51.5942 51.0961 51.0962C51.594 50.5983 51.8742 49.9231 51.875 49.2189V36.4689C51.8742 35.7647 51.594 35.0895 51.0961 34.5916C50.5981 34.0936 49.923 33.8135 49.2188 33.8126ZM46.0312 49.7501H42.8438C42.7029 49.7501 42.5677 49.6942 42.4681 49.5945C42.3685 49.4949 42.3125 49.3598 42.3125 49.2189C42.3125 49.078 42.3685 48.9429 42.4681 48.8432C42.5677 48.7436 42.7029 48.6876 42.8438 48.6876H46.0312C46.1721 48.6876 46.3073 48.7436 46.4069 48.8432C46.5065 48.9429 46.5625 49.078 46.5625 49.2189C46.5625 49.3598 46.5065 49.4949 46.4069 49.5945C46.3073 49.6942 46.1721 49.7501 46.0312 49.7501ZM49.2188 49.7501H48.1562C48.0154 49.7501 47.8802 49.6942 47.7806 49.5945C47.681 49.4949 47.625 49.3598 47.625 49.2189C47.625 49.078 47.681 48.9429 47.7806 48.8432C47.8802 48.7436 48.0154 48.6876 48.1562 48.6876H49.2188C49.3596 48.6876 49.4948 48.7436 49.5944 48.8432C49.694 48.9429 49.75 49.078 49.75 49.2189C49.75 49.3598 49.694 49.4949 49.5944 49.5945C49.4948 49.6942 49.3596 49.7501 49.2188 49.7501ZM28.0288 32.7501H33.0401C34.3215 31.3233 35.4971 29.8048 36.5575 28.2069C37.3648 26.9813 38.1025 25.7112 38.7669 24.4026L33.3105 23.2015C33.1709 23.1691 33.0249 23.1794 32.8913 23.2312C32.8442 23.2513 32.8007 23.2791 32.7628 23.3135C32.7127 23.3603 32.674 23.4179 32.6496 23.482C32.4471 24.2876 32.2029 25.0822 31.9181 25.8625C31.6248 26.6578 31.292 27.4379 30.9209 28.2C30.1271 29.8184 29.1572 31.3444 28.0288 32.7501ZM48.2986 32.7501C50.2467 29.4033 51.6381 26.9441 51.8049 26.5499C51.8761 26.4059 51.8904 26.2402 51.8447 26.0861C51.8164 26.0095 51.7718 25.9398 51.7139 25.8821C51.656 25.8244 51.5863 25.78 51.5095 25.752L41.5539 22.1565C41.4399 22.1171 41.3163 22.1146 41.2008 22.1494C41.0854 22.1842 40.9838 22.2545 40.9105 22.3504C39.952 24.5984 38.7916 26.7549 37.4436 28.7934C36.5277 30.1724 35.528 31.4938 34.45 32.7501H48.2986Z"
                                                                                    fill="#DE991A"></path>
                                                                            </svg>



                                                                        </div>
                                                                        <div>
                                                                            <p class="mb-0 newdashboard_small_card_title_agac text-muted mb-1"
                                                                                style="color:#FFF !important;">
                                                                                BOP Accounts Opening
                                                                            </p>
                                                                            <h4 class="newdashboard_small_card_count mb-0"
                                                                                style="color:#FFF !important;">21,216
                                                                            </h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="col-md-6 col-lg-3 mb-2 mb-lg-0">

                                                    <div class="new_dashboard_main_card cls_agac_counts"
                                                        style="background-color:#e94646;">
                                                        <div class="card-body " style="padding:0px;">
                                                            <div class="newdashboard_small_card clickable_div"
                                                                style="padding:0px;">
                                                                <div class="card-body">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="icon me-3">
                                                                            <svg width="65" height="65"
                                                                                viewBox="0 0 73 73" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <rect opacity="0.8" width="73"
                                                                                    height="73" rx="10"
                                                                                    fill="white"></rect>
                                                                                <g clip-path="url(#clip0_1498_734)">
                                                                                    <path
                                                                                        d="M48.0978 39.2587L38.9951 41.9399C39.2832 42.6449 39.4375 43.4123 39.4375 44.2067V44.536C39.4375 46.8716 37.0246 48.4254 34.9002 47.4697L30.1285 45.3223C29.6567 45.1098 29.446 44.5548 29.6585 44.0829C29.871 43.6104 30.426 43.3998 30.8979 43.6123L35.6696 45.7597C36.5515 46.1571 37.5626 45.5184 37.5626 44.536V44.2067C37.5626 42.5957 36.5869 41.1727 35.1441 40.5235L31.021 38.6681C29.416 37.9457 27.5786 37.9544 25.9855 38.69L21.5501 40.7087C21.3863 40.7831 21.2474 40.9032 21.15 41.0545C21.0526 41.2057 21.0008 41.3818 21.0007 41.5618V51.5375C21.0007 52.2426 21.6738 52.6647 22.2719 52.4376L28.5142 50.0596L35.9389 52.6582C37.6269 53.2489 39.4812 53.07 41.0275 52.1533L51.1277 46.2054C52.2821 45.521 52.9995 44.2623 52.9995 42.9199C52.9995 40.3794 50.5586 38.5335 48.0978 39.2587ZM39.2439 26.0624C39.4249 24.5562 40.0363 23.1809 40.9511 22.0625H28.8754C27.3247 22.0625 26.063 23.3241 26.063 24.8749V26.0624H39.2439ZM39.244 27.9373H26.063V33.1246C26.063 34.6753 27.3247 35.937 28.8754 35.937H45.1248C46.0474 35.937 46.8675 35.4904 47.3806 34.8022C43.2479 35.0066 39.7257 31.9465 39.244 27.9373ZM35.0002 31.9371H31.0004C30.4826 31.9371 30.0629 31.5174 30.0629 30.9997C30.0629 30.4819 30.4826 30.0622 31.0004 30.0622H35.0002C35.5179 30.0622 35.9377 30.4819 35.9377 30.9997C35.9377 31.5174 35.5179 31.9371 35.0002 31.9371Z"
                                                                                        fill="#E94745"></path>
                                                                                    <path
                                                                                        d="M46.9995 21C43.7335 21 41.0623 23.7206 41.0623 26.9998C41.0623 30.6492 44.338 33.4416 47.9453 32.8612C50.7711 32.4069 52.9993 29.9517 52.9993 26.9998C52.9993 23.726 50.2734 21 46.9995 21ZM48.9612 26.6099L47.4613 28.3599C47.1059 28.7745 46.4724 28.7984 46.0866 28.4127L45.3367 27.6627C44.9705 27.2966 44.9705 26.703 45.3367 26.3369C45.7027 25.9709 46.2963 25.9709 46.6624 26.3369L46.6965 26.3711L47.5376 25.3897C47.8746 24.9966 48.4664 24.9511 48.8595 25.288C49.2526 25.625 49.2982 26.2168 48.9612 26.6099Z"
                                                                                        fill="#E94745"></path>
                                                                                </g>
                                                                                <defs>
                                                                                    <clipPath id="clip0_1498_734">
                                                                                        <rect width="32"
                                                                                            height="32"
                                                                                            fill="white"
                                                                                            transform="translate(21 21)">
                                                                                        </rect>
                                                                                    </clipPath>
                                                                                </defs>
                                                                            </svg>




                                                                        </div>
                                                                        <div>
                                                                            <p class="mb-0 newdashboard_small_card_title_agac text-muted mb-1"
                                                                                style="color:#FFF !important;">
                                                                                BOP Cards Distribution
                                                                            </p>
                                                                            <h4 class="newdashboard_small_card_count mb-0"
                                                                                style="color:#FFF !important;">0</h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>


                                            </div>
                                        </div>
                                        <div class="row" id="">

                                            <div class="col-md-6 pb-4">
                                                <div class="card h-100 new_dashboard_main_card2">
                                                    <div class="card-body ">
                                                        <div id="himmat_card_pie_1" class="cls_graph"
                                                            data-highcharts-chart="0"
                                                            style="overflow: hidden; pointer-events: fill;">
                                                            <div id="highcharts-9zgir3d-0"
                                                                style="position: relative; overflow: hidden; width: 768px; height: 400px; text-align: left; line-height: normal; z-index: 0; -webkit-tap-highlight-color: rgba(0, 0, 0, 0); user-select: none; touch-action: manipulation; outline: none;"
                                                                dir="ltr" class="highcharts-container "><svg
                                                                    version="1.1" class="highcharts-root"
                                                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 1rem;"
                                                                    xmlns="http://www.w3.org/2000/svg" width="768"
                                                                    height="400" viewBox="0 0 768 400"
                                                                    role="img"
                                                                    aria-label="Gender-wise Verified PWDs">
                                                                    <desc>Created with Highcharts 11.4.6</desc>
                                                                    <defs>
                                                                        <filter id="highcharts-drop-shadow-0">
                                                                            <feDropShadow dx="1"
                                                                                dy="1" flood-color="#000000"
                                                                                flood-opacity="0.75"
                                                                                stdDeviation="2.5"></feDropShadow>
                                                                        </filter>
                                                                    </defs>
                                                                    <rect fill="#d9d9d9" class="highcharts-background"
                                                                        filter="none" x="0" y="0" width="768"
                                                                        height="400" rx="0" ry="0">
                                                                    </rect>
                                                                    <rect fill="none"
                                                                        class="highcharts-plot-background" x="10"
                                                                        y="46" width="748" height="339"
                                                                        filter="none"></rect>
                                                                    <rect fill="none"
                                                                        class="highcharts-plot-border"
                                                                        data-z-index="1" stroke="#cccccc"
                                                                        stroke-width="0" x="10" y="46" width="748"
                                                                        height="339"></rect>
                                                                    <g class="highcharts-series-group"
                                                                        data-z-index="3" filter="none">
                                                                        <g class="highcharts-series highcharts-series-0 highcharts-pie-series highcharts-tracker"
                                                                            data-z-index="0.1" opacity="1"
                                                                            transform="translate(10,46) scale(1 1)"
                                                                            filter="none" style="cursor: pointer;"
                                                                            clip-path="none">
                                                                            <path fill="#5ce1e6"
                                                                                d="M 373.970269990522 34.03082819949091 A 3 3 0 0 1 377.03130287203 31.030838080836276 A 149 149 0 1 1 242.19339434348157 249.48394566593817 A 3 3 0 0 1 243.50303901069168 245.40292938817754 L 374 180 A 0 0 0 0 1 374 180 A 0 0 0 1 0 374 180 A 0 0 0 0 1 374 180 Z"
                                                                                transform="translate(0,0)"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" stroke-linejoin="round"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#ff65c3"
                                                                                d="M 243.5029512216423 245.40275422441266 A 3 3 0 0 1 239.44970895117643 244.00952412474936 A 149 149 0 0 1 370.731244850421 31.035859215138288 A 3 3 0 0 1 373.7970558129979 34.03096625086209 L 374 180 A 0 0 0 0 1 374 180 A 0 0 0 0 0 374 180 A 0 0 0 0 1 374 180 Z"
                                                                                transform="translate(0,0)"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" stroke-linejoin="round"
                                                                                class="highcharts-point highcharts-color-1">
                                                                            </path>
                                                                            <path fill="#00e272"
                                                                                d="M 373.7931454423717 31.07462503969097 A 0.07446276551458611 0.07446276551458611 0 0 1 373.86754194012786 31.00005887631238 A 149 149 0 0 1 373.867341940207 31.000059054242683 A 0.07446276551458611 0.07446276551458611 0 0 1 373.94187099592847 31.07449272574044 L 374 180 A 0 0 0 0 1 374 180 A 0 0 0 0 0 374 180 A 0 0 0 0 1 374 180 Z"
                                                                                transform="translate(0,0)"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" stroke-linejoin="round"
                                                                                class="highcharts-point highcharts-color-2">
                                                                            </path>
                                                                        </g>
                                                                        <g class="highcharts-markers highcharts-series-0 highcharts-pie-series"
                                                                            data-z-index="0.1" opacity="1"
                                                                            transform="translate(10,46) scale(1 1)"
                                                                            clip-path="none"></g>
                                                                    </g><text x="10" text-anchor="start"
                                                                        class="highcharts-title" data-z-index="4"
                                                                        style="font-size: 1.2em; color: rgb(51, 51, 51); font-weight: bold; fill: rgb(51, 51, 51);"
                                                                        y="25">Gender-wise Verified PWDs</text><text
                                                                        x="384" text-anchor="middle"
                                                                        class="highcharts-subtitle" data-z-index="4"
                                                                        style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                        y="45"></text><text x="10" text-anchor="start"
                                                                        class="highcharts-caption" data-z-index="4"
                                                                        style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                        y="397"></text>
                                                                    <g class="highcharts-data-labels highcharts-series-0 highcharts-pie-series highcharts-tracker"
                                                                        data-z-index="6" opacity="1"
                                                                        transform="translate(10,46) scale(1 1)"
                                                                        style="cursor: pointer;">
                                                                        <path fill="none"
                                                                            class="highcharts-data-label-connector highcharts-color-0"
                                                                            stroke-width="1" stroke="#5ce1e6"
                                                                            d="M 522.800297269344 268.7833008242445 L 517.8002972693439 268.7833008242445 L 504.1860679420688 260.37778121958235 L 500.78251061025003 258.2764013184168">
                                                                        </path>
                                                                        <path fill="none"
                                                                            class="highcharts-data-label-connector highcharts-color-1"
                                                                            stroke-width="1" stroke="#ff65c3"
                                                                            d="M 225.15522463787516 91.28877973435466 L 230.15522463787516 91.28877973435466 L 243.77366490884557 99.6874751441199 L 247.17827497658817 101.78714899656121">
                                                                        </path>
                                                                        <path fill="none"
                                                                            class="highcharts-data-label-connector highcharts-color-2"
                                                                            stroke-width="1" stroke="#00e272"
                                                                            d="M 368.91530107904845 11.000021224578884 L 373.91530107902145 11.000021224578884 L 373.9233199117768 27.000019215151298 L 373.92532461996564 31.0000187127944">
                                                                        </path>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1" filter="none"
                                                                            style="cursor: pointer;"
                                                                            transform="translate(528,257)"><text x="5"
                                                                                data-z-index="1" y="16"
                                                                                style="color: rgb(0, 0, 0); font-size: 0.7em; font-weight: bold; fill: rgb(0, 0, 0);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#FFFFFF" stroke="#FFFFFF"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">Male<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>Male
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1" filter="none"
                                                                            style="opacity: 0.7; cursor: pointer;"
                                                                            transform="translate(432,227)"><text x="5"
                                                                                data-z-index="1" y="23"
                                                                                style="color: rgb(0, 0, 0); font-size: 1.2em; font-weight: bold; fill: rgb(0, 0, 0);">29,665</text>
                                                                        </g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-1"
                                                                            data-z-index="1" filter="none"
                                                                            style="cursor: pointer;"
                                                                            transform="translate(171,80)"><text x="5"
                                                                                data-z-index="1" y="16"
                                                                                style="color: rgb(0, 0, 0); font-size: 0.7em; font-weight: bold; fill: rgb(0, 0, 0);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#FFFFFF" stroke="#FFFFFF"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">Female
                                                                                    <tspan x="5" dy="0">​
                                                                                    </tspan>
                                                                                </tspan>Female
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-1"
                                                                            data-z-index="1" filter="none"
                                                                            style="opacity: 0.7; cursor: pointer;"
                                                                            transform="translate(247,112)"><text x="5"
                                                                                data-z-index="1" y="23"
                                                                                style="color: rgb(0, 0, 0); font-size: 1.2em; font-weight: bold; fill: rgb(0, 0, 0);">14,207</text>
                                                                        </g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-2"
                                                                            data-z-index="1" filter="none"
                                                                            style="cursor: pointer;"
                                                                            transform="translate(318,0)"><text x="5"
                                                                                data-z-index="1" y="16"
                                                                                style="color: rgb(0, 0, 0); font-size: 0.7em; font-weight: bold; fill: rgb(0, 0, 0);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#FFFFFF" stroke="#FFFFFF"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">Others
                                                                                    <tspan x="5" dy="0">​
                                                                                    </tspan>
                                                                                </tspan>Others
                                                                            </text></g>
                                                                    </g>
                                                                    <g class="highcharts-legend highcharts-no-tooltip"
                                                                        data-z-index="7" visibility="hidden">
                                                                        <rect fill="none"
                                                                            class="highcharts-legend-box"
                                                                            rx="0" ry="0"
                                                                            stroke="#999999" stroke-width="0"
                                                                            filter="none" x="0" y="0" width="8"
                                                                            height="8"></rect>
                                                                        <g data-z-index="1">
                                                                            <g></g>
                                                                        </g>
                                                                    </g>
                                                                </svg></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 pb-4">
                                                <div class="card h-100 new_dashboard_main_card2">
                                                    <div class="card-body">
                                                        <div id="himmat_card_pie_2" class="cls_graph"
                                                            data-highcharts-chart="1"
                                                            style="overflow: hidden; pointer-events: fill;">
                                                            <div id="highcharts-9zgir3d-4"
                                                                style="position: relative; overflow: hidden; width: 768px; height: 400px; text-align: left; line-height: normal; z-index: 0; -webkit-tap-highlight-color: rgba(0, 0, 0, 0); user-select: none; touch-action: manipulation; outline: none;"
                                                                dir="ltr" class="highcharts-container "><svg
                                                                    version="1.1" class="highcharts-root"
                                                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 1rem;"
                                                                    xmlns="http://www.w3.org/2000/svg" width="768"
                                                                    height="400" viewBox="0 0 768 400"
                                                                    role="img" aria-label="Program Status">
                                                                    <desc>Created with Highcharts 11.4.6</desc>
                                                                    <defs>
                                                                        <filter id="highcharts-drop-shadow-1">
                                                                            <feDropShadow dx="1"
                                                                                dy="1" flood-color="#000000"
                                                                                flood-opacity="0.75"
                                                                                stdDeviation="2.5"></feDropShadow>
                                                                        </filter>
                                                                    </defs>
                                                                    <rect fill="#d9d9d9" class="highcharts-background"
                                                                        filter="none" x="0" y="0" width="768"
                                                                        height="400" rx="0" ry="0">
                                                                    </rect>
                                                                    <rect fill="none"
                                                                        class="highcharts-plot-background" x="10"
                                                                        y="46" width="748" height="339"
                                                                        filter="none"></rect>
                                                                    <rect fill="none"
                                                                        class="highcharts-plot-border"
                                                                        data-z-index="1" stroke="#cccccc"
                                                                        stroke-width="0" x="10" y="46" width="748"
                                                                        height="339"></rect>
                                                                    <g class="highcharts-series-group"
                                                                        data-z-index="3" filter="none">
                                                                        <g class="highcharts-series highcharts-series-0 highcharts-pie-series highcharts-tracker"
                                                                            data-z-index="0.1" opacity="1"
                                                                            transform="translate(10,46) scale(1 1)"
                                                                            filter="none" style="cursor: pointer;"
                                                                            clip-path="none">
                                                                            <path fill="#febd59"
                                                                                d="M 373.9717912612882 31.00000287268213 A 0 0 0 0 1 373.9717912612882 31.00000287268213 A 138.5 138.5 0 0 1 373.97159126129236 31.00000291356116 A 0 0 0 0 1 373.97159126129236 31.00000291356116 L 374 169.5 A 0 0 0 0 1 374 169.5 A 0 0 0 0 0 374 169.5 A 0 0 0 0 1 374 169.5 Z"
                                                                                transform="translate(0,0)"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" stroke-linejoin="round"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#ffde59"
                                                                                d="M 373.97179387480804 31.01283480014945 A 0.012831333298949123 0.012831333298949123 0 0 1 373.9846237833112 31.00000085353082 A 138.5 138.5 0 1 1 373.93309369713626 31.000016160482403 A 0.012831333298949123 0.012831333298949123 0 0 1 373.9459312279921 31.01284248261831 L 374 169.5 A 0 0 0 0 1 374 169.5 A 0 0 0 1 0 374 169.5 A 0 0 0 0 1 374 169.5 Z"
                                                                                transform="translate(0,0)"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" stroke-linejoin="round"
                                                                                class="highcharts-point highcharts-color-1">
                                                                            </path>
                                                                        </g>
                                                                        <g class="highcharts-markers highcharts-series-0 highcharts-pie-series"
                                                                            data-z-index="0.1" opacity="1"
                                                                            transform="translate(10,46) scale(1 1)"
                                                                            clip-path="none"></g>
                                                                    </g><text x="10" text-anchor="start"
                                                                        class="highcharts-title" data-z-index="4"
                                                                        style="font-size: 1.2em; color: rgb(51, 51, 51); font-weight: bold; fill: rgb(51, 51, 51);"
                                                                        y="25">Program Status</text><text x="384"
                                                                        text-anchor="middle"
                                                                        class="highcharts-subtitle" data-z-index="4"
                                                                        style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                        y="45"></text><text x="10" text-anchor="start"
                                                                        class="highcharts-caption" data-z-index="4"
                                                                        style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                        y="397"></text>
                                                                    <g class="highcharts-data-labels highcharts-series-0 highcharts-pie-series highcharts-tracker"
                                                                        data-z-index="6" opacity="1"
                                                                        transform="translate(10,46) scale(1 1)"
                                                                        style="cursor: pointer;">
                                                                        <path fill="none"
                                                                            class="highcharts-data-label-connector highcharts-color-0"
                                                                            stroke-width="1" stroke="#febd59"
                                                                            d="M 379 11 L 374 11 L 374 27 L 374 31">
                                                                        </path>
                                                                        <path fill="none"
                                                                            class="highcharts-data-label-connector highcharts-color-1"
                                                                            stroke-width="1" stroke="#ffde59"
                                                                            d="M 379 327.33333349227905 L 374 327.33333349227905 L 374 312 L 374 308">
                                                                        </path>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1" filter="none"
                                                                            style="cursor: pointer;"
                                                                            transform="translate(384,0)"><text x="5"
                                                                                data-z-index="1" y="16"
                                                                                style="color: rgb(0, 0, 0); font-size: 0.7em; font-weight: bold; fill: rgb(0, 0, 0);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#FFFFFF" stroke="#FFFFFF"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">Benefited
                                                                                    PWDs<tspan x="5" dy="0">​
                                                                                    </tspan>
                                                                                </tspan>Benefited PWDs
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-1"
                                                                            data-z-index="1" filter="none"
                                                                            style="cursor: pointer;"
                                                                            transform="translate(384,316)"><text x="5"
                                                                                data-z-index="1" y="16"
                                                                                style="color: rgb(0, 0, 0); font-size: 0.7em; font-weight: bold; fill: rgb(0, 0, 0);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#FFFFFF" stroke="#FFFFFF"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">Remaining
                                                                                    PWDs<tspan x="5" dy="0">​
                                                                                    </tspan>
                                                                                </tspan>Remaining PWDs
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-1"
                                                                            data-z-index="1" filter="none"
                                                                            style="opacity: 0.7; cursor: pointer;"
                                                                            transform="translate(340,258)"><text x="5"
                                                                                data-z-index="1" y="23"
                                                                                style="color: rgb(0, 0, 0); font-size: 1.2em; font-weight: bold; fill: rgb(0, 0, 0);">43,879</text>
                                                                        </g>
                                                                    </g>
                                                                    <g class="highcharts-legend highcharts-no-tooltip"
                                                                        data-z-index="7" visibility="hidden">
                                                                        <rect fill="none"
                                                                            class="highcharts-legend-box"
                                                                            rx="0" ry="0"
                                                                            stroke="#999999" stroke-width="0"
                                                                            filter="none" x="0" y="0" width="8"
                                                                            height="8"></rect>
                                                                        <g data-z-index="1">
                                                                            <g></g>
                                                                        </g>
                                                                    </g>
                                                                </svg></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <script>
                                            Highcharts.chart('himmat_card_pie_1', {
                                                chart: {
                                                    type: 'pie',
                                                    backgroundColor: '#d9d9d9',
                                                },
                                                title: {
                                                    text: 'Gender-wise Verified PWDs',
                                                    align: 'left'
                                                },
                                                credits: {
                                                    enabled: false
                                                },
                                                tooltip: {
                                                    // Use formatter to apply number formatting in the tooltip
                                                    formatter: function() {
                                                        return '<b>' + this.point.name + ':</b> ' + Highcharts.numberFormat(this.point.y, 0, '.',
                                                            ',');
                                                    }
                                                },
                                                subtitle: {
                                                    text: ''
                                                },
                                                plotOptions: {
                                                    series: {
                                                        allowPointSelect: true,
                                                        cursor: 'pointer',
                                                        dataLabels: [{
                                                            enabled: true,
                                                            distance: 20,
                                                        }, {
                                                            enabled: true,
                                                            distance: -40,
                                                            style: {
                                                                fontSize: '1.2em',
                                                                textOutline: 'none',
                                                                opacity: 0.7
                                                            },
                                                            // Use formatter to format the numbers properly
                                                            formatter: function() {
                                                                return Highcharts.numberFormat(this.point.y, 0, '.',
                                                                ','); // Formats number with commas
                                                            },
                                                            filter: {
                                                                operator: '>',
                                                                property: 'percentage',
                                                                value: 10
                                                            }
                                                        }],
                                                    }
                                                },
                                                series: [{
                                                    name: 'Total Applications',
                                                    colorByPoint: true,
                                                    data: [{
                                                        name: 'Male',
                                                        y: 29665,
                                                        color: '#5ce1e6',
                                                    }, {
                                                        name: 'Female',
                                                        sliced: false,
                                                        selected: false,
                                                        y: 14207,
                                                        color: '#ff65c3',
                                                    }, {
                                                        name: 'Others',
                                                        y: 7
                                                    }]
                                                }]
                                            });
                                        </script>


                                        <script>
                                            Highcharts.chart('himmat_card_pie_2', {
                                                chart: {
                                                    type: 'pie',
                                                    backgroundColor: '#d9d9d9',
                                                },
                                                credits: {
                                                    enabled: false
                                                },
                                                title: {
                                                    text: 'Program Status',
                                                    align: 'left'
                                                },
                                                tooltip: {
                                                    // Use formatter to apply number formatting in the tooltip
                                                    formatter: function() {
                                                        return '<b>' + this.point.name + ':</b> ' + Highcharts.numberFormat(this.point.y, 0, '.',
                                                            ',');
                                                    }
                                                },
                                                subtitle: {
                                                    text: ''
                                                },
                                                plotOptions: {
                                                    series: {
                                                        allowPointSelect: true,
                                                        cursor: 'pointer',
                                                        dataLabels: [{
                                                            enabled: true,
                                                            distance: 20
                                                        }, {
                                                            enabled: true,
                                                            distance: -40,
                                                            style: {
                                                                fontSize: '1.2em',
                                                                textOutline: 'none',
                                                                opacity: 0.7
                                                            },
                                                            formatter: function() {
                                                                return Highcharts.numberFormat(this.point.y, 0, '.',
                                                                ','); // Formats number with commas
                                                            },
                                                            filter: {
                                                                operator: '>',
                                                                property: 'percentage',
                                                                value: 10
                                                            }
                                                        }]
                                                    }
                                                },
                                                series: [{
                                                    name: 'Total',
                                                    colorByPoint: true,
                                                    data: [{
                                                        name: 'Benefited PWDs',
                                                        y: 0,
                                                        color: '#febd59',
                                                    }, {
                                                        name: 'Remaining PWDs',
                                                        sliced: false,
                                                        selected: false,
                                                        y: 43879,
                                                        color: '#ffde59',
                                                    }]
                                                }]
                                            });
                                        </script>
                                        <div class="row" id="">

                                            <div class="col-md-12 pb-4">
                                                <div class="card h-100 new_dashboard_main_card2">
                                                    <div class="card-body ">
                                                        <div id="himmat_bar_chart" class="cls_graph"
                                                            data-highcharts-chart="2"
                                                            style="overflow: hidden; pointer-events: fill;">
                                                            <div id="highcharts-9zgir3d-7"
                                                                style="position: relative; overflow: hidden; width: 1594px; height: 400px; text-align: left; line-height: normal; z-index: 0; -webkit-tap-highlight-color: rgba(0, 0, 0, 0); user-select: none; touch-action: manipulation; outline: none;"
                                                                dir="ltr" class="highcharts-container "><svg
                                                                    version="1.1" class="highcharts-root"
                                                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 1rem;"
                                                                    xmlns="http://www.w3.org/2000/svg" width="1594"
                                                                    height="400" viewBox="0 0 1594 400"
                                                                    role="img"
                                                                    aria-label="District-wise Verified PWDs">
                                                                    <desc>Created with Highcharts 11.4.6</desc>
                                                                    <defs>
                                                                        <filter id="highcharts-drop-shadow-2">
                                                                            <feDropShadow dx="1"
                                                                                dy="1" flood-color="#000000"
                                                                                flood-opacity="0.75"
                                                                                stdDeviation="2.5"></feDropShadow>
                                                                        </filter>
                                                                        <clipPath id="highcharts-9zgir3d-44-">
                                                                            <rect x="0" y="0" width="1507"
                                                                                height="233" fill="none"></rect>
                                                                        </clipPath>
                                                                    </defs>
                                                                    <rect fill="#d9d9d9" class="highcharts-background"
                                                                        filter="none" x="0" y="0" width="1594"
                                                                        height="400" rx="0" ry="0">
                                                                    </rect>
                                                                    <rect fill="none"
                                                                        class="highcharts-plot-background" x="77"
                                                                        y="46" width="1507" height="233"
                                                                        filter="none"></rect>
                                                                    <g class="highcharts-grid highcharts-xaxis-grid"
                                                                        data-z-index="1">
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 118.5 46 L 118.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 202.5 46 L 202.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 286.5 46 L 286.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 370.5 46 L 370.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 453.5 46 L 453.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 537.5 46 L 537.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 621.5 46 L 621.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 704.5 46 L 704.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 788.5 46 L 788.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 872.5 46 L 872.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 956.5 46 L 956.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1039.5 46 L 1039.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1123.5 46 L 1123.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1207.5 46 L 1207.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1290.5 46 L 1290.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1374.5 46 L 1374.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1458.5 46 L 1458.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1542.5 46 L 1542.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 160.5 46 L 160.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 244.5 46 L 244.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 328.5 46 L 328.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 411.5 46 L 411.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 495.5 46 L 495.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 579.5 46 L 579.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 663.5 46 L 663.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 746.5 46 L 746.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 830.5 46 L 830.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 914.5 46 L 914.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 997.5 46 L 997.5 279" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1081.5 46 L 1081.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1165.5 46 L 1165.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1249.5 46 L 1249.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1332.5 46 L 1332.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1416.5 46 L 1416.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1500.5 46 L 1500.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 1584.5 46 L 1584.5 279"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="0" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77.5 46 L 77.5 279" opacity="1">
                                                                        </path>
                                                                    </g>
                                                                    <g class="highcharts-grid highcharts-yaxis-grid"
                                                                        data-z-index="1">
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 279.5 L 1584 279.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 267.5 L 1584 267.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 256.5 L 1584 256.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 245.5 L 1584 245.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 234.5 L 1584 234.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 223.5 L 1584 223.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 212.5 L 1584 212.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 201.5 L 1584 201.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 190.5 L 1584 190.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 179.5 L 1584 179.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 168.5 L 1584 168.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 156.5 L 1584 156.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 145.5 L 1584 145.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 134.5 L 1584 134.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 123.5 L 1584 123.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 112.5 L 1584 112.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 101.5 L 1584 101.5"
                                                                            opacity="1"></path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 90.5 L 1584 90.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 79.5 L 1584 79.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 68.5 L 1584 68.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 57.5 L 1584 57.5" opacity="1">
                                                                        </path>
                                                                        <path fill="none" stroke="#e6e6e6"
                                                                            stroke-width="1" stroke-dasharray="none"
                                                                            data-z-index="1"
                                                                            class="highcharts-grid-line"
                                                                            d="M 77 46.5 L 1584 46.5" opacity="1">
                                                                        </path>
                                                                    </g>
                                                                    <rect fill="none"
                                                                        class="highcharts-plot-border"
                                                                        data-z-index="1" stroke="#cccccc"
                                                                        stroke-width="0" x="77" y="46"
                                                                        width="1507" height="233"></rect>
                                                                    <g class="highcharts-axis highcharts-xaxis"
                                                                        data-z-index="2">
                                                                        <path fill="none"
                                                                            class="highcharts-axis-line"
                                                                            stroke="#333333" stroke-width="1"
                                                                            data-z-index="7"
                                                                            d="M 77 279.5 L 1584 279.5"></path>
                                                                    </g>
                                                                    <g class="highcharts-axis highcharts-yaxis"
                                                                        data-z-index="2"><text x="24.46875"
                                                                            data-z-index="7" text-anchor="middle"
                                                                            transform="translate(0,0) rotate(270 24.46875 162.5)"
                                                                            class="highcharts-axis-title"
                                                                            style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                            y="162.5">Total</text>
                                                                        <path fill="none"
                                                                            class="highcharts-axis-line"
                                                                            stroke="#333333" stroke-width="0"
                                                                            data-z-index="7" d="M 77 46 L 77 279">
                                                                        </path>
                                                                    </g>
                                                                    <g class="highcharts-series-group"
                                                                        data-z-index="3" filter="none">
                                                                        <g class="highcharts-series highcharts-series-0 highcharts-column-series highcharts-tracker"
                                                                            data-z-index="0.1" opacity="1"
                                                                            transform="translate(77,46) scale(1 1)"
                                                                            clip-path="url(#highcharts-9zgir3d-44-)">
                                                                            <path fill="#41b8d6"
                                                                                d="M 8.5 153.5 L 32.5 153.5 A 3 3 0 0 1 35.5 156.5 L 35.5 233.5 A 0 0 0 0 1 35.5 233.5 L 5.5 233.5 A 0 0 0 0 1 5.5 233.5 L 5.5 156.5 A 3 3 0 0 1 8.5 153.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 50.5 98.5 L 74.5 98.5 A 3 3 0 0 1 77.5 101.5 L 77.5 233.5 A 0 0 0 0 1 77.5 233.5 L 47.5 233.5 A 0 0 0 0 1 47.5 233.5 L 47.5 101.5 A 3 3 0 0 1 50.5 98.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 92.5 92.5 L 116.5 92.5 A 3 3 0 0 1 119.5 95.5 L 119.5 233.5 A 0 0 0 0 1 119.5 233.5 L 89.5 233.5 A 0 0 0 0 1 89.5 233.5 L 89.5 95.5 A 3 3 0 0 1 92.5 92.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 134.5 54.5 L 158.5 54.5 A 3 3 0 0 1 161.5 57.5 L 161.5 233.5 A 0 0 0 0 1 161.5 233.5 L 131.5 233.5 A 0 0 0 0 1 131.5 233.5 L 131.5 57.5 A 3 3 0 0 1 134.5 54.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 176.5 132.5 L 200.5 132.5 A 3 3 0 0 1 203.5 135.5 L 203.5 233.5 A 0 0 0 0 1 203.5 233.5 L 173.5 233.5 A 0 0 0 0 1 173.5 233.5 L 173.5 135.5 A 3 3 0 0 1 176.5 132.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 218.5 199.5 L 242.5 199.5 A 3 3 0 0 1 245.5 202.5 L 245.5 233.5 A 0 0 0 0 1 245.5 233.5 L 215.5 233.5 A 0 0 0 0 1 215.5 233.5 L 215.5 202.5 A 3 3 0 0 1 218.5 199.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 260.5 81.5 L 284.5 81.5 A 3 3 0 0 1 287.5 84.5 L 287.5 233.5 A 0 0 0 0 1 287.5 233.5 L 257.5 233.5 A 0 0 0 0 1 257.5 233.5 L 257.5 84.5 A 3 3 0 0 1 260.5 81.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 301.5 80.5 L 325.5 80.5 A 3 3 0 0 1 328.5 83.5 L 328.5 233.5 A 0 0 0 0 1 328.5 233.5 L 298.5 233.5 A 0 0 0 0 1 298.5 233.5 L 298.5 83.5 A 3 3 0 0 1 301.5 80.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 343.5 165.5 L 367.5 165.5 A 3 3 0 0 1 370.5 168.5 L 370.5 233.5 A 0 0 0 0 1 370.5 233.5 L 340.5 233.5 A 0 0 0 0 1 340.5 233.5 L 340.5 168.5 A 3 3 0 0 1 343.5 165.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 385.5 161.5 L 409.5 161.5 A 3 3 0 0 1 412.5 164.5 L 412.5 233.5 A 0 0 0 0 1 412.5 233.5 L 382.5 233.5 A 0 0 0 0 1 382.5 233.5 L 382.5 164.5 A 3 3 0 0 1 385.5 161.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 427.5 182.5 L 451.5 182.5 A 3 3 0 0 1 454.5 185.5 L 454.5 233.5 A 0 0 0 0 1 454.5 233.5 L 424.5 233.5 A 0 0 0 0 1 424.5 233.5 L 424.5 185.5 A 3 3 0 0 1 427.5 182.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 469.5 17.5 L 493.5 17.5 A 3 3 0 0 1 496.5 20.5 L 496.5 233.5 A 0 0 0 0 1 496.5 233.5 L 466.5 233.5 A 0 0 0 0 1 466.5 233.5 L 466.5 20.5 A 3 3 0 0 1 469.5 17.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 511.5 156.5 L 535.5 156.5 A 3 3 0 0 1 538.5 159.5 L 538.5 233.5 A 0 0 0 0 1 538.5 233.5 L 508.5 233.5 A 0 0 0 0 1 508.5 233.5 L 508.5 159.5 A 3 3 0 0 1 511.5 156.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 553.5 45.5 L 577.5 45.5 A 3 3 0 0 1 580.5 48.5 L 580.5 233.5 A 0 0 0 0 1 580.5 233.5 L 550.5 233.5 A 0 0 0 0 1 550.5 233.5 L 550.5 48.5 A 3 3 0 0 1 553.5 45.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 594.5 128.5 L 618.5 128.5 A 3 3 0 0 1 621.5 131.5 L 621.5 233.5 A 0 0 0 0 1 621.5 233.5 L 591.5 233.5 A 0 0 0 0 1 591.5 233.5 L 591.5 131.5 A 3 3 0 0 1 594.5 128.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 636.5 91.5 L 660.5 91.5 A 3 3 0 0 1 663.5 94.5 L 663.5 233.5 A 0 0 0 0 1 663.5 233.5 L 633.5 233.5 A 0 0 0 0 1 633.5 233.5 L 633.5 94.5 A 3 3 0 0 1 636.5 91.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 678.5 52.5 L 702.5 52.5 A 3 3 0 0 1 705.5 55.5 L 705.5 233.5 A 0 0 0 0 1 705.5 233.5 L 675.5 233.5 A 0 0 0 0 1 675.5 233.5 L 675.5 55.5 A 3 3 0 0 1 678.5 52.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 720.5 124.5 L 744.5 124.5 A 3 3 0 0 1 747.5 127.5 L 747.5 233.5 A 0 0 0 0 1 747.5 233.5 L 717.5 233.5 A 0 0 0 0 1 717.5 233.5 L 717.5 127.5 A 3 3 0 0 1 720.5 124.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 762.5 170.5 L 786.5 170.5 A 3 3 0 0 1 789.5 173.5 L 789.5 233.5 A 0 0 0 0 1 789.5 233.5 L 759.5 233.5 A 0 0 0 0 1 759.5 233.5 L 759.5 173.5 A 3 3 0 0 1 762.5 170.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 804.5 163.5 L 828.5 163.5 A 3 3 0 0 1 831.5 166.5 L 831.5 233.5 A 0 0 0 0 1 831.5 233.5 L 801.5 233.5 A 0 0 0 0 1 801.5 233.5 L 801.5 166.5 A 3 3 0 0 1 804.5 163.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 846.5 45.5 L 870.5 45.5 A 3 3 0 0 1 873.5 48.5 L 873.5 233.5 A 0 0 0 0 1 873.5 233.5 L 843.5 233.5 A 0 0 0 0 1 843.5 233.5 L 843.5 48.5 A 3 3 0 0 1 846.5 45.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 888.5 166.5 L 912.5 166.5 A 3 3 0 0 1 915.5 169.5 L 915.5 233.5 A 0 0 0 0 1 915.5 233.5 L 885.5 233.5 A 0 0 0 0 1 885.5 233.5 L 885.5 169.5 A 3 3 0 0 1 888.5 166.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 929.5 92.5 L 953.5 92.5 A 3 3 0 0 1 956.5 95.5 L 956.5 233.5 A 0 0 0 0 1 956.5 233.5 L 926.5 233.5 A 0 0 0 0 1 926.5 233.5 L 926.5 95.5 A 3 3 0 0 1 929.5 92.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 971.5 163.5 L 995.5 163.5 A 3 3 0 0 1 998.5 166.5 L 998.5 233.5 A 0 0 0 0 1 998.5 233.5 L 968.5 233.5 A 0 0 0 0 1 968.5 233.5 L 968.5 166.5 A 3 3 0 0 1 971.5 163.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1013.5 185.5 L 1037.5 185.5 A 3 3 0 0 1 1040.5 188.5 L 1040.5 233.5 A 0 0 0 0 1 1040.5 233.5 L 1010.5 233.5 A 0 0 0 0 1 1010.5 233.5 L 1010.5 188.5 A 3 3 0 0 1 1013.5 185.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1055.5 87.5 L 1079.5 87.5 A 3 3 0 0 1 1082.5 90.5 L 1082.5 233.5 A 0 0 0 0 1 1082.5 233.5 L 1052.5 233.5 A 0 0 0 0 1 1052.5 233.5 L 1052.5 90.5 A 3 3 0 0 1 1055.5 87.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1097.5 137.5 L 1121.5 137.5 A 3 3 0 0 1 1124.5 140.5 L 1124.5 233.5 A 0 0 0 0 1 1124.5 233.5 L 1094.5 233.5 A 0 0 0 0 1 1094.5 233.5 L 1094.5 140.5 A 3 3 0 0 1 1097.5 137.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1139.5 98.5 L 1163.5 98.5 A 3 3 0 0 1 1166.5 101.5 L 1166.5 233.5 A 0 0 0 0 1 1166.5 233.5 L 1136.5 233.5 A 0 0 0 0 1 1136.5 233.5 L 1136.5 101.5 A 3 3 0 0 1 1139.5 98.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1181.5 117.5 L 1205.5 117.5 A 3 3 0 0 1 1208.5 120.5 L 1208.5 233.5 A 0 0 0 0 1 1208.5 233.5 L 1178.5 233.5 A 0 0 0 0 1 1178.5 233.5 L 1178.5 120.5 A 3 3 0 0 1 1181.5 117.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1222.5 116.5 L 1246.5 116.5 A 3 3 0 0 1 1249.5 119.5 L 1249.5 233.5 A 0 0 0 0 1 1249.5 233.5 L 1219.5 233.5 A 0 0 0 0 1 1219.5 233.5 L 1219.5 119.5 A 3 3 0 0 1 1222.5 116.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1264.5 128.5 L 1288.5 128.5 A 3 3 0 0 1 1291.5 131.5 L 1291.5 233.5 A 0 0 0 0 1 1291.5 233.5 L 1261.5 233.5 A 0 0 0 0 1 1261.5 233.5 L 1261.5 131.5 A 3 3 0 0 1 1264.5 128.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1306.5 53.5 L 1330.5 53.5 A 3 3 0 0 1 1333.5 56.5 L 1333.5 233.5 A 0 0 0 0 1 1333.5 233.5 L 1303.5 233.5 A 0 0 0 0 1 1303.5 233.5 L 1303.5 56.5 A 3 3 0 0 1 1306.5 53.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1348.5 146.5 L 1372.5 146.5 A 3 3 0 0 1 1375.5 149.5 L 1375.5 233.5 A 0 0 0 0 1 1375.5 233.5 L 1345.5 233.5 A 0 0 0 0 1 1345.5 233.5 L 1345.5 149.5 A 3 3 0 0 1 1348.5 146.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1390.5 161.5 L 1414.5 161.5 A 3 3 0 0 1 1417.5 164.5 L 1417.5 233.5 A 0 0 0 0 1 1417.5 233.5 L 1387.5 233.5 A 0 0 0 0 1 1387.5 233.5 L 1387.5 164.5 A 3 3 0 0 1 1390.5 161.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1432.5 151.5 L 1456.5 151.5 A 3 3 0 0 1 1459.5 154.5 L 1459.5 233.5 A 0 0 0 0 1 1459.5 233.5 L 1429.5 233.5 A 0 0 0 0 1 1429.5 233.5 L 1429.5 154.5 A 3 3 0 0 1 1432.5 151.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                            <path fill="#41b8d6"
                                                                                d="M 1474.5 124.5 L 1498.5 124.5 A 3 3 0 0 1 1501.5 127.5 L 1501.5 233.5 A 0 0 0 0 1 1501.5 233.5 L 1471.5 233.5 A 0 0 0 0 1 1471.5 233.5 L 1471.5 127.5 A 3 3 0 0 1 1474.5 124.5 Z"
                                                                                stroke="#ffffff" stroke-width="1"
                                                                                opacity="1" filter="none"
                                                                                class="highcharts-point highcharts-color-0">
                                                                            </path>
                                                                        </g>
                                                                        <g class="highcharts-markers highcharts-series-0 highcharts-column-series"
                                                                            data-z-index="0.1" opacity="1"
                                                                            transform="translate(77,46) scale(1 1)"
                                                                            clip-path="none"></g>
                                                                    </g><text x="10" text-anchor="start"
                                                                        class="highcharts-title" data-z-index="4"
                                                                        style="font-size: 1.2em; color: rgb(51, 51, 51); font-weight: bold; fill: rgb(51, 51, 51);"
                                                                        y="25">District-wise Verified PWDs</text><text
                                                                        x="797" text-anchor="middle"
                                                                        class="highcharts-subtitle" data-z-index="4"
                                                                        style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                        y="45"></text><text x="10" text-anchor="start"
                                                                        class="highcharts-caption" data-z-index="4"
                                                                        style="color: rgb(102, 102, 102); font-size: 0.8em; fill: rgb(102, 102, 102);"
                                                                        y="397"></text>
                                                                    <g class="highcharts-data-labels highcharts-series-0 highcharts-column-series highcharts-tracker"
                                                                        data-z-index="6" opacity="1"
                                                                        transform="translate(77,46) scale(1 1)">
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(2,170) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">855<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>855
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(39,120) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1453<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1453
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(81,114) rotate(-90 23.529949188232422 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1523<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1523
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(123,76) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1928<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1928
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(165,154) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1092<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1092
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(212,216) rotate(-90 18.908854484558105 13)"
                                                                            filter="none" visibility="hidden"><text
                                                                                x="5" data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">359<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>359
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(249,103) rotate(-90 23.529949188232422 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1640<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1640
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(290,102) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1654<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1654
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(337,182) rotate(-90 18.908854484558105 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">733<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>733
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(379,178) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">771<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>771
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(421,199) rotate(-90 18.908854484558105 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">549<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>549
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(458,39) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">2334<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>2334
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(505,173) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">827<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>827
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(542,67) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">2032<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>2032
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(583,150) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1128<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1128
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(625,113) rotate(-90 23.529949188232422 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1528<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1528
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(667,74) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1956<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1956
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(709,146) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1176<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1176
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(756,187) rotate(-90 18.908854484558105 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">673<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>673
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(798,180) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">751<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>751
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(835,67) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">2024<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>2024
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(882,183) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">714<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>714
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(918,114) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1515<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1515
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(965,180) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">754<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>754
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1007,202) rotate(-90 18.908854484558105 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">519<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>519
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1044,109) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1576<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1576
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1086,159) rotate(-90 23.529949188232422 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1028<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1028
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1128,120) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1454<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1454
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1170,139) rotate(-90 23.529949188232422 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1245<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1245
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1211,138) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1255<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1255
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1253,150) rotate(-90 23.529949188232422 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1129<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1129
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1295,75) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1946<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1946
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1342,163) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">931<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>931
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1384,178) rotate(-90 18.908854484558105 13)"
                                                                            filter="none" opacity="1"
                                                                            style="pointer-events: auto;"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">770<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>770
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1426,168) rotate(-90 18.908854484558105 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">883<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>883
                                                                            </text></g>
                                                                        <g class="highcharts-label highcharts-data-label highcharts-data-label-color-0"
                                                                            data-z-index="1"
                                                                            transform="translate(1463,146) rotate(-90 23.529949188232422 13)"
                                                                            filter="none"><text x="5"
                                                                                data-z-index="1" y="18"
                                                                                style="color: rgb(255, 255, 255); font-family: Verdana, sans-serif; font-size: 13px; font-weight: bold; fill: rgb(255, 255, 255);">
                                                                                <tspan class="highcharts-text-outline"
                                                                                    fill="#000000" stroke="#000000"
                                                                                    stroke-width="2px"
                                                                                    stroke-linejoin="round">1174<tspan
                                                                                        x="5" dy="0">​</tspan>
                                                                                </tspan>1174
                                                                            </text></g>
                                                                    </g>
                                                                    <g class="highcharts-axis-labels highcharts-xaxis-labels"
                                                                        data-z-index="7"><text x="100.99468494069616"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 100.99468494069616 303)"
                                                                            y="303" opacity="1">Attock</text><text
                                                                            x="184.71690716291613"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 184.71690716291613 303)"
                                                                            y="303"
                                                                            opacity="1">Bahawalpur</text><text
                                                                            x="268.43912938514615"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 268.43912938514615 303)"
                                                                            y="303" opacity="1">Chakwal</text><text
                                                                            x="352.16135160736616"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 352.16135160736616 303)"
                                                                            y="303" opacity="1">Dera Ghazi
                                                                            Khan</text><text x="435.88357382958617"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 435.88357382958617 303)"
                                                                            y="303"
                                                                            opacity="1">Gujranwala</text><text
                                                                            x="519.6057960518061"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 519.6057960518061 303)"
                                                                            y="303"
                                                                            opacity="1">Hafizabad</text><text
                                                                            x="603.3280182740261"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 603.3280182740261 303)"
                                                                            y="303" opacity="1">Jhelum</text><text
                                                                            x="687.0502404962562"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 687.0502404962562 303)"
                                                                            y="303"
                                                                            opacity="1">Khanewal</text><text
                                                                            x="770.7724627184762"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 770.7724627184762 303)"
                                                                            y="303" opacity="1">Lahore</text><text
                                                                            x="854.4946849406961"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 854.4946849406961 303)"
                                                                            y="303" opacity="1">Lodhran</text><text
                                                                            x="938.2169071629161"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 938.2169071629161 303)"
                                                                            y="303"
                                                                            opacity="1">Mianwali</text><text
                                                                            x="1021.9391293851862"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1021.9391293851862 303)"
                                                                            y="303"
                                                                            opacity="1">Muzaffargarh</text><text
                                                                            x="1105.6613516073862"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1105.6613516073862 303)"
                                                                            y="303" opacity="1">Narowal</text><text
                                                                            x="1189.383573829586"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1189.383573829586 303)"
                                                                            y="303"
                                                                            opacity="1">Pakpattan</text><text
                                                                            x="1273.105796051786"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1273.105796051786 303)"
                                                                            y="303"
                                                                            opacity="1">Rajanpur</text><text
                                                                            x="1356.8280182739861"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1356.8280182739861 303)"
                                                                            y="303" opacity="1">Sahiwal</text><text
                                                                            x="1440.550240496286"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1440.550240496286 303)"
                                                                            y="303"
                                                                            opacity="1">Sheikhupura</text><text
                                                                            x="1524.2724627184862"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1524.2724627184862 303)"
                                                                            y="303" opacity="1">Toba Tek
                                                                            Singh</text><text x="142.85579605180618"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 142.85579605180618 303)"
                                                                            y="303"
                                                                            opacity="1">Bahawalnagar</text><text
                                                                            x="226.57801827402614"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 226.57801827402614 303)"
                                                                            y="303" opacity="1">Bhakkar</text><text
                                                                            x="310.30024049625615"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 310.30024049625615 303)"
                                                                            y="303" opacity="1">Chiniot</text><text
                                                                            x="394.02246271847616"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 394.02246271847616 303)"
                                                                            y="303"
                                                                            opacity="1">Faisalabad</text><text
                                                                            x="477.7446849406962"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 477.7446849406962 303)"
                                                                            y="303" opacity="1">Gujrat</text><text
                                                                            x="561.4669071629161"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 561.4669071629161 303)"
                                                                            y="303" opacity="1">Jhang</text><text
                                                                            x="645.1891293851461"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 645.1891293851461 303)"
                                                                            y="303" opacity="1">Kasur</text><text
                                                                            x="728.9113516073661"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 728.9113516073661 303)"
                                                                            y="303" opacity="1">Khushab</text><text
                                                                            x="812.6335738295861"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 812.6335738295861 303)"
                                                                            y="303" opacity="1">Layyah</text><text
                                                                            x="896.3557960518061"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 896.3557960518061 303)"
                                                                            y="303" opacity="1">Mandi
                                                                            Bahauddin</text><text x="980.0780182740261"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 980.0780182740261 303)"
                                                                            y="303" opacity="1">Multan</text><text
                                                                            x="1063.800240496286"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1063.800240496286 303)"
                                                                            y="303" opacity="1">Nankana
                                                                            Sahib</text><text x="1147.5224627184862"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1147.5224627184862 303)"
                                                                            y="303" opacity="1">Okara</text><text
                                                                            x="1231.244684940686"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1231.244684940686 303)"
                                                                            y="303" opacity="1">Rahim Yar
                                                                            Khan</text><text x="1314.9669071628862"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1314.9669071628862 303)"
                                                                            y="303"
                                                                            opacity="1">Rawalpindi</text><text
                                                                            x="1398.689129385186"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1398.689129385186 303)"
                                                                            y="303"
                                                                            opacity="1">Sargodha</text><text
                                                                            x="1482.4113516073862"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1482.4113516073862 303)"
                                                                            y="303" opacity="1">Sialkot</text><text
                                                                            x="1566.133573829586"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 13px; font-family: Verdana, sans-serif; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0) rotate(-45 1566.133573829586 303)"
                                                                            y="303" opacity="1">Vehari</text></g>
                                                                    <g class="highcharts-axis-labels highcharts-yaxis-labels"
                                                                        data-z-index="7"><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="284"
                                                                            opacity="1">0</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="162"
                                                                            opacity="1">1320</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="273"
                                                                            opacity="1">120</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="262"
                                                                            opacity="1">240</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="251"
                                                                            opacity="1">360</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="240"
                                                                            opacity="1">480</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="229"
                                                                            opacity="1">600</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="217"
                                                                            opacity="1">720</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="206"
                                                                            opacity="1">840</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="195"
                                                                            opacity="1">960</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="184"
                                                                            opacity="1">1080</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="173"
                                                                            opacity="1">1200</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="151"
                                                                            opacity="1">1440</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="140"
                                                                            opacity="1">1560</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="129"
                                                                            opacity="1">1680</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="118"
                                                                            opacity="1">1800</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="106"
                                                                            opacity="1">1920</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="95"
                                                                            opacity="1">2040</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="84"
                                                                            opacity="1">2160</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="73"
                                                                            opacity="1">2280</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="62"
                                                                            opacity="1">2400</text><text x="62"
                                                                            style="color: rgb(51, 51, 51); cursor: default; font-size: 0.8em; fill: rgb(51, 51, 51);"
                                                                            text-anchor="end"
                                                                            transform="translate(0,0)" y="51"
                                                                            opacity="1">2520</text></g>
                                                                </svg></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>

                                        <script>
                                            Highcharts.chart('himmat_bar_chart', {
                                                chart: {
                                                    type: 'column',
                                                    backgroundColor: '#d9d9d9',
                                                },
                                                credits: {
                                                    enabled: false
                                                },
                                                title: {
                                                    text: 'District-wise Verified PWDs',
                                                    align: 'left'
                                                },

                                                xAxis: {
                                                    type: 'category',
                                                    labels: {
                                                        autoRotation: [-45, -90],
                                                        style: {
                                                            fontSize: '13px',
                                                            fontFamily: 'Verdana, sans-serif'
                                                        }
                                                    }
                                                },
                                                yAxis: {
                                                    min: 0,
                                                    tickInterval: 10,
                                                    title: {
                                                        text: 'Total '
                                                    }
                                                },
                                                legend: {
                                                    enabled: false
                                                },
                                                tooltip: {
                                                    pointFormat: 'Total : <b>{point.y:.0f}</b>'
                                                },
                                                series: [{
                                                    name: 'Population',
                                                    colors: [
                                                        '#41b8d6'
                                                    ],
                                                    colorByPoint: true,
                                                    groupPadding: 0,
                                                    pointWidth: 30,
                                                    data: [
                                                        ['Attock', 855],
                                                        ['Bahawalnagar', 1453],
                                                        ['Bahawalpur', 1523],
                                                        ['Bhakkar', 1928],
                                                        ['Chakwal', 1092],
                                                        ['Chiniot', 359],
                                                        ['Dera Ghazi Khan', 1640],
                                                        ['Faisalabad', 1654],
                                                        ['Gujranwala', 733],
                                                        ['Gujrat', 771],
                                                        ['Hafizabad', 549],
                                                        ['Jhang', 2334],
                                                        ['Jhelum', 827],
                                                        ['Kasur', 2032],
                                                        ['Khanewal', 1128],
                                                        ['Khushab', 1528],
                                                        ['Lahore', 1956],
                                                        ['Layyah', 1176],
                                                        ['Lodhran', 673],
                                                        ['Mandi Bahauddin', 751],
                                                        ['Mianwali', 2024],
                                                        ['Multan', 714],
                                                        ['Muzaffargarh', 1515],
                                                        ['Nankana Sahib', 754],
                                                        ['Narowal', 519],
                                                        ['Okara', 1576],
                                                        ['Pakpattan', 1028],
                                                        ['Rahim Yar Khan', 1454],
                                                        ['Rajanpur', 1245],
                                                        ['Rawalpindi', 1255],
                                                        ['Sahiwal', 1129],
                                                        ['Sargodha', 1946],
                                                        ['Sheikhupura', 931],
                                                        ['Sialkot', 770],
                                                        ['Toba Tek Singh', 883],
                                                        ['Vehari', 1174],

                                                    ],
                                                    dataLabels: {
                                                        enabled: true,
                                                        rotation: -90,
                                                        color: '#FFFFFF',
                                                        inside: true,
                                                        verticalAlign: 'top',
                                                        format: '{point.y:.0f}', // one decimal
                                                        y: 10, // 10 pixels down from the top
                                                        style: {
                                                            fontSize: '13px',
                                                            fontFamily: 'Verdana, sans-serif'
                                                        },
                                                        pointWidth: 50,
                                                    }
                                                }]
                                            });
                                        </script>



                                        <div class="new_dashboard_main_card mb-4">
                                            <div class="card-body p-4">
                                                <h2 class="section_main_title mb-3">Data Shared with BOP</h2>

                                                <div class="table-responsive cls_listing_applications">
                                                    <div id="id_himat_bop_data_wrapper"
                                                        class="dt-container dt-bootstrap5">
                                                        <div class="row mt-2 justify-content-between">
                                                            <div class="col-md-auto me-auto ">
                                                                <div class="dt-length"><select
                                                                        name="id_himat_bop_data_length"
                                                                        aria-controls="id_himat_bop_data"
                                                                        class="form-select form-select-sm"
                                                                        id="dt-length-1">
                                                                        <option value="10">10</option>
                                                                        <option value="25">25</option>
                                                                        <option value="50">50</option>
                                                                        <option value="100">100</option>
                                                                    </select><label for="dt-length-1"> entries per
                                                                        page</label></div>
                                                            </div>
                                                            <div class="col-md-auto ms-auto ">
                                                                <div class="dt-search"><label
                                                                        for="dt-search-1">Search:</label><input
                                                                        type="search"
                                                                        class="form-control form-control-sm"
                                                                        id="dt-search-1" placeholder=""
                                                                        aria-controls="id_himat_bop_data"></div>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2 justify-content-md-center">
                                                            <div class="col-12 ">
                                                                <table id="id_himat_bop_data"
                                                                    class="display table table-striped table-hover w-100 dataTable"
                                                                    aria-describedby="id_himat_bop_data_info"
                                                                    style="width: 1142px;">
                                                                    <colgroup>
                                                                        <col style="width: 91.3542px;">
                                                                        <col style="width: 879.354px;">
                                                                        <col style="width: 171.292px;">
                                                                    </colgroup>
                                                                    <thead>
                                                                        <tr style="background: #cccfd1"
                                                                            role="row">
                                                                            <th style="text-align:center !important;"
                                                                                valign="middle" width="8%"
                                                                                data-dt-column="0" rowspan="1"
                                                                                colspan="1"
                                                                                class="dt-type-numeric dt-orderable-asc dt-orderable-desc"
                                                                                aria-label="Sr.#: Activate to invert sorting: Activate to sort"
                                                                                tabindex="0"><span
                                                                                    class="dt-column-title"
                                                                                    role="button">Sr.#</span><span
                                                                                    class="dt-column-order"></span>
                                                                            </th>
                                                                            <th style="text-align:left !important;"
                                                                                valign="middle" data-dt-column="1"
                                                                                rowspan="1" colspan="1"
                                                                                class="dt-orderable-asc dt-orderable-desc"
                                                                                aria-label="Date: Activate to sort: Activate to sort"
                                                                                tabindex="0"><span
                                                                                    class="dt-column-title"
                                                                                    role="button">Date</span><span
                                                                                    class="dt-column-order"></span>
                                                                            </th>
                                                                            <th style="text-align:center !important;"
                                                                                valign="middle" width="15%"
                                                                                data-dt-column="2" rowspan="1"
                                                                                colspan="1"
                                                                                class="dt-type-numeric dt-orderable-asc dt-orderable-desc"
                                                                                aria-label="Total: Activate to sort: Activate to sort"
                                                                                tabindex="0"><span
                                                                                    class="dt-column-title"
                                                                                    role="button">Total</span><span
                                                                                    class="dt-column-order"></span>
                                                                            </th>
                                                                        </tr>
                                                                    </thead>

                                                                    <tbody>

















                                                                        <tr>
                                                                            <td class="dt-type-numeric">1 </td>
                                                                            <td>06-09-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,424 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">2 </td>
                                                                            <td>05-09-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,748 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">3 </td>
                                                                            <td>04-09-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,658 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">4 </td>
                                                                            <td>03-09-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,704 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">5 </td>
                                                                            <td>02-09-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,983 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">6 </td>
                                                                            <td>01-09-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">780 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">7 </td>
                                                                            <td>31-08-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,042 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">8 </td>
                                                                            <td>30-08-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">1,191 </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="dt-type-numeric">9 </td>
                                                                            <td>28-08-2024 </td>
                                                                            <td style="text-align:center !important;"
                                                                                class="dt-type-numeric">28,939 </td>
                                                                        </tr>
                                                                    </tbody>
                                                                    <tfoot>
                                                                        <tr role="row">
                                                                            <td data-dt-column="0" rowspan="1"
                                                                                colspan="1"
                                                                                class="dt-type-numeric"><span
                                                                                    class="dt-column-title"> </span>
                                                                            </td>
                                                                            <td data-dt-column="1" rowspan="1"
                                                                                colspan="1"><span
                                                                                    class="dt-column-title"><strong>Total</strong>
                                                                                </span></td>
                                                                            <td style="text-align:center !important;"
                                                                                data-dt-column="2" rowspan="1"
                                                                                colspan="1"
                                                                                class="dt-type-numeric"><span
                                                                                    class="dt-column-title"><strong>40,469
                                                                                    </strong></span></td>
                                                                        </tr>
                                                                    </tfoot>

                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2 justify-content-between">
                                                            <div class="col-md-auto me-auto ">
                                                                <div class="dt-info" aria-live="polite"
                                                                    id="id_himat_bop_data_info" role="status">
                                                                    Showing 1 to 9 of 9 entries</div>
                                                            </div>
                                                            <div class="col-md-auto ms-auto ">
                                                                <div class="dt-paging paging_full_numbers">
                                                                    <ul class="pagination">
                                                                        <li
                                                                            class="dt-paging-button page-item disabled">
                                                                            <a class="page-link first"
                                                                                aria-controls="id_himat_bop_data"
                                                                                aria-disabled="true"
                                                                                aria-label="First"
                                                                                data-dt-idx="first"
                                                                                tabindex="-1">«</a></li>
                                                                        <li
                                                                            class="dt-paging-button page-item disabled">
                                                                            <a class="page-link previous"
                                                                                aria-controls="id_himat_bop_data"
                                                                                aria-disabled="true"
                                                                                aria-label="Previous"
                                                                                data-dt-idx="previous"
                                                                                tabindex="-1">‹</a></li>
                                                                        <li class="dt-paging-button page-item active">
                                                                            <a href="#" class="page-link"
                                                                                aria-controls="id_himat_bop_data"
                                                                                aria-current="page" data-dt-idx="0"
                                                                                tabindex="0">1</a></li>
                                                                        <li
                                                                            class="dt-paging-button page-item disabled">
                                                                            <a class="page-link next"
                                                                                aria-controls="id_himat_bop_data"
                                                                                aria-disabled="true"
                                                                                aria-label="Next" data-dt-idx="next"
                                                                                tabindex="-1">›</a></li>
                                                                        <li
                                                                            class="dt-paging-button page-item disabled">
                                                                            <a class="page-link last"
                                                                                aria-controls="id_himat_bop_data"
                                                                                aria-disabled="true"
                                                                                aria-label="Last" data-dt-idx="last"
                                                                                tabindex="-1">»</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>


                                        <script src="https://cmdashboard.punjab.gov.pk/assets/js/dataTables.js"></script>
                                        <script src="https://cmdashboard.punjab.gov.pk/assets/js/dataTables.bootstrap5.js"></script>
                                        <script type="text/javascript">
                                            $(document).ready(function() {
                                                // new DataTable('#dc_rates');
                                                $('#id_himat_bop_data').DataTable().destroy();
                                                new DataTable('#id_himat_bop_data', {
                                                    order: true,
                                                    "pageLength": 25
                                                });

                                            });
                                        </script>


                                    </span>
                                </div>







                            </div>

                            <!-- html by Naveed start -->
                        </div>

                    </div>
                </div>
            </main>
            <div
                class="d-flex align-items-center justify-content-between flex-wrap container-fluid py-3 cmDashFooter">
                <p class="mb-md-0 mb-2 text-muted me-md-3" style="font-size:14px; color:#FFF !important;">

                    © Chief Minister Dashboard 2024, Government of the Punjab
                </p>
                <p class="mb-0 text-muted" style="font-size:14px; color:#FFF !important;">
                    Powered by: Punjab Information Technology Board
                </p>
            </div>
        </div>
        <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->


    <script src="https://cmdashboard.punjab.gov.pk/assets/js/jquery-3.6.0.min.js"></script>
    <script src="https://cmdashboard.punjab.gov.pk/assets/js/bootstrap.bundle.min.js"></script>
    <!--<script src="https://cmdashboard.punjab.gov.pk/assets/js/main.js"></script>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
    <script src="https://cmdashboard.punjab.gov.pk/assets/js/dataTables.js"></script>
    <script src="https://cmdashboard.punjab.gov.pk/assets/js/dataTables.bootstrap5.js"></script>
    <script src="https://cmdashboard.punjab.gov.pk/assets/js/slick.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>



    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
            $('#id_search_box').on('input', function() {
                var query = $(this).val();
                var filter_type = $('#seach_filter_type').val();
                if (query.length > 2) {
                    $.ajax({
                        url: 'https://cmdashboard.punjab.gov.pk/cm/load_seach_data',
                        method: 'POST',
                        data: {
                            q: query,
                            '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                            'filter_type': filter_type
                        },
                        success: function(data) {
                            var obj = eval(data);
                            $('#results_search').html(obj.html);
                        }
                    });
                } else {
                    $('#results_search').html('');
                }
            });



            $(document).on('input', '#id_search_box_ff', function(event) {
                var query = $(this).val();
                var filter_type = $('#seach_filter_type_ff').val();
                if (query.length > 2) {
                    $.ajax({
                        url: 'https://cmdashboard.punjab.gov.pk/cm/load_seach_data_ff',
                        method: 'POST',
                        data: {
                            q: query,
                            '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                            'filter_type': filter_type
                        },
                        success: function(data) {
                            var obj = eval(data);
                            $('#results_search_ff').html(obj.html);
                        }
                    });
                } else {
                    $('#results_search_ff').html('');
                }
            });

        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            $(document).on('click', '.cls_li_search', function(event) {
                event.stopPropagation();
                text = $(this).data('keyword');
                $('#id_search_box').val(text);
                $('#results_search').html('');
                var filter_type = $('#seach_filter_type').val();
                load_result(filter_type, 1);
            });

            $(document).on('click', '#id_search_box', function(event) {
                event.stopPropagation();
                var filter_search_keyword = $('#id_search_box').val();
                //alert(filter_search_keyword);

            });

            $('body').click(function() {
                $('#results_search').html('');
                $('#id_search_box').val('');
            });

        });

        health_load_result(1);

        function health_load_result(flg) {
            //alert(filter_item_type);

            var filter_date = '';

            //if(flg>1) {
            filter_date = $('#health_date').val();
            $('#id_loading_process_health').show();
            //}

            $.post('https://cmdashboard.punjab.gov.pk/cm/health_load_filter_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_date': filter_date
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_health').hide();
                if (obj.status == 'success') {

                    $('#result_health').html(obj.html);
                } else {
                    $('#result_health').html(obj.message);
                }
            }, "json");
        }

        function health_init_load_result(flg) {
            //alert(filter_item_type);

            var filter_date = '';

            //if(flg>1) {
            filter_date = $('#health_init_date').val();
            $('#id_loading_process_health_init').show();
            //}

            $.post('https://cmdashboard.punjab.gov.pk/cm/health_init_load_filter_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_date': filter_date
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_health_init').hide();
                if (obj.status == 'success') {

                    $('#result_health_init').html(obj.html);
                } else {
                    $('#result_health_init').html(obj.message);
                }
            }, "json");
        }

        function filter_seach_facts_result(search_type) {
            if (search_type == 1) {
                var filter_search_date = $('#fact_date').val();
            } else {
                var filter_search_date = '';
            }
            $('#id_loading_process_flood_fact').show();
            $.post('https://cmdashboard.punjab.gov.pk/cm/flood_fact_load_filter_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_search_date': filter_search_date
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#id_loading_process_flood_fact').hide();
                    $('#result_flood_fact').html(obj.html);
                } else {
                    $('#result_flood_fact').html(obj.message);
                }
            }, "json");

        }



        load_result(1, 0);

        function load_result(filter_type, filter_status) {
            $('#seach_filter_type').val(filter_type);
            $('#results_search').html('');
            //$('#id_search_box').val('');

            if (filter_status == 0) {

                $('#result_sectors').html('<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');
            }

            if (filter_status > 0) {
                $('#id_loading_process').show();
                $('html, body').animate({
                    scrollTop: $("#id_search_box").offset().top
                }, 2000);
            }
            if (filter_status == 0 || filter_status == 2) {

                $('#id_search_box').val('');
            }
            var filter_search_keyword = $('#id_search_box').val();


            $.post('https://cmdashboard.punjab.gov.pk/cm/load_filter_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_type': filter_type,
                'filter_status': filter_status,
                'filter_search_keyword': filter_search_keyword
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#id_loading_process').hide();
                    $('#result_sectors').html(obj.html);
                } else {
                    $('#result_sectors').html(obj.message);
                }
            }, "json");
        }

        //qeemat_load_result(4,1)
        function qeemat_load_result(filter_item_type, flg) {
            //alert(filter_item_type);
            $('#id_loading_process_qeemat').show();
            var filter_district_id = 0;
            var filter_date = '';
            var filter_items = '';
            if (flg == 1) {
                if (filter_item_type > 0) {
                    filter_district_id = $('#q_district').val();
                    filter_date = $('#q_date').val();
                    filter_items = $('#q_items').val();
                }
            }
            $.post('https://cmdashboard.punjab.gov.pk/cm/qeemat_load_filter_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_item_type': filter_item_type,
                'filter_district_id': filter_district_id,
                'filter_date': filter_date,
                'filter_items': filter_items
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_qeemat').hide();
                if (obj.status == 'success') {

                    $('#result_qeemat').html(obj.html);
                } else {
                    $('#result_qeemat').html(obj.message);
                }
            }, "json");
        }



        $(document).on('click', '#filter_step_1', function() {
            var item_type_id = $(this).data('item_type_id');
            qeemat_load_result(item_type_id, 1)
        });

        function reset_search() {
            $('#id_search_box').val('');
            var filter_type = $('#seach_filter_type').val();
            load_result(filter_type, 1);
        }

        $(document).on('keypress', '#id_search_box', function(e) {
            if (e.which == 13) {
                var filter_type = $('#seach_filter_type').val();
                load_result(filter_type, 1);
                e.preventDefault();

            }

        });

        /*$(document).on('change', '#q_district', function() {
        	var item_type_id = $(this).data('item_type_id');
        	qeemat_load_result(item_type_id)
        });*/
        $('#graph_selector').val(0);

        function show_sector_graph(sector_id) {
            if (sector_id > 0) {
                $('#id_graph_sectors').show();
                $('#id_graph_main').hide();

                $.post('https://cmdashboard.punjab.gov.pk/cm/graph_sector_data', {
                    '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                    'sector_id': sector_id
                }, function(data) {
                    var obj = eval(data);

                    if (obj.status == 'success') {
                        $('#id_graph_sectors').html(obj.html);
                    } else {
                        $('#id_graph_sectors').html(obj.message);
                    }
                }, "json");


            } else {
                $('#id_graph_sectors').hide();
                $('#id_graph_main').show();
                $('#graph_selector').val(0);
            }
        }
    </script>



    <!-- new script  -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var collapses = document.querySelectorAll('.collapse_tile[data-bs-toggle="collapse"]');
            var activeCollapse = document.getElementById('collapseCmInitiatives');

            collapses.forEach(function(trigger) {
                trigger.addEventListener('click', function(event) {
                    var targetCollapse = document.querySelector(trigger.getAttribute('href'));
                    if (activeCollapse && activeCollapse !== targetCollapse) {
                        var bsCollapse = new bootstrap.Collapse(activeCollapse, {
                            toggle: false
                        });
                        bsCollapse.hide();
                    }
                    activeCollapse = targetCollapse;
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $('.select2-multi').select2({
                placeholder: 'Select an option',
                allowClear: true,

            });

            $('.pill_tabs_cs a').click(function(event) {
                event.preventDefault();

                // Remove active class from all nav links
                $('.pill_tabs_cs a').removeClass('active');

                // Add active class to the clicked nav link
                $(this).addClass('active');
            });
        });

        function show_scheme_graph(flg) {
            if (flg == 1) {
                $('#id_bars_all_schemes').show();
                $('#id_bars_all_individual').hide();
            } else {
                $('#id_bars_all_schemes').hide();
                $('#id_bars_all_individual').show();
            }
        }

        $(document).ready(function() {

            /*var division = $('#agac_division').val();
            var district = $('#agac_district').val();
            var tehsil = $('#agac_tehsil').val();
            
            $('#id_agac_applications_new').DataTable().destroy();
            $('#id_agac_applications_new').DataTable({
            	 "pageLength": 50,
            	"ajax": {
            		"url": "https://cmdashboard.punjab.gov.pk/cm/load_agac_applications",
            		"dataSrc": "",
            		"type": "POST",
            		"data": {
            		"_token": "3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0",
            		"division":division,
            		"district":district,
            		"tehsil":tehsil,
            		
            		}
            	},
            	"columns": [
            		{ "data": "SrNo" , "className": "text-center-cls"},
            		{ "data": "ApplicantName" , "type": "string"},
            		{ "data": "ApplicantCNIC" , "type": "string" },
            		{ "data": "ContactNo" , "type": "string" },
            		{ "data": "District" , "type": "string" },
            		{ "data": "PMTScore" , "type": "string" },
            		{ "data": "SubmittedDate" , "type": "string" }
            	]
            });*/
        });

        $('#agac_division').val('');

        function get_district(division_id) {
            if (division_id == '') {
                $('#result_agac_district').html(
                    '<select name="agac_district" id="agac_district" class="form-select" onchange="get_tehsil(this.value)"><option value="">Select District</option></select>'
                    );
                $('#result_agac_tehsil').html(
                    '<select name="agac_tehsil" id="agac_tehsil" class="form-select"><option value="">Select Tehsil</option></select>'
                    );
            }

            $.ajax({
                url: 'https://cmdashboard.punjab.gov.pk/cm/load_agac_districts',
                method: 'POST',
                data: {
                    '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                    'division_id': division_id
                },
                success: function(data) {
                    var obj = eval(data);
                    $('#result_agac_district').html(obj.html);
                    var html_default = '';
                    html_default =
                        '<select name="agac_tehsil" id="agac_tehsil" class="form-select"><option value="">Select Tehsil</option></select>';
                    $('#result_agac_tehsil').html(html_default);
                }
            });
        }

        function get_tehsil(district_id) {

            if (district_id == '') {
                $('#result_agac_tehsil').html(
                    '<select name="agac_tehsil" id="agac_tehsil" class="form-select"><option value="">Select Tehsil</option></select>'
                    );
            }

            $.ajax({
                url: 'https://cmdashboard.punjab.gov.pk/cm/load_agac_tehsils',
                method: 'POST',
                data: {
                    '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                    'district_id': district_id
                },
                success: function(data) {
                    var obj = eval(data);
                    $('#result_agac_tehsil').html(obj.html);
                }
            });
        }

        defaul_call_agac();

        function reset_call_agac() {
            $('#agac_division').val('');
            $('#agac_district').val('');
            $('#agac_tehsil').val('');
            show_agac_pie_graph();
            load_agac_listing();
        }

        function defaul_call_agac() {
            show_agac_pie_graph();
            load_agac_listing();
        }

        function show_agac_pie_graph() {
            $('#id_result_agac_pie_chart').html('<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');
            var division = $('#agac_division').val();
            var district = $('#agac_district').val();
            var tehsil = $('#agac_tehsil').val();

            $.post('https://cmdashboard.punjab.gov.pk/cm/agac_load_pai_chart_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'division': division,
                'district': district,
                'tehsil': tehsil
            }, function(data) {
                var obj = eval(data);
                $('#id_result_agac_pie_chart').html('');
                if (obj.status == 'success') {

                    $('#id_result_agac_pie_chart').html(obj.html);
                } else {
                    $('#id_result_agac_pie_chart').html(obj.message);
                }
            }, "json");

        }

        function load_agac_listing() {
            var division = $('#agac_division').val();
            var district = $('#agac_district').val();
            var tehsil = $('#agac_tehsil').val();

            $('#id_agac_applications_new').DataTable().destroy();
            $('#id_agac_applications_new').DataTable({
                "pageLength": 50,
                "ajax": {
                    "url": "https://cmdashboard.punjab.gov.pk/cm/load_agac_applications",
                    "dataSrc": "",
                    "type": "POST",
                    "data": {
                        "_token": "3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0",
                        "division": division,
                        "district": district,
                        "tehsil": tehsil,

                    }
                },
                "columns": [{
                        "data": "SrNo",
                        "className": "text-center-cls"
                    },
                    {
                        "data": "ApplicantName",
                        "type": "string"
                    },
                    {
                        "data": "ApplicantCNIC",
                        "type": "string"
                    },
                    {
                        "data": "ContactNo",
                        "type": "string"
                    },
                    {
                        "data": "District",
                        "type": "string"
                    },
                    {
                        "data": "PMTScore",
                        "type": "string"
                    },
                    {
                        "data": "SubmittedDate",
                        "type": "string"
                    }
                ]
            });

        }


        function show_himmat_card() {
            $('#id_loading_process_himmat').show();
            $('#result_himmat').html('');

            $.post('https://cmdashboard.punjab.gov.pk/cm/himmat_card_load_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0'
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_himmat').hide();
                if (obj.status == 'success') {
                    $('#result_himmat').html(obj.html);
                } else {
                    $('#result_himmat').html(obj.message);
                }
            }, "json");


        }


        function show_internship_program() {
            $('#id_loading_process_internship_program').show();
            $('#result_internship_program').html('');

            $.post('https://cmdashboard.punjab.gov.pk/cm/internship_program_load_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0'
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_internship_program').hide();
                if (obj.status == 'success') {
                    $('#result_internship_program').html(obj.html);
                } else {
                    $('#result_internship_program').html(obj.message);
                }
            }, "json");


        }


        $(document).delegate(".cls_pp_outer", "click", function() {
            $(".stuck_here").removeClass("open_it");
            $(this).parent().toggleClass("open_it");
        });
        $(document).delegate(".close_btn_pp", "click", function() {
            $(".stuck_here").removeClass("open_it");
        });


        function reset_call_pser() {
            $('#pser_division').val('');
            $('#pser_district').val('');
            $('#pser_tehsil').val('');
            pser_load_result(1);
        }

        function pser_load_result(flg) {

            var filter_date = '';

            var pser_division = '';
            var pser_district = '';
            var pser_tehsil = '';

            pser_division = $('#pser_division').val();
            pser_district = $('#pser_district').val();
            pser_tehsil = $('#pser_tehsil').val();

            $('#id_loading_process_pser').show();

            $.post('https://cmdashboard.punjab.gov.pk/cm/pser_load_filter_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_date': filter_date,
                'p': pser_division,
                'd': pser_district,
                't': pser_tehsil
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_pser').hide();
                if (obj.status == 'success') {

                    $('#result_pser').html(obj.html);
                    if (flg == 0) {
                        pser_load_result_chart_1();
                        pser_load_result_chart_2();
                    }
                } else {
                    $('#result_pser').html(obj.message);
                }
            }, "json");
        }

        function pser_load_result_chart_1() {
            var filter_type = 'today';
            $('#result_chart_1').html('<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/pser_load_chart_1', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_type': filter_type
            }, function(data) {
                var obj = eval(data);
                $('#result_chart_1').html('');
                if (obj.status == 'success') {
                    $('#result_chart_1').html(obj.html);

                } else {
                    $('#result_chart_1').html(obj.message);
                }
            }, "json");

        }

        function pser_load_result_chart_2() {
            var filter_type = 'today';
            $('#result_chart_2').html('<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/pser_load_chart_2', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_type': filter_type
            }, function(data) {
                var obj = eval(data);
                $('#result_chart_2').html('');
                if (obj.status == 'success') {
                    $('#result_chart_2').html(obj.html);

                } else {
                    $('#result_chart_2').html(obj.message);
                }
            }, "json");

        }


        function get_district_pser(division_id) {
            if (division_id == '') {
                $('#result_pser_district').html(
                    '<select name="pser_district" id="pser_district" class="form-select" onchange="get_tehsil_pser(this.value)"><option value="">All Districts</option></select>'
                    );
                $('#result_pser_tehsil').html(
                    '<select name="pser_tehsil" id="pser_tehsil" class="form-select"><option value="">All Tehsils</option></select>'
                    );
            }

            $.ajax({
                url: 'https://cmdashboard.punjab.gov.pk/cm/load_pser_districts',
                method: 'POST',
                data: {
                    '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                    'division_id': division_id
                },
                success: function(data) {
                    var obj = eval(data);
                    $('#result_pser_district').html(obj.html);
                    var html_default = '';
                    html_default =
                        '<select name="pser_tehsil" id="pser_tehsil" class="form-select"><option value="">All Tehsils</option></select>';
                    $('#result_pser_tehsil').html(html_default);
                }
            });
        }

        function get_tehsil_pser(district_id) {

            if (district_id == '') {
                $('#result_pser_tehsil').html(
                    '<select name="pser_tehsil" id="pser_tehsil" class="form-select"><option value="">All Tehsils</option></select>'
                    );
            }

            $.ajax({
                url: 'https://cmdashboard.punjab.gov.pk/cm/load_pser_tehsils',
                method: 'POST',
                data: {
                    '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                    'district_id': district_id
                },
                success: function(data) {
                    var obj = eval(data);
                    $('#result_pser_tehsil').html(obj.html);
                }
            });
        }

        function fn_ffp_load_default_data(flg) {

            //alert(filter_item_type);

            var filter_date = '';

            //if(flg>1) {
            filter_date = '';
            $('#id_loading_process_ffp').show();
            //}

            $.post('https://cmdashboard.punjab.gov.pk/cm/ffp_load_default_data', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_date': filter_date
            }, function(data) {
                var obj = eval(data);
                $('#id_loading_process_ffp').hide();
                if (obj.status == 'success') {

                    $('#result_ffp').html(obj.html);
                    load_result_ff(1, 0);
                } else {
                    $('#result_ffp').html(obj.message);
                }
            }, "json");

        }



        function load_result_ff(filter_type, filter_status) {
            $('#seach_filter_type_ff').val(filter_type);
            $('#results_search_ff').html('');
            //$('#id_search_box').val('');

            if (filter_status == 0) {

                $('#result_sectors_ff').html('<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');
            }

            if (filter_status > 0) {
                $('#id_loading_process_ff').show();
                $('html, body').animate({
                    scrollTop: $("#id_search_box_ff").offset().top
                }, 2000);
            }
            if (filter_status == 0 || filter_status == 2) {

                $('#id_search_box_ff').val('');
            }
            var filter_search_keyword = $('#id_search_box_ff').val();


            $.post('https://cmdashboard.punjab.gov.pk/cm/load_filter_data_ff', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'filter_type': filter_type,
                'filter_status': filter_status,
                'filter_search_keyword': filter_search_keyword
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#id_loading_process_ff').hide();
                    $('#result_sectors_ff').html(obj.html);
                } else {
                    $('#result_sectors_ff').html(obj.message);
                }
            }, "json");
        }

        function reset_search_ff() {
            $('#id_search_box_ff').val('');
            var filter_type = $('#seach_filter_type_ff').val();
            load_result_ff(filter_type, 1);
        }

        $(document).on('keypress', '#id_search_box_ff', function(e) {
            if (e.which == 13) {
                var filter_type = $('#seach_filter_type_ff').val();
                load_result_ff(filter_type, 1);
                e.preventDefault();

            }

        });

        $(document).on('click', '.cls_li_search_ff', function(event) {
            event.stopPropagation();
            text = $(this).data('keyword');
            $('#id_search_box_ff').val(text);
            $('#results_search_ff').html('');
            var filter_type = $('#seach_filter_type_ff').val();
            load_result_ff(filter_type, 1);
        });

        function rest_ff() {
            $('#result_ffp').html('');
        }

        show_himmat_card();
    </script>






    <div class="modal fade" id="myModal_remarts" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="margin-bottom:15px;">SMU Remarks</h6>
                        <div class="mb-2 text-muted" id="smu_project_title" style="font-weight:bold;"></div>
                        <div id="smu_project_detail">
                            <!--<span class="accordion_projects_title_badge mb-2">Cost: <span>9,000.00 M</span></span>-->
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_remarks">
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="myModal_reason" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="margin-bottom:15px;">Reason</h6>
                        <div class="mb-2 text-muted" id="reason_project_title" style="font-weight:bold;"></div>
                        <div id="reason_project_detail">
                            <!--<span class="accordion_projects_title_badge mb-2">Cost: <span>9,000.00 M</span></span>-->
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_reason">
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="myModal_remarts_pp" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-xl modal-dialog-scrollable ">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="margin-bottom:15px;">Status Remarks</h6>
                        <div class="mb-2 text-muted" id="smu_project_title_pp" style="font-weight:bold;"></div>
                        <div id="smu_project_detail_pp">
                            <!--<span class="accordion_projects_title_badge mb-2">Cost: <span>9,000.00 M</span></span>-->
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_remarks_pp">
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>




    <div class="modal fade" id="myModal_list_projects" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="margin-bottom:15px;">List of Schemes</h6>
                        <div class="mb-2 text-muted" id="list_scheme_project_title" style="font-weight:bold;">
                        </div>
                        <div id="list_scheme_project_detail">

                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_list_projects">

                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="myModal_list_schemes" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="margin-bottom:15px;">Total Schemes</h6>

                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_list_schemes">

                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="myModal_chart" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">


                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="margin-bottom:15px;">Scheme Progress</h6>
                        <div class="mb-2 text-muted" id="chart_project_title" style="font-weight:bold;"></div>
                        <div id="chart_project_detail">

                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_chart">

                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="changePasswordModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-centered">
            <div class="modal-content" style="background-color: #FFFFFF;">
                <div class="modal-header bg-success text-white">
                    <h1 class="modal-title fs-5" id="changePasswordModalLabel">Change Password</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: #FFFFFF;">
                    <div id="error_form_forgot" class="alert alert-danger" style="display:none;"></div>
                    <div id="success_form_forgot" class="alert alert-success" style="display:none;"></div>
                    <form method="POST" action="" class="register-form" id="forgot_form">
                        <input type="hidden" name="_token" value="3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0">
                        <div class="label-float mb-2">
                            <input type="password" class="form-control" placeholder=" " id="old_password"
                                name="old_password">
                            <label class="form_label">Old Password <span class="mandatory"
                                    style="color:#C00;">*</span></label>
                        </div>
                        <div class="label-float mb-2">
                            <input type="password" class="form-control" placeholder=" " id="new_password"
                                name="new_password">
                            <label class="form_label">New Password <span class="mandatory"
                                    style="color:#C00;">*</span></label>
                        </div>
                        <div class="label-float mb-2">
                            <input type="password" class="form-control" placeholder=" " id="confirm_password"
                                name="confirm_password">
                            <label class="form_label">Confirm Password <span class="mandatory"
                                    style="color:#C00;">*</span></label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="id_btn_forgot">Save changes</button>
                    <button type="button" class="btn btn-success btn-sm" style="display:none;"
                        id="id_btn_forgot_loading">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="myModal_list_schemes_by_status" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header align-items-start">
                    <div>
                        <h6 class="modal-title" style="" id="id_popup_heading"></h6>

                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body" id="result_list_schemes_by_status">

                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>




    <div class="modal fade" id="myModal_full_detail" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-fullscreen">
            <div class="modal-content p-3" style="background-color: #F8F8F8;">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-center d-block w-100" id="exampleModalLabel">Overall Gantt Chart
                    </h5>
                    <button type="button" class="btn btn-danger btn-close"
                        style="background-color:#32CCFF;opacity: 1;color: white !important;filter: invert(1);"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body rounded px-4" style="background-color: #D9D9D9;" id="result_full_detail">
                </div>

            </div>
        </div>
    </div>


    <script>
        function show_child_list_by_status_up(forum_type, status_type, status_flg) {



            $('#result_list_schemes_by_status').html(
                '<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/child_list_by_status_up', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'forum_type': forum_type,
                'status_type': status_type,
                'status_flg': status_flg
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#result_list_schemes_by_status').html('');
                    $('#id_popup_heading').html(obj.popup_heading);
                    $('#id_show_summry_sector').show();
                    $('#id_list_project_sectors').hide();
                    $('#result_list_schemes_by_status').html(obj.html);
                    $('#myModal_list_schemes_by_status').modal('show');
                } else {
                    $('#result_list_schemes_by_status').html(obj.message);
                }
            }, "json");



        }


        function show_child_list_by_status(forum_type, status_type, status_flg) {



            $('#result_list_schemes_by_status').html(
                '<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/child_list_by_status', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'forum_type': forum_type,
                'status_type': status_type,
                'status_flg': status_flg
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#result_list_schemes_by_status').html('');
                    $('#id_popup_heading').html(obj.popup_heading);
                    $('#id_show_summry_sector').show();
                    $('#id_list_project_sectors').hide();
                    $('#result_list_schemes_by_status').html(obj.html);
                    $('#myModal_list_schemes_by_status').modal('show');
                } else {
                    $('#result_list_schemes_by_status').html(obj.message);
                }
            }, "json");



        }


        function show_pp_remarts(project_id, pid) {

            var html = $('#pp_project_remarks_' + pid).html();
            $('#result_remarks_pp').html('');
            $('#result_remarks_pp').html(html);
            $('#smu_project_title_pp').html($('#pp_project_title_' + project_id).html());
            $('#smu_project_detail_pp').html($('#project_progress_' + pid).html());

            $('#myModal_remarts_pp').modal('show');
        }


        function show_remarts(pid) {
            var html = $('#project_remarks_' + pid).html();
            $('#result_remarks').html('');
            $('#result_remarks').html(html);
            $('#smu_project_title').html($('#project_title_' + pid).html());
            $('#smu_project_detail').html($('#project_detail_' + pid).html());

            $('#myModal_remarts').modal('show');
        }




        function show_project_list(project_id) {
            $('#result_list_projects').html(
                '<div class="prelaoder_wrapper" id="id_loading_process_qeemat"><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/load_projects_list', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'project_id': project_id
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#result_list_projects').html('');
                    $('#result_list_projects').html(obj.html);
                    $('#list_scheme_project_title').html(obj.project_title);
                    $('#list_scheme_project_detail').html(obj.project_detail);

                    $('#myModal_list_projects').modal('show');
                } else {
                    $('#result_list_projects').html(obj.message);
                }
            }, "json");
        }


        function load_total_schemes() {
            $('#result_list_schemes').html('<div class="prelaoder_wrapper" id=""><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/load_schems_list', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0'
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#result_list_schemes').html('');
                    $('#result_list_schemes').html(obj.html);
                    $('#myModal_list_schemes').modal('show');
                } else {
                    $('#result_list_projects').html(obj.message);
                }
            }, "json");
        }


        function show_project_chart(project_id) {
            $('#result_chart').html(
                '<div class="prelaoder_wrapper" id="id_loading_process_qeemat"><div class="loader"></div></div>');

            $.post('https://cmdashboard.punjab.gov.pk/cm/load_projects_chart', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'project_id': project_id
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#result_chart').html('');
                    $('#result_chart').html(obj.html);

                    $('#chart_project_title').html(obj.project_title);
                    $('#chart_project_detail').html(obj.project_detail);

                    $('#myModal_chart').modal('show');
                } else {
                    $('#result_chart').html(obj.message);
                }
            }, "json");
        }


        function show_change_password() {
            var flg = 0;
            $('.alert').hide();
            $('#id_btn_forgot').show();
            $('#id_btn_forgot_loading').hide();
            $('#old_password').val('').removeClass('field_error');
            $('#new_password').val('').removeClass('field_error');
            $('#confirm_password').val('').removeClass('field_error');
            $('#changePasswordModal').modal('show');
        }

        $('#id_btn_forgot').click(function() {
            var flg = 0;
            $('.alert').hide();

            if ($.trim($("#old_password").val()) == "") {
                $("#old_password").addClass('field_error');
                if (flg == 0) {
                    $("#old_password").focus();
                    $('#error_form_forgot').html('Please enter old password').show();
                }
                flg = flg + 1;
            } else {
                $("#old_password").removeClass('field_error');
            }



            if ($.trim($("#new_password").val()) == "") {
                $("#new_password").addClass('field_error');
                if (flg == 0) {
                    $("#new_password").focus();
                    $('#error_form_forgot').html('Please enter new password').show();
                }
                flg = flg + 1;
            } else {
                $("#new_password").removeClass('field_error');
            }

            if ($.trim($("#new_password").val()) != "" && $("#new_password").val().length < 6) {

                $("#new_password").addClass('field_error');
                if (flg == 0) {
                    $("#new_password").focus();
                    $('#error_form_forgot').html('new passwords must be at least 6 characters').show();
                }
                flg = flg + 1;

            } else {
                $("#new_password").removeClass('field_error');
            }


            if ($.trim($("#confirm_password").val()) == "") {
                $("#confirm_password").addClass('field_error');
                if (flg == 0) {
                    $("#confirm_password").focus();
                    $('#error_form_forgot').html('Please enter confirm password').show();
                }
                flg = flg + 1;
            } else {
                $("#confirm_password").removeClass('field_error');
            }


            if ($.trim($("#confirm_password").val()) != "") {

                if ($.trim($("#new_password").val()) != $.trim($("#confirm_password").val())) {
                    $("#confirm_password").addClass('field_error');
                    if (flg == 0) {
                        $("#confirm_password").focus();
                        $('#error_form_forgot').html('Confirm password did not match').show();
                    }
                    flg = flg + 1;
                } else {
                    $("#confirm_password").removeClass('field_error');
                }

            }

            if (flg == 0) {
                $('.alert').hide();

                $('#id_btn_forgot').hide();
                $('#id_btn_forgot_loading').show();

                $.post("https://cmdashboard.punjab.gov.pk/cm/password_change", $('#forgot_form').serialize(),
                    function(data) {
                        var obj = eval(data);
                        if (obj.status) {
                            $('#id_btn_forgot_loading').hide();
                            //$('#id_btn_forgot').show();
                            $('#success_form_forgot').html(obj.message).show();

                            setTimeout(function() {
                                $('#changePasswordModal').modal('hide')
                            }, 3000);

                        } else {
                            $('#id_btn_forgot_loading').hide();
                            $('#id_btn_forgot').show();
                            $('#error_form_forgot').html(obj.message).show();
                        }
                    }, "json");
            }


        });

        function show_all_projects(flg) {
            if (flg == 1) {
                $('#id_show_summry_sector').hide();
                $('#id_list_project_sectors').show();
            } else {
                $('#id_show_summry_sector').show();
                $('#id_list_project_sectors').hide();
            }
        }

        function show_all_projects_up(flg) {
            if (flg == 1) {
                $('#id_show_summry_sector_up').hide();
                $('#id_list_project_sectors_up').show();
            } else {
                $('#id_show_summry_sector_up').show();
                $('#id_list_project_sectors_up').hide();
            }
        }

        function show_reason(pid) {
            var html = $('#project_ongoing_status_' + pid).html();
            $('#result_reason').html('');
            $('#result_reason').html(html);
            $('#reason_project_title').html($('#project_title_' + pid).html());
            $('#reason_project_detail').html($('#project_detail_' + pid).html());
            $('#myModal_reason').modal('show');
        }

        function show_sector_project_list(sector_id, forum_type, status_type, status_flg) {
            $('#id_show_summry_sector').hide();
            $('#id_list_project_sectors').html(
                '<div class="prelaoder_wrapper" id="id_loading_process_qeemat"><div class="loader"></div></div>').show();

            $.post('https://cmdashboard.punjab.gov.pk/cm/sector_child_list_by_status', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'sector_id': sector_id,
                'forum_type': forum_type,
                'status_type': status_type,
                'status_flg': status_flg
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#id_list_project_sectors').html('');
                    $('#id_list_project_sectors').html(obj.html);


                } else {
                    $('#id_list_project_sectors').html(obj.message);
                }
            }, "json");
        }


        function show_sector_project_list_up(sector_id, forum_type, status_type, status_flg) {
            $('#id_show_summry_sector_up').hide();
            $('#id_list_project_sectors_up').html(
                '<div class="prelaoder_wrapper" id="id_loading_process_qeemat"><div class="loader"></div></div>').show();

            $.post('https://cmdashboard.punjab.gov.pk/cm/sector_child_list_by_status_up', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0',
                'sector_id': sector_id,
                'forum_type': forum_type,
                'status_type': status_type,
                'status_flg': status_flg
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#id_list_project_sectors_up').html('');
                    $('#id_list_project_sectors_up').html(obj.html);


                } else {
                    $('#id_list_project_sectors_up').html(obj.message);
                }
            }, "json");
        }

        function show_full_progress() {

            $('#result_full_detail').html(
                '<div class="prelaoder_wrapper" id="id_loading_process_qeemat"><div class="loader"></div></div>').show();

            $('#myModal_full_detail').modal('show');

            $.post('https://cmdashboard.punjab.gov.pk/cm/scheme_show_full_progress', {
                '_token': '3dmmbQ0D5Q0RSC0Ndf0YvvUUQv5TDraPiONDP1m0'
            }, function(data) {
                var obj = eval(data);
                if (obj.status == 'success') {
                    $('#result_full_detail').html('');
                    $('#result_full_detail').html(obj.html);


                } else {
                    $('#result_full_detail').html(obj.message);
                }
            }, "json");

        }
    </script>


    <svg id="SvgjsSvg1001" width="2" height="0" xmlns="http://www.w3.org/2000/svg" version="1.1"
        xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"
        style="overflow: hidden; top: -100%; left: -100%; position: absolute; opacity: 0;">
        <defs id="SvgjsDefs1002"></defs>
        <polyline id="SvgjsPolyline1003" points="0,0"></polyline>
        <path id="SvgjsPath1004" d="M0 0 "></path>
    </svg>
    <script src="chrome-extension://igkkmokkmlbkkgdnkkancbonkbbmkioc/sm.bundle.js" data-pname="recorder-screenshot-v3"
        data-asset-path="https://apv3.s3.ap-northeast-2.amazonaws.com"></script>
    <div style="display: none" class="ubey-RecordingScreen-count-down ubey-RecordingScreen-count-down-container">
        <style>
            .ubey-RecordingScreen-count-down-container {
                position: fixed;
                height: 100vh;
                width: 100vw;
                top: 0;
                left: 0;
                z-index: 9999999999999;
                background-color: rgba(0, 0, 0, 0.2);
            }

            .ubey-RecordingScreen-count-down-content {
                position: absolute;
                display: flex;
                top: 50%;
                left: 50%;
                justify-content: center;
                align-items: center;
                color: white;
                height: 15em;
                width: 15em;
                transform: translate(-50%, -100%);
                background-color: rgba(0, 0, 0, 0.6);
                border-radius: 50%;
            }

            #ubey-RecordingScreen-count-count {
                font-size: 14em;
                transform: translateY(-2%);
            }
        </style>
        <div class="ubey-RecordingScreen-count-down-content">
            <span id="ubey-RecordingScreen-count-count"></span>
        </div>
    </div>
</body>

</html>
