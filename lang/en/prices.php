<?php

return [
    'title' => 'How much does a business website cost?',
    'description' => 'Our websites start from :website, online shops from :shopify and websites with a booking system from :booking. See what the price depends on.',
    'heading' => 'How much does a website cost?',
    'lead' => 'A business website from us costs from :website. You will know the exact price before we start.',
    'cta' => 'Find out the price of yours',
    'offers' => [
        'heading' => 'Starting prices',
        'from' => 'from :price',
        'items' => [
            'website' => ['title' => 'Business website', 'text' => 'Built individually, so clients understand right away what you offer and how to reach you.'],
            'shopify' => ['title' => 'Online shop', 'text' => 'A Shopify store with a design made for your brand.'],
            'booking' => ['title' => 'Website with a booking system', 'text' => 'Clients choose a time and pay online themselves, and you manage everything in one place.'],
        ],
    ],
    'factors' => [
        'heading' => 'What the price depends on',
        'items' => [
            ['title' => 'Design', 'text' => 'The more different pages there are to build, the more work it takes.'],
            ['title' => 'Features', 'text' => 'A shop, bookings and payments take more work than a page with information.'],
            ['title' => 'Languages', 'text' => 'Every language needs its own texts, and those have to be added and checked too.'],
            ['title' => 'Texts and images', 'text' => 'If they are already prepared, there is less work.'],
            ['title' => 'Other systems', 'text' => 'For example, if the website has to connect to your stock, delivery or accounting.'],
            ['title' => 'Your current website', 'text' => 'Sometimes improving it is enough, and you don’t need a new one at all.'],
        ],
    ],
    'running' => [
        'heading' => 'What you pay after launch',
        'items' => [
            ['title' => 'Domain', 'text' => 'An address ending in .lv costs €12 plus VAT a year.'],
            ['title' => 'Hosting', 'text' => 'This is where the website is kept. You can buy it yourself or choose a maintenance plan that already includes it.'],
            ['title' => 'Shopify subscription', 'text' => 'Only needed for an online shop. The basic plan costs around €30 a month, and hosting is already included.'],
            ['title' => 'Payment fees', 'text' => 'If clients pay online, the payment service keeps a small part. For example, Stripe takes 1.5% and €0.25 for a European card.'],
        ],
    ],
    'maintenance' => [
        'heading' => 'Website maintenance',
        'text' => 'It’s optional, but it gives you peace of mind. You focus on your business, and we take care of the website. The plans don’t cover Shopify stores. For those, help costs €40 an hour.',
        'extra' => 'Work outside the plan',
        'plans' => [
            [
                'title' => 'Basic plan',
                'price' => '€30 a month',
                'note' => 'Paid for the whole year at once, €360.',
                'items' => [
                    'Hosting',
                    'Emails sent from the website',
                    'A backup once a week',
                ],
                'hourly' => '€40 an hour',
            ],
            [
                'title' => 'Security plan',
                'price' => '€150 a month',
                'note' => '15% off if you pay for the whole year at once.',
                'items' => [
                    'Everything in the Basic plan',
                    'A backup every day',
                    'We monitor the website and fix problems',
                    'Content changes within 48 hours, at the hourly rate',
                ],
                'hourly' => '€30 an hour',
            ],
            [
                'title' => 'All inclusive',
                'price' => '€300–500 a month',
                'note' => 'Depends on the size of the website. 15% off if you pay for the whole year at once.',
                'items' => [
                    'Everything in the Security plan',
                    'Content changes within 24 hours, at no extra cost',
                    '8 development hours a month for new sections and features',
                    'Help with other technical questions',
                    'Your work comes first',
                ],
                'hourly' => '€20 an hour',
            ],
        ],
    ],
    'questions' => [
        'heading' => 'Common questions',
        'items' => [
            ['title' => 'Why do others offer websites for less?', 'text' => 'Often it is a ready-made template filled with your texts and images. If you only need a simple page with contact details, that can be enough. We build every website individually.'],
            ['title' => 'When will we know the exact price?', 'text' => 'After we talk about what you need, and always before we start.'],
            ['title' => 'We already have a website. Can it be improved?', 'text' => 'Send us the address, and we will tell you for free what we would change and whether a new one is worth it.'],
        ],
    ],
];
