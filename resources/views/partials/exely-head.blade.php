{{-- Exely Booking Engine: head script from Exely, loaded on every public page.
     It fills #be-search-form (search form) and #be-booking-form (/booking page) wherever they appear. --}}
@php($exely = config('hotel.exely'))
@if (! empty($exely['site_verification']))
<meta name="google-site-verification" content="{{ $exely['site_verification'] }}" />
@endif
@if (! empty($exely['context']))
<!-- start Exely head script -->
<script type="text/javascript">
    !function(e,n){
        var t="bookingengine",o="integration",i=e[t]=e[t]||{},a=i[o]=i[o]||{},r="__cq",c="__loader",d="getElementsByTagName";
        if(n=n||[],a[r]=a[r]?a[r].concat(n):n,!a[c]){a[c]=!0;var l=e.document,g=l[d]("head")[0]||l[d]("body")[0];
        !function n(i){if(0!==i.length){var a=l.createElement("script");a.type="text/javascript",a.async=!0,a.src="https://"+i[0]+"/integration/loader.js",
        a.onerror=a.onload=function(n,i){return function(){e[t]&&e[t][o]&&e[t][o].loaded||(g.removeChild(n),i())}}(a,(function(){n(i.slice(1,i.length))})),g.appendChild(a)}}(
        ["ge-ibe.hopenapi.com", "ibe.hopenapi.com", "ibe.behopenapi.com"])}
    }(window, [
            ["setContext", @json($exely['context']), @json($exely['language'] ?? 'en')],
            ["embed", "booking-form", {
                    container: "be-booking-form"
            }],
            ["embed", "search-form", {
                    container: "be-search-form"
            }]
        ]);
</script>
<!-- end Exely head script -->
@endif
