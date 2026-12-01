<head>
    <style>
@media only screen and (max-width: 576px) {
    .formobile{
        width: 340px;
        border-radius: 10px;
        margin-top: 1px
    }
}
    </style>
</head>
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg">
    <div>
        {{ $logo }}
    </div>

    <div style="margin-bottom: 20px" class="formobile w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        {{ $slot }}
    </div>
</div>
