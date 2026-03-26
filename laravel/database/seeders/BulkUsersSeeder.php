<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BulkUsersSeeder extends Seeder
{
    public function run(): void
    {
        $target = 1000;
        $passwordHash = Hash::make('password');
        $rows = [];
        $created = 0;
        $updated = 0;

        for ($i = 1; $i <= $target; $i++) {
            $email = sprintf('bulkuser%04d@example.com', $i);
            $fullName = $this->buildVietnameseFullName($i);

            $existing = DB::table('users')
                ->select('id', 'name')
                ->where('email', $email)
                ->first();

            if ($existing) {
                if ($existing->name !== $fullName) {
                    DB::table('users')
                        ->where('id', $existing->id)
                        ->update([
                            'name' => $fullName,
                            'updated_at' => now(),
                        ]);
                    $updated++;
                }
                continue;
            }

            $createdAt = Carbon::now()
                ->subDays(random_int(0, 730))
                ->startOfDay()
                ->addMinutes(random_int(0, 1439));

            $maxAddDays = max(0, (int) $createdAt->diffInDays(Carbon::now()));
            $updatedAt = $createdAt->copy()->addDays(random_int(0, min(60, $maxAddDays)));

            $rows[] = [
                'name' => $fullName,
                'email' => $email,
                'phone' => '09'.str_pad((string) $i, 8, '0', STR_PAD_LEFT),
                'password' => $passwordHash,
                'role' => UserRole::CUSTOMER->value,
                'avatar' => null,
                'is_active' => random_int(1, 100) <= 97,
                'email_verified_at' => random_int(1, 100) <= 90 ? $createdAt->copy()->addMinutes(random_int(5, 720)) : null,
                'remember_token' => null,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('users')->insert($chunk);
            $created += count($chunk);
        }

        $this->command?->info("BulkUsersSeeder: created {$created}, updated_names {$updated} (target {$target}).");
    }

    private function buildVietnameseFullName(int $seed): string
    {
        $lastNames = [
            'Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Phan', 'Vu', 'Vo', 'Dang', 'Bui', 'Do', 'Ho', 'Ngo', 'Duong',
        ];
        $middleNames = [
            'Van', 'Thi', 'Minh', 'Duc', 'Quoc', 'Thanh', 'Ngoc', 'Gia', 'Bao', 'Huu', 'Anh', 'Phuong', 'Tuan', 'Khanh',
        ];
        $firstNames = [
            'An', 'Binh', 'Chi', 'Dung', 'Giang', 'Ha', 'Hieu', 'Huy', 'Khoa', 'Lan', 'Linh', 'Long', 'Mai', 'Nam',
            'Ngoc', 'Nhi', 'Phuc', 'Quan', 'Quynh', 'Son', 'Tuan', 'Trang', 'Trung', 'Vy', 'Yen',
        ];

        $ln = $lastNames[$seed % count($lastNames)];
        $mn = $middleNames[intdiv($seed, count($lastNames)) % count($middleNames)];
        $fn = $firstNames[intdiv($seed, count($lastNames) * count($middleNames)) % count($firstNames)];

        return "{$ln} {$mn} {$fn}";
    }
}

