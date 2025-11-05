<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;

class FixDuplicateSubkeys extends Migration
{
    /**
     * Run the migration.
     *
     * @return void
     */
    public function up()
    {
        // Get all subkeys that have duplicates
        $duplicateSubkeys = DB::table('patients')
            ->select('sub_key')
            ->whereNotNull('sub_key')
            ->groupBy('sub_key')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('sub_key');
            
        foreach ($duplicateSubkeys as $subkey) {
            // Get patients with this subkey, ordered by id (keep the oldest one unchanged)
            $patients = Patient::where('sub_key', $subkey)
                ->orderBy('patient_id')
                ->get();
                
            // Skip the first one (keep original)
            $patients->shift();
            
            // Find the highest subkey currently in use
            $highestSubkey = (int)Patient::max('sub_key');
            $nextSubkey = $highestSubkey + 1;
            
            // Assign new unique subkeys to the duplicates
            foreach ($patients as $patient) {
                DB::table('patients')
                    ->where('patient_id', $patient->patient_id)
                    ->update(['sub_key' => $nextSubkey]);
                    
                DB::table('users')
                    ->where('patient_id', $patient->patient_id)
                    ->update(['partnered' => $nextSubkey]);
                    
                $nextSubkey++;
            }
        }
    }

    /**
     * Reverse the migration.
     *
     * @return void
     */
    public function down()
    {
        // No rollback needed for this fix
    }
}
