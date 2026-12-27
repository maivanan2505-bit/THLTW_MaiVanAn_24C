<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Tạo tài khoản quản trị bằng dòng lệnh';

    public function handle(): int
    {
        $username = $this->ask('Tên đăng nhập');
        $name = $this->ask('Họ tên');
        $email = $this->ask('Email');
        $password = $this->secret('Mật khẩu (ít nhất 6 ký tự)');
        $confirmation = $this->secret('Nhập lại mật khẩu');

        $validator = Validator::make([
            'username' => $username, 'full_name' => $name, 'email' => $email,
            'password' => $password, 'password_confirmation' => $confirmation,
        ], [
            'username' => ['required', 'alpha_dash', 'max:80', 'unique:admins,username'],
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }

        Admin::create([
            'username' => $username, 'full_name' => $name, 'email' => $email,
            'password' => $password, 'role' => 'admin', 'status' => 1,
        ]);
        $this->info('Đã tạo tài khoản quản trị.');
        return self::SUCCESS;
    }
}