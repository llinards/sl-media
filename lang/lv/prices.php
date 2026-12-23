<?php

return [
    'title' => 'Cik maksā mājaslapas izveide uzņēmumam?',
    'description' => 'Mājaslapas izveides cena sākas no :website, interneta veikala no :shopify, lapas ar rezervāciju sistēmu no :booking. Uzziniet, no kā tā atkarīga.',
    'heading' => 'Cik maksā mājaslapas izveide?',
    'lead' => 'Pie mums mājaslapa uzņēmumam maksā no :website. Precīzu cenu uzzināsiet pirms darba sākuma.',
    'cta' => 'Uzziniet savas lapas cenu',
    'offers' => [
        'heading' => 'Sākuma cenas',
        'from' => 'no :price',
        'items' => [
            'website' => ['title' => 'Mājaslapa uzņēmumam', 'text' => 'Individuāli izstrādāta lapa, kurā klienti uzreiz saprot, ko piedāvājat un kā ar jums sazināties.'],
            'shopify' => ['title' => 'Interneta veikals', 'text' => 'Shopify veikals ar dizainu, kas veidots tieši jūsu zīmolam.'],
            'booking' => ['title' => 'Mājaslapa ar rezervāciju sistēmu', 'text' => 'Klienti paši izvēlas laiku un samaksā tiešsaistē, un jūs visu pārvaldāt vienuviet.'],
        ],
    ],
    'factors' => [
        'heading' => 'No kā atkarīga cena',
        'items' => [
            ['title' => 'Dizains', 'text' => 'Jo vairāk atšķirīgu lapu jāizstrādā, jo vairāk darba.'],
            ['title' => 'Funkcijas', 'text' => 'Veikals, rezervācijas un apmaksa prasa vairāk darba nekā lapa ar informāciju.'],
            ['title' => 'Valodas', 'text' => 'Katrai valodai vajadzīgi savi teksti, un arī tie jāieliek un jāpārbauda.'],
            ['title' => 'Teksti un attēli', 'text' => 'Ja tie jau ir sagatavoti, darba ir mazāk.'],
            ['title' => 'Citas sistēmas', 'text' => 'Piemēram, ja lapa jāsavieno ar noliktavu, piegādi vai grāmatvedību.'],
            ['title' => 'Esošā mājaslapa', 'text' => 'Dažreiz pietiek to uzlabot, un jauna nemaz nav vajadzīga.'],
        ],
    ],
    'running' => [
        'heading' => 'Kas jāmaksā pēc palaišanas',
        'items' => [
            ['title' => 'Domēns', 'text' => 'Adrese ar .lv galotni maksā 12 € un PVN gadā.'],
            ['title' => 'Hostings', 'text' => 'Tā ir vieta, kur lapa glabājas. Varat to pirkt paši vai izvēlēties uzturēšanas paku, kurā hostings jau iekļauts.'],
            ['title' => 'Shopify abonements', 'text' => 'Vajadzīgs tikai interneta veikalam. Pamata plāns maksā ap 30 € mēnesī, un hostings tajā jau ir iekļauts.'],
            ['title' => 'Maksājumu komisija', 'text' => 'Ja klienti maksā tiešsaistē, daļu ietur maksājumu pakalpojums. Piemēram, Stripe par Eiropas karti ietur 1,5 % un 0,25 €.'],
        ],
    ],
    'maintenance' => [
        'heading' => 'Mājaslapas uzturēšana',
        'text' => 'Tā nav obligāta, bet ar to ir mierīgāk. Jūs nodarbojaties ar savu uzņēmumu, un par mājaslapu rūpējamies mēs. Pakas neattiecas uz Shopify veikaliem. Tiem palīdzība maksā 40 € stundā.',
        'extra' => 'Darbi ārpus plāna',
        'plans' => [
            [
                'title' => 'Pamatpaka',
                'price' => '30 € mēnesī',
                'note' => 'Maksājums uzreiz par gadu, 360 €.',
                'items' => [
                    'Hostings',
                    'E-pastu sūtīšana no mājaslapas',
                    'Rezerves kopija reizi nedēļā',
                ],
                'hourly' => '40 € stundā',
            ],
            [
                'title' => 'Drošības paka',
                'price' => '150 € mēnesī',
                'note' => 'Maksājot uzreiz par gadu, 15 % atlaide.',
                'items' => [
                    'Viss, kas Pamatpakā',
                    'Rezerves kopija katru dienu',
                    'Uzraugām lapu un novēršam problēmas',
                    'Satura izmaiņas 48 stundu laikā, par stundas likmi',
                ],
                'hourly' => '30 € stundā',
            ],
            [
                'title' => 'Viss iekļauts',
                'price' => '300–500 € mēnesī',
                'note' => 'Atkarībā no lapas apjoma. Maksājot uzreiz par gadu, 15 % atlaide.',
                'items' => [
                    'Viss, kas Drošības pakā',
                    'Satura izmaiņas 24 stundu laikā, bez papildu maksas',
                    '8 izstrādes stundas mēnesī jaunām sadaļām un funkcijām',
                    'Palīdzība citos tehniskos jautājumos',
                    'Jūsu darbus veicam pirmos',
                ],
                'hourly' => '20 € stundā',
            ],
        ],
    ],
    'questions' => [
        'heading' => 'Biežākie jautājumi',
        'items' => [
            ['title' => 'Kāpēc citur mājaslapu piedāvā lētāk?', 'text' => 'Bieži tā ir gatava sagatave, kurā ievieto jūsu tekstus un attēlus. Ja vajadzīga tikai vienkārša lapa ar kontaktiem, ar to var pietikt. Mēs katru lapu izstrādājam individuāli.'],
            ['title' => 'Kad uzzināsim precīzu cenu?', 'text' => 'Pēc sarunas par to, kas jums vajadzīgs, un vienmēr pirms darba sākuma.'],
            ['title' => 'Mums jau ir mājaslapa. Vai to var uzlabot?', 'text' => 'Atsūtiet adresi, un mēs bez maksas pateiksim, ko tajā mainītu un vai ir vērts veidot jaunu.'],
        ],
    ],
];
