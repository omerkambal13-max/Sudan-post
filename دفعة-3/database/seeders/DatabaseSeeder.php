<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\City;
use App\Models\PricingRule;
use App\Models\ServiceType;
use App\Models\State;
use App\Models\ShipmentStatus;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);

        $khartoum = State::query()->updateOrCreate(
            ['code' => 'DEMO-KRT'],
            [
                'name_ar' => 'ولاية تجريبية - الخرطوم',
                'name_en' => 'Demo State - Khartoum',
                'source_reference' => null,
                'is_demo' => true,
                'is_active' => true,
            ],
        );
        $gezira = State::query()->updateOrCreate(
            ['code' => 'DEMO-GEZ'],
            [
                'name_ar' => 'ولاية تجريبية - الجزيرة',
                'name_en' => 'Demo State - Al Jazirah',
                'source_reference' => null,
                'is_demo' => true,
                'is_active' => true,
            ],
        );

        $khartoumCity = City::query()->updateOrCreate(
            ['state_id' => $khartoum->id, 'code' => 'DEMO-KRT-CITY'],
            ['name_ar' => 'مدينة تجريبية - الخرطوم', 'name_en' => 'Demo City - Khartoum', 'is_demo' => true, 'source_reference' => null, 'is_active' => true],
        );
        $wadMadaniCity = City::query()->updateOrCreate(
            ['state_id' => $gezira->id, 'code' => 'DEMO-GEZ-CITY'],
            ['name_ar' => 'مدينة تجريبية - ود مدني', 'name_en' => 'Demo City - Wad Madani', 'is_demo' => true, 'source_reference' => null, 'is_active' => true],
        );

        Branch::query()->updateOrCreate(
            ['code' => 'DEMO-KRT-001'],
            [
                'state_id' => $khartoum->id,
                'city_id' => $khartoumCity->id,
                'name_ar' => 'فرع تجريبي - الخرطوم',
                'name_en' => 'Demo Branch - Khartoum',
                'branch_type' => 'branch',
                'is_demo' => true,
                'is_active' => true,
            ],
        );
        Branch::query()->updateOrCreate(
            ['code' => 'DEMO-GEZ-001'],
            [
                'state_id' => $gezira->id,
                'city_id' => $wadMadaniCity->id,
                'name_ar' => 'فرع تجريبي - ود مدني',
                'name_en' => 'Demo Branch - Wad Madani',
                'branch_type' => 'branch',
                'is_demo' => true,
                'is_active' => true,
            ],
        );

        $service = ServiceType::query()->updateOrCreate(
            ['code' => 'DEMO-REGULAR'],
            [
                'name_ar' => 'بريد عادي تجريبي',
                'name_en' => 'Demo Regular Mail',
                'shipping_scope' => 'domestic',
                'min_weight_kg' => 0,
                'max_weight_kg' => 30,
                'estimated_days' => 5,
                'is_active' => true,
            ],
        );

        PricingRule::query()->updateOrCreate(
            [
                'service_type_id' => $service->id,
                'origin_state_id' => null,
                'destination_state_id' => null,
                'effective_from' => '2026-01-01',
            ],
            [
                'min_weight_kg' => 0,
                'max_weight_kg' => 30,
                'base_fee' => 1000,
                'fee_per_extra_kg' => 100,
                'currency_code' => 'SDG',
                'is_active' => true,
            ],
        );

        foreach ([
            ['code' => 'pending_review', 'name_ar' => 'بانتظار المراجعة', 'sort_order' => 1],
            ['code' => 'accepted', 'name_ar' => 'مقبولة', 'sort_order' => 2],
            ['code' => 'received_at_origin', 'name_ar' => 'مستلمة في المصدر', 'sort_order' => 3],
            ['code' => 'sorting', 'name_ar' => 'قيد الفرز', 'sort_order' => 4],
            ['code' => 'ready_for_dispatch', 'name_ar' => 'جاهزة للإرسال', 'sort_order' => 5],
            ['code' => 'in_transit', 'name_ar' => 'قيد النقل', 'sort_order' => 6],
            ['code' => 'arrived_at_destination', 'name_ar' => 'وصلت للوجهة', 'sort_order' => 7],
            ['code' => 'ready_for_delivery', 'name_ar' => 'جاهزة للتوصيل', 'sort_order' => 8],
            ['code' => 'out_for_delivery', 'name_ar' => 'خرجت للتوصيل', 'sort_order' => 9],
            ['code' => 'delivered', 'name_ar' => 'تم التسليم', 'sort_order' => 10, 'is_final' => true],
            ['code' => 'delivery_failed', 'name_ar' => 'تعذر التسليم', 'sort_order' => 11],
            ['code' => 'returned_to_sender', 'name_ar' => 'مرتجعة للمرسل', 'sort_order' => 12, 'is_final' => true],
            ['code' => 'exception', 'name_ar' => 'استثناء', 'sort_order' => 13],
        ] as $status) {
            ShipmentStatus::query()->updateOrCreate(
                ['code' => $status['code']],
                ['name_ar' => $status['name_ar'], 'sort_order' => $status['sort_order'], 'is_final' => $status['is_final'] ?? false, 'is_active' => true],
            );
        }

    }
}
