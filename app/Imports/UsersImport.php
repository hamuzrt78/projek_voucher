<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Bagian;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class UsersImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        // Cari bagian berdasarkan nama atau kode
        $bagian = Bagian::where('nama_bagian', $row['bagian'] ?? '')
            ->orWhere('kode_bagian', $row['bagian'] ?? '')
            ->first();

        // Skip jika email atau username sudah ada
        if (User::where('email', $row['email'])->orWhere('username', $row['username'])->exists()) {
            return null;
        }

        $user = User::create([
            'name'      => $row['nama'],
            'username'  => $row['username'],
            'email'     => $row['email'],
            'password'  => Hash::make($row['password'] ?? 'password123'),
            'bagian_id' => $bagian?->id,
            'status'    => $row['status'] ?? 'active',
        ]);

        $role = $row['role'] ?? 'User';
        $user->assignRole($role);

        return $user;
    }
}
