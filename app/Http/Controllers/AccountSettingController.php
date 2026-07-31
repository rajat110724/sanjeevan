<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Session;

class AccountSettingController extends Controller
{
    function myProfile()
    {
        authUser();
        $userId = currentAuthUserId();
        $user = Admin::find($userId);
        if (!$user) {
            return redirect('/' . projectUrl());
        }

        return view('account.my-profile', [
            'user' => $user,
            'inputStyle' => getUserInputStyle($userId),
        ]);
    }

    function updateMyProfile(Request $req)
    {
        $userId = currentAuthUserId();
        if (!$userId) {
            return response()->json(['ok' => false, 'message' => 'Not logged in'], 401);
        }

        $user = Admin::find($userId);
        if (!$user) {
            return response()->json(['ok' => false, 'message' => 'User not found'], 404);
        }

        $user->Name = trim((string) $req->input('Name', $user->Name));
        $user->Phone = trim((string) $req->input('Phone', $user->Phone));
        if ($req->has('InputStyle')) {
            $style = normalizeInputStyle($req->input('InputStyle'));
            $user->InputStyle = $style;
            $user->OptoInputStyle = $style;
        }
        $user->save();

        Session::put('User_Name', $user->Name);

        return response()->json(['ok' => true]);
    }

    function saveInputStyle(Request $req)
    {
        $userId = currentAuthUserId();
        if (!$userId) {
            return response()->json(['ok' => false, 'message' => 'Not logged in'], 401);
        }

        $style = normalizeInputStyle($req->input('style'));
        Admin::where('id', $userId)->update([
            'InputStyle' => $style,
            'OptoInputStyle' => $style,
        ]);

        return response()->json(['ok' => true, 'style' => $style]);
    }

    function saveOptoInputStyle(Request $req)
    {
        // Kept for backwards compatibility; uses global InputStyle for all pages.
        return $this->saveInputStyle($req);
    }

    function getInputStyle()
    {
        return response()->json([
            'ok' => true,
            'style' => getUserInputStyle(),
        ]);
    }

    function getOptoInputStyle()
    {
        return response()->json([
            'ok' => true,
            'style' => getUserOptoInputStyle(),
        ]);
    }

    function changePassword()
    {
        authUser();
        $userId = currentAuthUserId();
        $user = Admin::select('id', 'Password')->find($userId);
        if (!$user) {
            return redirect('/' . projectUrl());
        }

        return view('/change-password', ['user' => $user]);
    }

    function updatePassword(Request $req)
    {
        $userId = currentAuthUserId();
        if (!$userId) {
            return 0;
        }

        $data = Admin::find($userId);
        if (!$data) {
            return 0;
        }

        if ($req->OldPassword == $req->PrevPass) {
            $data->Password = $req->AdminPassword;
            $data->save();

            return 1;
        }

        return 0;
    }
}
