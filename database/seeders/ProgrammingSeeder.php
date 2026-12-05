<?php

namespace Database\Seeders;

use App\Models\Programming;
use App\Models\StaffGroup;
use Illuminate\Database\Seeder;

class ProgrammingSeeder extends Seeder
{
    public function run(): void
    {
        $group = StaffGroup::with('helpers')->first();

        if (!$group) {
            $this->command->warn('Primero crea un grupo de personal.');
            return;
        }

        for ($d = now()->startOfMonth(); $d->lte(now()->endOfMonth()); $d->addDay()) {
            if (!in_array($d->dayOfWeekIso, $group->days ?? [])) {
                continue;
            }

            $p = Programming::firstOrCreate(
                ['date' => $d->toDateString(), 'staff_group_id' => $group->id, 'schedule_id' => $group->schedule_id],
                [
                    'zone_id'    => $group->zone_id,
                    'vehicle_id' => $group->vehicle_id,
                    'driver_id'  => $group->driver_id,
                    'status'     => $d->lt(now()->startOfDay()) ? 'finalizado' : 'programado',
                ]
            );

            $p->helpers()->sync($group->helpers->pluck('id'));
        }
    }
}