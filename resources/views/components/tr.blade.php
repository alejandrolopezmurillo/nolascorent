@props(['es', 'en'])
{{--
    Text that follows the ES/EN switch on any page: internal pages keep the language in `currentLang`,
    the landing, login and tenant portal in `lang`. Renders the Spanish text until Alpine starts.
--}}
<span x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? {{ \Illuminate\Support\Js::from($en) }} : {{ \Illuminate\Support\Js::from($es) }}">{{ $es }}</span>
