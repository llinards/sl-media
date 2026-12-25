{{-- A translation of lv.blade.php. --}}
<x-layouts.main title="Privacy policy" description="What data S&L Media collects on this website, why, and what your rights are.">
    <x-site.article title="Privacy policy">
        <p>This page explains what data we collect on this website, why we need it and what your rights are.</p>

        <h2>Who is responsible for your data</h2>
        <p>
            {{ config('site.name') }}, reg. no. {{ config('site.registration_number') }}, {{ config('site.address') }}.
            Write to <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a> or call {{ config('site.phone') }}.
        </p>

        <h2>What we collect</h2>
        <p>The request form sends us what you type into it: a website address, an email address and a message. Only the email address is required.</p>
        <p>We also save whether you used the website in Latvian or English, so we know which language to answer in.</p>
        <p>To keep the website secure, the server also stores your IP address and browser type during your visit.</p>
        <p>To monitor how the website runs, we use a service called Laravel Nightwatch, which receives technical data about visits, including the IP address.</p>

        <h2>Why we need it</h2>
        <p>We use the data in your request only to answer you. We do this with your consent, which you give by sending the form.</p>

        <h2>Where it is stored</h2>
        <p>Your request is saved in this website’s database and sent to us by email. Laravel Cloud hosts the website and the database, Cloudflare delivers the pages and images, Mailtrap sends the emails, and Google hosts our mailbox.</p>
        <p>Laravel, Cloudflare, Mailtrap and Google are US companies, so some of the data may be processed outside the European Union.</p>
        <p>We keep your request for as long as we need to answer you and agree on the work, or until you ask us to delete it.</p>

        <h2>Cookies</h2>
        <p>
            We use only necessary cookies. “{{ config('session.cookie') }}” and “XSRF-TOKEN” keep the form secure and expire
            {{ config('session.lifetime') }} minutes after your last action on the website. Cloudflare uses “__cf_bm” to tell people from bots,
            and it expires after 30 minutes. There are no advertising or analytics cookies.
        </p>

        <h2>Your rights</h2>
        <p>
            You can ask us at any time to show, correct or delete your data, and you can withdraw your consent. Write to
            <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.
        </p>
        <p>
            If you believe we handle your data wrongly, you can file a complaint with the
            <a href="https://www.dvi.gov.lv/en" rel="noopener">Data State Inspectorate of Latvia</a>.
        </p>
    </x-site.article>
</x-layouts.main>
