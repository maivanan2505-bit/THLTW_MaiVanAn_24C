<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Mail\PasswordChangeOtp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class MemberPasswordController extends Controller
{
    public function sendOtp(Request $request): JsonResponse
    {
        $data = $request->validate(['current_password' => ['required', 'string']]);
        $member = $request->user();

        if (! Hash::check($data['current_password'], $member->password)) {
            return response()->json(['message' => 'Mật khẩu hiện tại không đúng.'], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $member->forceFill([
            'reset_token' => Hash::make($otp),
            'reset_expires' => now()->addMinutes(10),
        ])->save();

        Mail::to($member->email)->send(new PasswordChangeOtp($otp));

        return response()->json(['message' => 'Đã gửi mã OTP về email.']);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'otp' => ['required', 'string', 'digits:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        return DB::transaction(function () use ($request, $data) {
            $member = Member::lockForUpdate()->findOrFail($request->user()->id);

            if (! $member->reset_token || ! $member->reset_expires ||
                $member->reset_expires->isPast() || ! Hash::check($data['otp'], $member->reset_token)) {
                return response()->json(['message' => 'Mã OTP không đúng hoặc đã hết hạn.'], 422);
            }

            $member->forceFill([
                'password' => $data['password'],
                'reset_token' => null,
                'reset_expires' => null,
            ])->save();
            $member->tokens()->delete();

            return response()->json(['message' => 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.']);
        });
    }
}