{{-- Google AdSense is off by default: it slows the pages and can show other companies' ads.
     Set ADSENSE_ENABLED=true in .env to switch it back on. --}}
@if(config('services.adsense.enabled'))
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7086981938060106"
     crossorigin="anonymous"></script>
@endif
