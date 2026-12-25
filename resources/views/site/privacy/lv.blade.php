<x-layouts.main title="Privātuma politika" description="Kādus datus S&L Media vāc šajā mājaslapā, kāpēc, un kādas ir jūsu tiesības.">
    <x-site.article title="Privātuma politika">
        <p>Šeit aprakstīts, kādus datus vācam šajā mājaslapā, kāpēc tas vajadzīgs un kādas ir jūsu tiesības.</p>

        <h2>Kas atbild par jūsu datiem</h2>
        <p>
            {{ config('site.name') }}, reģ. nr. {{ config('site.registration_number') }}, {{ config('site.address') }}.
            Rakstiet uz <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a> vai zvaniet {{ config('site.phone') }}.
        </p>

        <h2>Kādus datus vācam</h2>
        <p>Pieteikuma formā saņemam to, ko tajā ierakstāt: mājaslapas adresi, e-pastu un ziņu. Obligāts ir tikai e-pasts.</p>
        <p>Saglabājam arī to, vai lapu skatījāties latviešu vai angļu valodā, lai zinātu, kurā valodā jums atbildēt.</p>
        <p>Lai lapa darbotos droši, serveris apmeklējuma laikā saglabā arī IP adresi un pārlūka veidu.</p>
        <p>Lapas darbības uzraudzībai izmantojam pakalpojumu „Laravel Nightwatch”, kas saņem tehniskus datus par apmeklējumu, arī IP adresi.</p>

        <h2>Kāpēc tie vajadzīgi</h2>
        <p>Pieteikuma datus izmantojam tikai, lai jums atbildētu. To darām ar jūsu piekrišanu, ko dodat, nosūtot formu.</p>

        <h2>Kur dati glabājas</h2>
        <p>Pieteikums tiek saglabāts šīs mājaslapas datubāzē un nosūtīts mums e-pastā. Mājaslapu un datubāzi uztur „Laravel Cloud”, lapas un attēlus piegādā „Cloudflare”, e-pastus izsūta „Mailtrap”, un mūsu pastkasti uztur „Google”.</p>
        <p>„Laravel”, „Cloudflare”, „Mailtrap” un „Google” ir ASV uzņēmumi, tāpēc daļa datu var tikt apstrādāta ārpus Eiropas Savienības.</p>
        <p>Pieteikumu glabājam tik ilgi, cik vajadzīgs, lai jums atbildētu un vienotos par darbu, vai līdz lūdzat to dzēst.</p>

        <h2>Sīkdatnes</h2>
        <p>
            Izmantojam tikai nepieciešamās sīkdatnes. „{{ config('session.cookie') }}” un „XSRF-TOKEN” vajadzīgas, lai forma darbotos
            droši, un beidzas {{ config('session.lifetime') }} minūtes pēc pēdējās darbības lapā. „__cf_bm” izmanto „Cloudflare”, lai atšķirtu
            cilvēkus no robotiem, un tā beidzas pēc 30 minūtēm. Reklāmas un analītikas sīkdatņu šeit nav.
        </p>

        <h2>Jūsu tiesības</h2>
        <p>
            Varat jebkurā laikā lūgt parādīt, izlabot vai dzēst savus datus, kā arī atsaukt piekrišanu. Rakstiet uz
            <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.
        </p>
        <p>
            Ja uzskatāt, ka ar jūsu datiem rīkojamies nepareizi, varat iesniegt sūdzību
            <a href="https://www.dvi.gov.lv" rel="noopener">Datu valsts inspekcijā</a>.
        </p>
    </x-site.article>
</x-layouts.main>
