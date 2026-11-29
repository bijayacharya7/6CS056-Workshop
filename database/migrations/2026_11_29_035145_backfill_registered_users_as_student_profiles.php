<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $users = DB::table('users')
            ->where('role', 'user')
            ->orderBy('id')
            ->get(['id', 'name', 'email']);

        foreach ($users as $user) {
            $student = DB::table('students')->where('email', $user->email)->first();

            if ($student) {
                if ($student->user_id === null) {
                    DB::table('students')
                        ->where('id', $student->id)
                        ->update([
                            'user_id' => $user->id,
                            'name' => $user->name,
                        ]);
                }

                continue;
            }

            DB::table('students')->insert([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => null,
                'address' => null,
                'date_of_birth' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Student profiles remain valid institute records if this migration is rolled back.
    }
};
