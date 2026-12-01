<footer style="margin: auto; text-align: center; float: none;">
    <div class="green-line container"></div>
    <div class="row bg-gray content-footer">
        <div class="footer-logo"><img src="{{asset('frontside/dist/img/logo.png')}}"></div>
        <div class="footer-sub-heading"><span>Erftstr. 15 Braunschweig 38120 Germany</span></div>
        <div class="footer-links">
            <ul>
                <li>
                    <a href="{{ route('frontside.page.details', 'terms-of-use') }}">Terms of Use</a>
                </li>
                <li>
                    <a href="{{ route('frontside.page.details', 'privacy-policy') }}">Privacy Policy</a>
                </li>
                <li>
                    <a href="{{ route('frontside.page.details', 'imprint') }}">Imprint</a>
                </li>
            </ul>
        </div>
        <div class="contact-info">
            <ul>
                <li>
                    Email: <a href="mailto:info@timmunity.com">info@timmunity.com</a>
                </li>
                <li>
                    Call: <a href="tel:4915792301998">+49 1579 2301998</a>
                </li>
            </ul>
        </div>
        <div class="social-icons footer-icons">
            @isset($site_settings[0])
                @if ($site_settings[0]->facebook != null && $site_settings[0]->facebook != '')
                    <a class="facebook icon-cirle" href="{{ $site_settings[0]->facebook  }}"><img src="{{asset('frontside/dist/img/facebook-icon.png')}}"></a>
                @endif
                @if ($site_settings[0]->twitter != null && $site_settings[0]->twitter != '')
                    <a class="twiter icon-cirle" href="{{ $site_settings[0]->twitter }}"><img src="{{asset('frontside/dist/img/twitter.png')}}"></a>
                @endif
                @if ($site_settings[0]->linkedin != null && $site_settings[0]->linkedin != '')
                    <a class="linkdin icon-cirle" href="{{ $site_settings[0]->linkedin }}"><img src="{{asset('frontside/dist/img/linkdin.png')}}"></a>
                @endif
                @if ($site_settings[0]->pinterest != null && $site_settings[0]->pinterest != '')
                    <a class="pinterest icon-cirle" href="{{ $site_settings[0]->pinterest }}"><img src="{{asset('frontside/dist/img/pinterest.png')}}"></a>
                @endif
            @endisset
        </div>
    </div>
    </div>

    <div class="copy-right row">
        <div class="col-md-6 text-left">
            <p class="footer-logo-text">Copyright © PITB. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-right pr-0">
            <span class="footer-logo-text pr-0">Powered by PITB </span>
            <a href="" target="_blank">
                <img src="{{asset('frontside/dist/img/ar-logo.svg')}}" class="img-fluid" alt="" />
            </a>
        </div>
    </div>
    
</footer>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
