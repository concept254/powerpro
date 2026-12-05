<?php

return [
    'slides' => [
        ['heading' => 'Light up the night shift', 'subheading' => 'Diesel mobile lighting towers', 'intro' => 'Trailer mounted towers for construction, mining, road works and events.', 'image' => 'images/hero/slide-1.svg', 'button1_label' => 'View lighting towers', 'button1_url' => '/shop?category=lighting-towers', 'button2_label' => 'Request a quote', 'button2_url' => '/contact'],
        ['heading' => 'Keep working when the power drops', 'subheading' => 'Silent diesel and inverter generators', 'intro' => 'From a 2kVA inverter for the office to three phase standby sets for your building.', 'image' => 'images/hero/slide-2.svg', 'button1_label' => 'Shop generators', 'button1_url' => '/shop?category=generators', 'button2_label' => 'Talk to us', 'button2_url' => '/contact'],
        ['heading' => 'Plant that earns its keep', 'subheading' => 'Compaction, concrete, pumps and more', 'intro' => 'Add what you need to your cart and get one written quote for the lot.', 'image' => 'images/hero/slide-3.svg', 'button1_label' => 'Browse all machines', 'button1_url' => '/shop', 'button2_label' => 'About PowerPro', 'button2_url' => '/about'],
    ],
    // slug => [title, subtitle, intro, body, system, footer]
    'pages' => [
        'about' => ['About PowerPro Machines', 'Equipment supply with practical advice', 'We help you choose, buy and look after power and plant equipment.', "## Who we are\n\nPowerPro Machines sells generators, mobile lighting towers, compaction and concrete equipment, water pumps, welders, compressors and replacement engines. Our customers include contractors, farmers, mines, event companies, municipalities, businesses and home owners.\n\n## What we do\n\n- **Supply** new, demo and used equipment, clearly labelled as such.\n- **Advise** on sizing, fuel use and suitability before you spend money.\n- **Quote** in writing, including availability and delivery.\n- **Support** you with operating guidance, service intervals and spares enquiries.\n\n## Brands we list\n\nOur catalogue includes machines from Yanmar, Honda, Baumax, Bundu Power, FAW, Baudouin, Toyota and BMW. Brand names and trademarks belong to their owners.\n\n## Buying from us\n\nPrices on this site are a guide. Your written quote confirms the final price, stock and warranty terms. High value and heavy items are delivered at a rate quoted for your location.", true, false],
        'shop' => ['Our machines', 'Generators, lighting, plant and engines', 'Add items to your cart, then request a quote or send the list to us on WhatsApp.', '', true, false],
        'faq' => ['Frequently asked questions', 'Buying, delivery and care', 'Quick answers to what customers ask most.', '', true, false],
        'news' => ['News and advice', 'Practical equipment know-how', 'Guides and updates from the PowerPro team.', '', true, false],
        'contact' => ['Contact us', 'Sales and support', 'Call, WhatsApp, email or send the form and we will get back to you.', '', true, false],
        'cart' => ['Your cart', 'Review your selection', '', '', true, false],
        'checkout' => ['Checkout', 'Request a quote or continue on WhatsApp', 'No payment is taken online.', '', true, false],
        'delivery' => ['Delivery and collection', 'How machines reach you', '', "## Collection\n\nCollection is by appointment once your order is confirmed. Bring suitable transport and tie-downs.\n\n## Delivery\n\nDelivery is quoted according to distance, weight and offloading needs. Tell us if the site has no forklift or has restricted access.\n\n## On arrival\n\nInspect the machine and note any visible damage on the delivery note before signing.", false, true],
        'terms' => ['Terms and conditions', 'Using this website and requesting quotes', '', "*Please have these terms reviewed for your business before relying on them.*\n\n## Quotes\n\nWebsite prices are indicative and may change. A written quote sets out the price, validity period, availability and payment terms. A cart submission is a request for a quote, not a sale.\n\n## Products\n\nImages and illustrations may differ from the item supplied. Check the specification on your quote. Used and demo items are described as such.\n\n## Warranty and returns\n\nWarranty terms are stated on your quote or invoice. Nothing here limits your rights under the Consumer Protection Act, 2008.", false, true],
        'privacy' => ['Privacy policy', 'How we handle your information', '', "*Please have this policy reviewed for your business before relying on it.*\n\n## What we collect\n\nYour name, contact details, company, delivery area and the content of your enquiry. If you register, your account details. If you subscribe, your email address.\n\n## Why\n\nTo respond to enquiries, prepare quotes, deliver orders and, if you subscribed, send updates.\n\n## Your rights\n\nUnder the Protection of Personal Information Act (POPIA) you may ask to see, correct or delete your information, or unsubscribe at any time. Contact us using the details on the contact page.\n\n## Cookies\n\nWe use essential cookies to keep your cart and sign-in working. The map on our contact page is provided by Google, which may set its own cookies.", false, true],
    ],
    'faqs' => [
        ['How do I order a machine?', 'Add items to your cart and go to checkout. Choose "Request a quote", or "Continue on WhatsApp" to send us your list directly.'],
        ['Do you take payment online?', 'No. We confirm price and availability in a written quote first.'],
        ['Are the website prices final?', 'They are a guide. Your quote confirms the price, including VAT and any delivery charge.'],
        ['Do you deliver outside Johannesburg?', 'Tell us your delivery town at checkout and we will quote transport for your location.'],
        ['What size generator do I need?', 'List everything that must run at the same time, with wattage. Motors and compressors need extra capacity to start. Send us the list and we will help you size it.'],
        ['Do you sell used equipment?', 'Some items are used or demo units. Each listing shows its condition.'],
        ['What warranty applies?', 'It depends on the manufacturer and the item. The terms are written on your quote.'],
        ['Can I get a quote for a machine that is not listed?', 'Yes. Send the make, model or the job you need done through the contact page.'],
    ],
    // Placeholders on purpose: add your real people and clients in the admin.
    'team' => [
        ['Add name', 'Managing Director', 'Leads the business and key accounts.'],
        ['Add name', 'Sales Consultant', 'Helps you choose machines and prepares quotes.'],
        ['Add name', 'Workshop Technician', 'Looks after pre-delivery checks and technical queries.'],
        ['Add name', 'Logistics Coordinator', 'Arranges collection and delivery.'],
    ],
    'clients' => ['Client logo 1', 'Client logo 2', 'Client logo 3', 'Client logo 4', 'Client logo 5', 'Client logo 6'],
    // [title, excerpt, body, art]
    'posts' => [
        ['How to size a generator for your business', 'A short method for choosing the right kVA before you buy.', "## List your loads\n\nWrite down everything that must run together, with its wattage from the rating plate.\n\n## Allow for start-up\n\nMotors, pumps, fridges and compressors can draw several times their running power when starting.\n\n## Leave headroom\n\nAim to run at roughly 50% to 80% of rated output. Very light loading is bad for diesel engines.\n\n## Connect safely\n\nA generator feeding a building must be connected through a changeover switch installed by a registered electrician.", 'generator'],
        ['Lighting tower checks before every night shift', 'Five minutes of checks that prevent a dark site.', "- Check engine oil, coolant and fuel level.\n- Look for leaks and loose cables.\n- Set the stabilisers on firm, level ground.\n- Confirm there are no overhead power lines before raising the mast.\n- Lower the mast in high wind and before towing.", 'lighting-tower'],
        ['Plate compactor or rammer?', 'Match the compaction tool to your soil and space.', "A **plate compactor** suits sand, gravel, paving bases and wider areas. A **rammer** delivers a high impact blow that suits clay-like soils and narrow trenches.\n\nCompact in thin layers and check moisture: soil that is too dry or too wet will not reach density.", 'compactor'],
    ],
];
