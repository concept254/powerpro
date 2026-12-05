<?php

/*
 * Starter catalogue. Prices marked as numbers were taken from South African online listings
 * checked on 4 December 2026 (see docs/PRICE-SOURCES.md). They are market references, not
 * your selling prices. null shows "Price on request". Confirm everything before going live.
 */
return [
    'categories' => [
        // slug => [name, art, description]
        'generators' => ['Generators', 'generator', 'Silent diesel and inverter petrol generators for backup and site power.'],
        'lighting-towers' => ['Lighting towers', 'lighting-tower', 'Mobile mast lights for night work, mines, events and emergencies.'],
        'compaction' => ['Compaction', 'compactor', 'Plate compactors and rammers for paving, trenches and foundations.'],
        'water-pumps' => ['Water pumps', 'pump', 'Clean water, trash and diesel pumps for farms and dewatering.'],
        'welding-compressors' => ['Welders and compressors', 'compressor', 'Engine driven welders and air compressors.'],
        'concrete' => ['Concrete equipment', 'mixer', 'Mixers and concrete placing equipment.'],
        'engines' => ['Engines', 'engine', 'Used replacement engines for cars and bakkies.'],
    ],
    // [category, name, brand, sku, price, art, featured, short, specs, condition]
    'products' => [
        ['lighting-towers', '7kVA Yanmar Diesel Mobile Lighting Tower', 'Yanmar', 'DM-Y-LTM', 216200, 'lighting-tower', true, 'Trailer mounted diesel lighting tower with a 3-cylinder water cooled Yanmar engine and LED floodlights.', "Engine: Yanmar 3-cylinder diesel, water cooled\nMaximum output: 7.7 kVA, 230V single phase\nSpeed: 1500 RPM\nFuel tank: 150 litres\nRun time: About 60 hours at 75% load\nController: DeepSea DSE4520\nMast: 4.5 m telescopic, manual\nLamps: 4 x 150W LED (upgradeable)\nTrailer: Roadworthy with spare wheel"],
        ['generators', '5kVA Single Phase Diesel Generator', 'Bundu Power', 'BP5000S', 19800, 'generator', true, 'Compact diesel generator for homes, small shops and light site work.', "Rating: 5 kVA\nPhase: Single\nFuel: Diesel"],
        ['generators', '6.5kVA Single Phase Diesel Generator', 'Bundu Power', 'BP6500S', 21600, 'generator', false, 'Extra headroom over a 5kVA set for pumps, fridges and tools.', "Rating: 6.5 kVA\nPhase: Single\nFuel: Diesel"],
        ['generators', '10kVA Silent Diesel Generator', 'Bundu Power', 'BUD10S', 62100, 'generator', true, 'Canopied silent set for homes, offices and clinics.', "Rating: 10 kVA\nPhase: Single\nEnclosure: Silent canopy\nFuel: Diesel"],
        ['generators', '25kVA Silent Three Phase Generator', 'Bundu Power', 'BUD25S3', 87700, 'generator', false, 'Three phase standby power for workshops and small factories.', "Rating: 25 kVA\nPhase: Three\nEnclosure: Silent canopy\nFuel: Diesel"],
        ['generators', '40kVA FAW Three Phase Diesel Generator', 'FAW', 'BPD40S3', 131000, 'generator', false, 'FAW powered three phase set for commercial standby duty.', "Rating: 40 kVA\nPhase: Three\nEngine: FAW\nFuel: Diesel"],
        ['generators', '80kVA Baudouin Silent Diesel Generator', 'Baudouin', 'BPD80S3-B', 205700, 'generator', false, 'Silent three phase generator for larger sites and buildings.', "Rating: 80 kVA\nPhase: Three\nEngine: Baudouin\nEnclosure: Silent canopy"],
        ['generators', 'Honda EU22i Inverter Generator', 'Honda', 'EU22i', 24978, 'generator', true, 'Light, quiet inverter generator that is safe for sensitive electronics.', "Engine: Honda GXR120\nOutput type: Sine wave inverter\nWeight: 21 kg\nFuel tank: 3.6 litres\nStarting: Recoil"],
        ['generators', 'Honda EZ6500CXS 5.5kVA Petrol Generator', 'Honda', 'EZ6500CXS', 22967, 'generator', false, 'Open frame petrol generator for contractors and farms.', "Rating: 5.5 kVA\nFuel: Petrol\nFrame: Open"],
        ['compaction', 'Baumax Plate Compactor 90kg, Honda GX160', 'Baumax', 'TKP90-HONDA', 16995, 'compactor', true, 'Forward plate compactor for paving and granular soils.', "Engine: Honda GX160, 5.1 hp\nWeight: 90 kg\nBase plate: 550 x 505 mm\nCentrifugal force: 16.5 kN\nTravel speed: Up to 25 m/min"],
        ['compaction', 'Baumax RM60R 65kg Rammer', 'Baumax', 'RM60R', 16995, 'rammer', false, 'Trench rammer for backfill and confined areas.', "Weight: 65 kg\nUse: Trenches and cohesive soils"],
        ['water-pumps', 'Honda WB20XH 50mm Water Pump', 'Honda', 'WB20XH', 10073, 'pump', false, 'Portable petrol pump for irrigation and general transfer.', "Port size: 50 mm (2 inch)\nFuel: Petrol"],
        ['water-pumps', 'Honda WT30XK4 80mm Trash Pump', 'Honda', 'WT30XK4', 28545, 'pump', true, 'Heavy duty pump for water carrying solids and debris.', "Port size: 80 mm (3 inch)\nType: Trash pump\nFuel: Petrol"],
        ['water-pumps', 'Yanmar YDH80 80mm Diesel Water Pump', 'Yanmar', 'YDH80', 17060, 'pump', false, 'Diesel pump for long running hours on farms and sites.', "Port size: 80 mm\nFuel: Diesel"],
        ['welding-compressors', '200A Engine Driven Welder Generator', 'Genpower', 'BUDDY-200', 96015.86, 'welder', true, 'Welding power on remote sites with no grid supply.', "Welding current: 200 A\nType: Engine driven"],
        ['welding-compressors', '100 Litre Petrol Air Compressor, GX160', 'Honda powered', 'TK100-GX160', 17060, 'compressor', false, 'Petrol compressor for tyre bays, breakers and spray work.', "Receiver: 100 litres\nEngine: GX160 petrol"],
        ['concrete', '400L Diesel Concrete Mixer', null, 'CM-400D', null, 'mixer', false, 'Site mixer for slabs, footings and block work.', "Drum capacity: 400 litres\nCharging capacity: 350 litres\nDrum thickness: 3 mm\nWeight: 328 kg"],
        ['engines', 'Toyota 4ZZ 1.4 Corolla Engine (Used)', 'Toyota', '4ZZ', 22500, 'engine', false, 'Used 1.4 litre petrol engine for Corolla applications.', "Capacity: 1.4 litres\nFuel: Petrol\nCondition: Used", 'used'],
        ['engines', 'Toyota 2GD-FTV 2.4 Diesel Engine (Used)', 'Toyota', '2GD-FTV', 69000, 'engine', true, 'Used 2.4 diesel engine for Hilux and Fortuner applications.', "Capacity: 2.4 litres\nFuel: Diesel\nCondition: Used", 'used'],
        ['engines', 'BMW B58B30C 3.0 TwinPower Turbo Engine (Used)', 'BMW', 'B58B30C', 175000, 'engine', false, 'Used 3.0 litre turbocharged six cylinder petrol engine.', "Capacity: 3.0 litres\nCylinders: 6 in line\nFuel: Petrol\nCondition: Used", 'used'],
    ],
];
