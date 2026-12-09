<?php

namespace Database\Seeders;

use App\Enums\DelaySeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\CargoNotification;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\SystemSetting;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\EtaService;
use App\Services\RealCompanyCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class CargoTraceSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('email', 'admin@cargotrace.io')->exists()) {
            $this->enrichExistingRealData();

            return;
        }

        $password = Hash::make('password123');

        $admin = User::query()->create([
            'name' => 'Sucinta Adinda Al Fitri',
            'email' => 'admin@cargotrace.io',
            'password' => $password,
            'role' => UserRole::Admin,
            'company_name' => 'CargoTrace Command HQ',
            'phone' => '+62 21 5550 1001',
            'avatar_initials' => 'SJ',
            'is_active' => true,
        ]);

        $operator = User::query()->create([
            'name' => 'Marcus Vance',
            'email' => 'operator@cargotrace.io',
            'password' => $password,
            'role' => UserRole::Operator,
            'company_name' => 'CargoTrace Fleet Ops',
            'phone' => '+62 21 5550 1002',
            'avatar_initials' => 'MV',
            'is_active' => true,
        ]);

        $customer1 = User::query()->create([
            'name' => 'Elena Rostova',
            'email' => 'customer@cargotrace.io',
            'password' => $password,
            'role' => UserRole::Customer,
            'company_name' => 'Aether Global Imports',
            'phone' => '+1 415 555 0192',
            'avatar_initials' => 'ER',
            'is_active' => true,
        ]);

        $customer2 = User::query()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@nusantaracargo.id',
            'password' => $password,
            'role' => UserRole::Customer,
            'company_name' => 'PT Nusantara Logistik',
            'phone' => '+62 812 8899 4411',
            'avatar_initials' => 'BS',
            'is_active' => true,
        ]);

        $customer3 = User::query()->create([
            'name' => 'Sophia Chen',
            'email' => 'sophia@pacifictrade.sg',
            'password' => $password,
            'role' => UserRole::Customer,
            'company_name' => 'Pacific Trade Pte Ltd',
            'phone' => '+65 6789 2201',
            'avatar_initials' => 'SC',
            'is_active' => true,
        ]);

        SystemSetting::setValue('delay_threshold_hours', '12', $admin->id, 'Group A SLA delay threshold in hours');
        SystemSetting::setValue('group_scenario_name', 'Group A: Southeast Asia -> Europe (12h Threshold)', $admin->id, 'Active group scenario');

        $fastShip = Carrier::query()->create([
            'name' => 'PT Samudera Indonesia Tbk',
            'code' => 'SMDR',
            'transport_mode' => 'sea',
            'contact_email' => 'dispatch@samudera.id',
            'contact_phone' => '+62 21 2567 6999',
            'website' => 'https://www.samudera.id',
            'on_time_target_pct' => 94.00,
            'is_active' => true,
        ]);

        $cargoPro = Carrier::query()->create([
            'name' => 'DHL Global Forwarding',
            'code' => 'DHLGF',
            'transport_mode' => 'road',
            'contact_email' => 'ops@dhlforwarding.com',
            'contact_phone' => '+49 228 182 0',
            'website' => 'https://www.dhl.com',
            'on_time_target_pct' => 88.00,
            'is_active' => true,
        ]);

        $logisticsPartners = Carrier::query()->create([
            'name' => 'A.P. Moller - Maersk',
            'code' => 'MAEU',
            'transport_mode' => 'multimodal',
            'contact_email' => 'desk@maersk.com',
            'contact_phone' => '+45 33 63 33 63',
            'website' => 'https://www.maersk.com',
            'on_time_target_pct' => 92.00,
            'is_active' => true,
        ]);

        $locations = collect([
            ['name' => 'Pelabuhan Tanjung Priok', 'code' => 'IDJKT', 'city' => 'Jakarta', 'country' => 'Indonesia', 'type' => 'sea_port', 'latitude' => -6.1025, 'longitude' => 106.8806, 'timezone' => 'Asia/Jakarta', 'is_monitored' => true],
            ['name' => 'Pelabuhan Tanjung Perak', 'code' => 'IDSUB', 'city' => 'Surabaya', 'country' => 'Indonesia', 'type' => 'sea_port', 'latitude' => -7.2008, 'longitude' => 112.7322, 'timezone' => 'Asia/Jakarta', 'is_monitored' => true],
            ['name' => 'Port of Singapore', 'code' => 'SGSIN', 'city' => 'Singapura', 'country' => 'Singapura', 'type' => 'sea_port', 'latitude' => 1.2644, 'longitude' => 103.8220, 'timezone' => 'Asia/Singapore', 'is_monitored' => true],
            ['name' => 'Port of Rotterdam', 'code' => 'NLRTM', 'city' => 'Rotterdam', 'country' => 'Belanda', 'type' => 'sea_port', 'latitude' => 51.9244, 'longitude' => 4.4777, 'timezone' => 'Europe/Amsterdam', 'is_monitored' => true],
            ['name' => 'Port of Hamburg', 'code' => 'DEHAM', 'city' => 'Hamburg', 'country' => 'Jerman', 'type' => 'sea_port', 'latitude' => 53.5461, 'longitude' => 9.9661, 'timezone' => 'Europe/Berlin', 'is_monitored' => true],
            ['name' => 'Port of Los Angeles', 'code' => 'USLAX', 'city' => 'Los Angeles, CA', 'country' => 'USA', 'type' => 'sea_port', 'latitude' => 33.7405, 'longitude' => -118.2760, 'timezone' => 'America/Los_Angeles', 'is_monitored' => true],
            ['name' => 'Port of Seattle', 'code' => 'USSEA', 'city' => 'Seattle, WA', 'country' => 'USA', 'type' => 'sea_port', 'latitude' => 47.5800, 'longitude' => -122.3400, 'timezone' => 'America/Los_Angeles', 'is_monitored' => true],
            ['name' => 'PortMiami Freight', 'code' => 'USMIA', 'city' => 'Miami, FL', 'country' => 'USA', 'type' => 'sea_port', 'latitude' => 25.7781, 'longitude' => -80.1791, 'timezone' => 'America/New_York', 'is_monitored' => true],
            ['name' => 'Port of Busan', 'code' => 'KRPUS', 'city' => 'Busan', 'country' => 'Korea Selatan', 'type' => 'sea_port', 'latitude' => 35.1028, 'longitude' => 129.0403, 'timezone' => 'Asia/Seoul', 'is_monitored' => true],
            ['name' => 'Port of Tokyo', 'code' => 'JPTYO', 'city' => 'Tokyo', 'country' => 'Jepang', 'type' => 'sea_port', 'latitude' => 35.6298, 'longitude' => 139.7753, 'timezone' => 'Asia/Tokyo', 'is_monitored' => true],
            ['name' => 'Chicago Intermodal', 'code' => 'USCHI', 'city' => 'Chicago, IL', 'country' => 'USA', 'type' => 'inland_hub', 'latitude' => 41.8781, 'longitude' => -87.6298, 'timezone' => 'America/Chicago', 'is_monitored' => false],
            ['name' => 'San Francisco, CA', 'code' => 'USSFO', 'city' => 'San Francisco, CA', 'country' => 'USA', 'type' => 'inland_hub', 'latitude' => 37.7749, 'longitude' => -122.4194, 'timezone' => 'America/Los_Angeles', 'is_monitored' => false],
            ['name' => 'Dallas Freight Hub', 'code' => 'USDAL', 'city' => 'Dallas, TX', 'country' => 'USA', 'type' => 'inland_hub', 'latitude' => 32.7767, 'longitude' => -96.7970, 'timezone' => 'America/Chicago', 'is_monitored' => false],
            ['name' => 'New York, NY', 'code' => 'USNYC', 'city' => 'New York, NY', 'country' => 'USA', 'type' => 'inland_hub', 'latitude' => 40.7128, 'longitude' => -74.0060, 'timezone' => 'America/New_York', 'is_monitored' => false],
            ['name' => 'Detroit, MI', 'code' => 'USDTT', 'city' => 'Detroit, MI', 'country' => 'USA', 'type' => 'inland_hub', 'latitude' => 42.3314, 'longitude' => -83.0458, 'timezone' => 'America/Detroit', 'is_monitored' => false],
            ['name' => 'Cikarang Dry Port', 'code' => 'IDCKR', 'city' => 'Bekasi', 'country' => 'Indonesia', 'type' => 'inland_hub', 'latitude' => -6.2944, 'longitude' => 107.1520, 'timezone' => 'Asia/Jakarta', 'is_monitored' => false],
        ])->mapWithKeys(fn (array $loc) => [$loc['code'] => Location::query()->create($loc)]);

        $etaService = app(EtaService::class);
        $customers = [$customer1, $customer2, $customer3];
        $carriers = [$fastShip, $cargoPro, $logisticsPartners];

        // 9 Featured shipments matching Screenshot 2 (Peringatan Anomali) & Screenshot 5 (Fleet Tracking)
        $featuredSpecs = [
            [
                'number' => 'SHP-2026-001284',
                'carrier' => $fastShip,
                'customer' => $customer1,
                'origin' => $locations['USLAX'],
                'dest' => $locations['USCHI'],
                'mode' => 'road',
                'cargo' => 'Cold-Chain Pharmaceuticals',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 28.0,
                'progress' => 0.58,
                'exception' => [ExceptionType::WeatherDelay, DelaySeverity::High, '2026-11-19 04:00:00', 'Severe blizzard in Midwestern sector'],
            ],
            [
                'number' => 'SHP-2026-00123',
                'carrier' => $cargoPro,
                'customer' => $customer1,
                'origin' => $locations['USSFO'],
                'dest' => $locations['USDAL'],
                'mode' => 'road',
                'cargo' => 'Semiconductor Fabrication Units',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 26.0,
                'progress' => 0.45,
                'exception' => [ExceptionType::CustomsHold, DelaySeverity::High, '2026-11-30 05:18:00', 'Automatic incident alert: CUSTOMS_HOLD triggered at bonded inspection gate.'],
            ],
            [
                'number' => 'SHP-2026-00122',
                'carrier' => $logisticsPartners,
                'customer' => $customer2,
                'origin' => $locations['USNYC'],
                'dest' => $locations['USMIA'],
                'mode' => 'road',
                'cargo' => 'Precision Medical Scanners',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 16.0,
                'progress' => 0.62,
                'exception' => [ExceptionType::WeatherDelay, DelaySeverity::Medium, '2026-11-29 02:18:00', 'Automatic incident alert: WEATHER_DELAY tropical squall along Atlantic corridor.'],
            ],
            [
                'number' => 'SHP-2026-001281',
                'carrier' => $fastShip,
                'customer' => $customer3,
                'origin' => $locations['USDTT'],
                'dest' => $locations['USSEA'],
                'mode' => 'road',
                'cargo' => 'EV Powertrain Assemblies',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 18.0,
                'progress' => 0.72,
                'exception' => [ExceptionType::PortCongestion, DelaySeverity::Medium, '2026-11-29 21:18:00', 'Automatic incident alert: PORT_CONGESTION container berth queue backlog.'],
            ],
            [
                'number' => 'SHP-2026-001280',
                'carrier' => $cargoPro,
                'customer' => $customer1,
                'origin' => $locations['IDJKT'],
                'dest' => $locations['NLRTM'],
                'mode' => 'sea',
                'cargo' => 'Industrial Turbine Components',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 32.0,
                'progress' => 0.51,
                'exception' => [ExceptionType::Damaged, DelaySeverity::High, '2026-11-29 09:18:00', 'Automatic incident alert: DAMAGED container seal integrity alarm at Suez transit.'],
            ],
            [
                'number' => 'SHP-2026-T0002',
                'carrier' => $fastShip,
                'customer' => $customer2,
                'origin' => $locations['SGSIN'],
                'dest' => $locations['DEHAM'],
                'mode' => 'sea',
                'cargo' => 'Optical Fiber Reels',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 19.5,
                'progress' => 0.44,
                'exception' => [ExceptionType::WeatherDelay, DelaySeverity::Medium, '2026-11-29 07:18:00', 'Automatic incident alert: WEATHER_DELAY monsoon swell across Indian Ocean leg.'],
            ],
            [
                'number' => 'SHP-2026-001290',
                'carrier' => $fastShip,
                'customer' => $customer3,
                'origin' => $locations['KRPUS'],
                'dest' => $locations['USLAX'],
                'mode' => 'sea',
                'cargo' => 'Display Panel Modules',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 22.0,
                'progress' => 0.65,
                'exception' => [ExceptionType::Misrouted, DelaySeverity::Medium, '2026-11-29 07:18:00', 'Automatic incident alert: MISROUTED manifest container routed to secondary terminal.'],
            ],
            [
                'number' => 'SHP-2026-001291',
                'carrier' => $cargoPro,
                'customer' => $customer1,
                'origin' => $locations['IDSUB'],
                'dest' => $locations['SGSIN'],
                'mode' => 'sea',
                'cargo' => 'Processed Cocoa & Spices',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 15.0,
                'progress' => 0.78,
                'exception' => [ExceptionType::DocumentationIssue, DelaySeverity::Medium, '2026-11-29 03:18:00', 'Automatic incident alert: DOCUMENTATION_ISSUE phytosanitary certificate verification.'],
            ],
            [
                'number' => 'SHP-2026-T0001',
                'carrier' => $fastShip,
                'customer' => $customer2,
                'origin' => $locations['JPTYO'],
                'dest' => $locations['NLRTM'],
                'mode' => 'sea',
                'cargo' => 'Robotics Actuators',
                'status' => ShipmentStatus::InTransit,
                'delay_hours' => 30.0,
                'progress' => 0.39,
                'exception' => [ExceptionType::CustomsHold, DelaySeverity::High, '2026-11-28 22:18:00', 'Automatic incident alert: CUSTOMS_HOLD high-value manifest inspection.'],
            ],
        ];

        $createdShipments = [];

        foreach ($featuredSpecs as $index => $spec) {
            $shipment = $this->createSeededShipment(
                number: $spec['number'],
                customer: $spec['customer'],
                carrier: $spec['carrier'],
                origin: $spec['origin'],
                destination: $spec['dest'],
                mode: $spec['mode'],
                cargoType: $spec['cargo'],
                status: $spec['status'],
                delayHours: $spec['delay_hours'],
                progress: $spec['progress'],
                expectedArrival: Carbon::parse('2026-12-03 10:00:00')->addDays($index % 4),
                actor: $operator,
                etaService: $etaService
            );

            [$exType, $exSeverity, $exDate, $exDesc] = $spec['exception'];
            $exEvent = TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => 'EXCEPTION',
                'status_after' => $shipment->current_status,
                'location_name' => $shipment->current_location_name,
                'latitude' => $shipment->current_latitude,
                'longitude' => $shipment->current_longitude,
                'occurred_at' => Carbon::parse($exDate),
                'description' => $exDesc,
                'is_exception' => true,
                'created_by' => $operator->id,
            ]);

            ShipmentException::query()->create([
                'shipment_id' => $shipment->id,
                'tracking_event_id' => $exEvent->id,
                'exception_type' => $exType,
                'severity' => $exSeverity,
                'status' => ExceptionStatus::Open,
                'title' => $exType->label().' Alert',
                'description' => $exDesc,
                'detected_at' => Carbon::parse($exDate),
                'reported_by' => $operator->id,
            ]);

            $createdShipments[] = $shipment;
        }

        // Remaining 113 shipments to reach exact total of 122:
        // 50 more IN_TRANSIT (total 59 IN_TRANSIT; 3 more delayed to reach 12 delayed total)
        // 61 DELIVERED
        // 2 BOOKED
        $routePairs = [
            ['IDJKT', 'NLRTM', 'sea'],
            ['SGSIN', 'DEHAM', 'sea'],
            ['IDSUB', 'SGSIN', 'sea'],
            ['KRPUS', 'USLAX', 'sea'],
            ['JPTYO', 'USSEA', 'sea'],
            ['IDJKT', 'JPTYO', 'sea'],
            ['USLAX', 'USCHI', 'road'],
            ['USSFO', 'USDAL', 'road'],
            ['USNYC', 'USMIA', 'road'],
            ['USDTT', 'USCHI', 'road'],
            ['IDJKT', 'IDCKR', 'road'],
            ['NLRTM', 'DEHAM', 'road'],
        ];

        $cargoList = [
            'Consumer Electronics',
            'Industrial Valves',
            'Lithium Battery Packs',
            'Textile & Apparel',
            'Solar Inverter Arrays',
            'Automotive Stamping Parts',
            'Specialty Chemicals',
            'Medical Diagnostic Kits',
        ];

        $sequence = 1300;
        for ($i = 0; $i < 50; $i++) {
            [$origCode, $destCode, $mode] = $routePairs[$i % count($routePairs)];
            $delayHours = $i < 3 ? (24.0 + ($i * 4)) : ($i % 5 === 0 ? 4.0 : 0.0);
            $carrier = $carriers[$i % count($carriers)];
            $customer = $customers[$i % count($customers)];

            $this->createSeededShipment(
                number: 'SHP-2026-0'.($sequence++),
                customer: $customer,
                carrier: $carrier,
                origin: $locations[$origCode],
                destination: $locations[$destCode],
                mode: $mode,
                cargoType: $cargoList[$i % count($cargoList)],
                status: ShipmentStatus::InTransit,
                delayHours: $delayHours,
                progress: 0.25 + (($i % 6) * 0.11),
                expectedArrival: Carbon::parse('2026-12-05 12:00:00')->addDays($i % 12),
                actor: $operator,
                etaService: $etaService
            );
        }

        for ($i = 0; $i < 61; $i++) {
            [$origCode, $destCode, $mode] = $routePairs[$i % count($routePairs)];
            $carrier = $carriers[$i % count($carriers)];
            $customer = $customers[$i % count($customers)];

            $shipment = $this->createSeededShipment(
                number: 'SHP-2026-0'.($sequence++),
                customer: $customer,
                carrier: $carrier,
                origin: $locations[$origCode],
                destination: $locations[$destCode],
                mode: $mode,
                cargoType: $cargoList[$i % count($cargoList)],
                status: ShipmentStatus::Delivered,
                delayHours: 0.0,
                progress: 1.0,
                expectedArrival: Carbon::parse('2026-10-12 10:00:00')->addDays($i % 40),
                actor: $operator,
                etaService: $etaService
            );

            // Seed resolved historical exceptions for Analytics doughnut chart
            if ($i < 11) {
                $types = ExceptionType::cases();
                $exType = $types[$i % count($types)];
                $detected = $shipment->expected_arrival_at->copy()->subDays(2);

                ShipmentException::query()->create([
                    'shipment_id' => $shipment->id,
                    'exception_type' => $exType,
                    'severity' => DelaySeverity::Low,
                    'status' => ExceptionStatus::Resolved,
                    'title' => 'Resolved '.$exType->label(),
                    'description' => 'Historical transit clearance resolved prior to final delivery.',
                    'resolution_notes' => 'Cleared by customs & operations team.',
                    'detected_at' => $detected,
                    'resolved_at' => $detected->copy()->addHours(5),
                    'reported_by' => $operator->id,
                    'resolved_by' => $admin->id,
                ]);
            }
        }

        for ($i = 0; $i < 2; $i++) {
            [$origCode, $destCode, $mode] = $routePairs[$i];
            $this->createSeededShipment(
                number: 'SHP-2026-0'.($sequence++),
                customer: $customers[$i],
                carrier: $carriers[$i],
                origin: $locations[$origCode],
                destination: $locations[$destCode],
                mode: $mode,
                cargoType: $cargoList[$i],
                status: ShipmentStatus::Booked,
                delayHours: 0.0,
                progress: 0.0,
                expectedArrival: Carbon::parse('2026-12-18 14:00:00')->addDays($i),
                actor: $operator,
                etaService: $etaService
            );
        }

        // Seed Notifications for Admin & Customer
        CargoNotification::query()->create([
            'user_id' => $admin->id,
            'shipment_id' => $createdShipments[0]->id,
            'type' => 'exception_reported',
            'title' => 'HIGH Alert: SHP-2026-001284',
            'message' => 'Severe blizzard in Midwestern sector causing +28h ETA variance.',
            'severity' => 'danger',
        ]);

        CargoNotification::query()->create([
            'user_id' => $admin->id,
            'shipment_id' => $createdShipments[1]->id,
            'type' => 'exception_reported',
            'title' => 'Customs Hold: SHP-2026-00123',
            'message' => 'CargoPro consignment held at Dallas bonded gate.',
            'severity' => 'warning',
        ]);

        CargoNotification::query()->create([
            'user_id' => $customer1->id,
            'shipment_id' => $createdShipments[0]->id,
            'type' => 'tracking_update',
            'title' => 'Delay Advisory: SHP-2026-001284',
            'message' => 'Shipment delayed +28h due to weather conditions near Chicago Intermodal.',
            'severity' => 'warning',
        ]);

        AuditLog::query()->create([
            'user_id' => $admin->id,
            'action' => 'system.seeded',
            'entity_type' => 'SystemSetting',
            'entity_id' => 1,
            'description' => 'Initialized CargoTrace Space Visibility baseline dataset (122 shipments, 16 hubs, 3 carriers).',
            'new_values' => ['delay_threshold_hours' => 12],
            'created_at' => now(),
        ]);
    }

    private function createSeededShipment(
        string $number,
        User $customer,
        Carrier $carrier,
        Location $origin,
        Location $destination,
        string $mode,
        string $cargoType,
        ShipmentStatus $status,
        float $delayHours,
        float $progress,
        Carbon $expectedArrival,
        User $actor,
        EtaService $etaService
    ): Shipment {
        $expectedDeparture = $expectedArrival->copy()->subDays($mode === 'sea' ? 14 : 4);
        $estimatedArrival = $delayHours > 0
            ? $expectedArrival->copy()->addMinutes((int) round($delayHours * 60))
            : $expectedArrival->copy();

        $curLat = $origin->latitude + (($destination->latitude - $origin->latitude) * $progress);
        $curLng = $origin->longitude + (($destination->longitude - $origin->longitude) * $progress);

        $curLocName = match ($status) {
            ShipmentStatus::Booked, ShipmentStatus::Created => $origin->name,
            ShipmentStatus::Delivered => $destination->name,
            default => $mode === 'sea'
                ? "Maritime Corridor ({$origin->code} → {$destination->code})"
                : "Highway Transit ({$origin->city} → {$destination->city})",
        };

        $eval = $etaService->evaluate($expectedArrival, $estimatedArrival, 12.0);
        $weightKg = (float) rand(1200, 18500);
        $seedIdx = (int) crc32($number);

        $shipment = Shipment::query()->create([
            'shipment_number' => $number,
            'reference_code' => 'PO-'.substr(md5($number), 0, 6),
            'customer_id' => $customer->id,
            'shipper_company' => RealCompanyCatalog::resolveCompany($origin, $seedIdx),
            'consignee_company' => RealCompanyCatalog::resolveCompany($destination, $seedIdx + 1),
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'transport_mode' => $mode,
            'route_corridor' => RealCompanyCatalog::resolveCorridor($origin, $destination, $mode),
            'vessel_or_fleet_name' => RealCompanyCatalog::resolveFleetUnit($mode, $seedIdx),
            'cargo_type' => $cargoType,
            'cargo_manifest' => RealCompanyCatalog::buildCargoManifest($cargoType, $weightKg, $mode),
            'total_weight_kg' => $weightKg,
            'total_volume_cbm' => rand(8, 54),
            'declared_value_usd' => rand(18000, 195000),
            'current_status' => $status,
            'current_location_name' => $curLocName,
            'current_latitude' => round($curLat, 6),
            'current_longitude' => round($curLng, 6),
            'expected_departure_at' => $expectedDeparture,
            'actual_departure_at' => $status !== ShipmentStatus::Booked ? $expectedDeparture->copy()->addHours(2) : null,
            'expected_arrival_at' => $expectedArrival,
            'estimated_arrival_at' => $estimatedArrival,
            'actual_arrival_at' => $status === ShipmentStatus::Delivered ? $expectedArrival->copy()->subHours(1) : null,
            'is_delayed' => $eval['is_delayed'],
            'delay_hours' => $eval['delay_hours'],
            'delay_severity' => $eval['delay_severity'],
            'delay_reason' => $eval['delay_reason'],
            'created_by' => $actor->id,
        ]);

        ShipmentItem::query()->create([
            'shipment_id' => $shipment->id,
            'sku' => 'SKU-'.strtoupper(substr(md5($number), 0, 5)),
            'description' => $cargoType.' — Palletized Lot',
            'quantity' => rand(4, 36),
            'unit' => 'pallets',
            'weight_kg' => $shipment->total_weight_kg,
            'volume_cbm' => $shipment->total_volume_cbm,
            'hs_code' => '8471.30',
            'is_hazardous' => false,
        ]);

        // Historical timeline events
        $t0 = $expectedDeparture->copy()->subHours(18);
        TrackingEvent::query()->create([
            'shipment_id' => $shipment->id,
            'event_type' => 'CREATED',
            'status_after' => ShipmentStatus::Created,
            'location_id' => $origin->id,
            'location_name' => $origin->name,
            'latitude' => $origin->latitude,
            'longitude' => $origin->longitude,
            'occurred_at' => $t0,
            'description' => "Shipment order {$number} initialized for {$cargoType}.",
            'is_exception' => false,
            'created_by' => $actor->id,
        ]);

        TrackingEvent::query()->create([
            'shipment_id' => $shipment->id,
            'event_type' => 'BOOKED',
            'status_after' => ShipmentStatus::Booked,
            'location_id' => $origin->id,
            'location_name' => $origin->name,
            'latitude' => $origin->latitude,
            'longitude' => $origin->longitude,
            'occurred_at' => $t0->copy()->addHours(6),
            'description' => "Space confirmed with {$carrier->name} ({$mode}).",
            'is_exception' => false,
            'created_by' => $actor->id,
        ]);

        if (in_array($status, [ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::Delivered], true)) {
            TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => 'PICKED_UP',
                'status_after' => ShipmentStatus::PickedUp,
                'location_id' => $origin->id,
                'location_name' => $origin->name,
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'occurred_at' => $expectedDeparture->copy(),
                'description' => "Cargo loaded & departed from {$origin->name}.",
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);
        }

        if (in_array($status, [ShipmentStatus::InTransit, ShipmentStatus::Delivered], true)) {
            TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => 'IN_TRANSIT',
                'status_after' => ShipmentStatus::InTransit,
                'location_name' => $curLocName,
                'latitude' => $curLat,
                'longitude' => $curLng,
                'occurred_at' => $expectedDeparture->copy()->addDays(1),
                'description' => "Telemetry checkpoint active en route to {$destination->name}.",
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);
        }

        if ($status === ShipmentStatus::Delivered) {
            TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => 'DELIVERED',
                'status_after' => ShipmentStatus::Delivered,
                'location_id' => $destination->id,
                'location_name' => $destination->name,
                'latitude' => $destination->latitude,
                'longitude' => $destination->longitude,
                'occurred_at' => $expectedArrival->copy()->subHours(1),
                'description' => "Delivered and signed at {$destination->name}.",
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);
        }

        return $shipment;
    }

    private function enrichExistingRealData(): void
    {
        $carrierUpgrades = [
            'FST' => ['name' => 'PT Samudera Indonesia Tbk', 'code' => 'SMDR', 'contact_email' => 'dispatch@samudera.id', 'website' => 'https://www.samudera.id'],
            'CPR' => ['name' => 'DHL Global Forwarding', 'code' => 'DHLGF', 'contact_email' => 'ops@dhlforwarding.com', 'website' => 'https://www.dhl.com'],
            'LGP' => ['name' => 'A.P. Moller - Maersk', 'code' => 'MAEU', 'contact_email' => 'desk@maersk.com', 'website' => 'https://www.maersk.com'],
        ];

        foreach ($carrierUpgrades as $oldCode => $attrs) {
            Carrier::query()->where('code', $oldCode)->update($attrs);
        }

        Shipment::query()
            ->with(['origin', 'destination'])
            ->where(function ($q): void {
                $q->whereNull('shipper_company')
                    ->orWhereNull('consignee_company')
                    ->orWhereNull('route_corridor')
                    ->orWhereNull('vessel_or_fleet_name')
                    ->orWhereNull('cargo_manifest');
            })
            ->chunkById(50, function ($chunk): void {
                foreach ($chunk as $s) {
                    $seedIdx = (int) crc32((string) $s->shipment_number);
                    $s->shipper_company = $s->shipper_company ?: RealCompanyCatalog::resolveCompany($s->origin, $seedIdx);
                    $s->consignee_company = $s->consignee_company ?: RealCompanyCatalog::resolveCompany($s->destination, $seedIdx + 1);
                    $s->route_corridor = $s->route_corridor ?: RealCompanyCatalog::resolveCorridor($s->origin, $s->destination, (string) $s->transport_mode);
                    $s->vessel_or_fleet_name = $s->vessel_or_fleet_name ?: RealCompanyCatalog::resolveFleetUnit((string) $s->transport_mode, $seedIdx);
                    $s->cargo_manifest = $s->cargo_manifest ?: RealCompanyCatalog::buildCargoManifest((string) $s->cargo_type, (float) $s->total_weight_kg, (string) $s->transport_mode);
                    $s->save();
                }
            });
    }
}
