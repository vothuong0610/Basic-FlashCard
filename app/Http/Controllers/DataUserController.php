<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\data_user as DataUser;
use Illuminate\Support\Facades\Session;
class DataUserController extends Controller
{
    public function saveDataUser(Request $request){
        $day = $request->input('day');
    $month = $request->input('month');
    $year = $request->input('year');

    // Kiểm tra có nhập đủ không
    if (empty($day) || empty($month) || empty($year)) {
        return back()->with('error', 'Vui lòng nhập đầy đủ ngày, tháng, năm sinh.');
    }

    // Định dạng lại ngày theo chuẩn MySQL
    $formattedDate = sprintf('%04d-%02d-%02d', $year, $month, $day);

        $dataUser = new DataUser();
        $dataUser->date = $formattedDate;
        $dataUser->english_level = $request->input('english_level');

        // lấy chuỗi từ form
        $reasonsString = $request->input('reasons');
        $dataUser->reason = $reasonsString; // Lưu chuỗi nguyên bản nếu cần
        $dataUser->reason = $request->input('reasons');
        $dataUser->time_per_day = $request->input('time_study');
        $idUser = Session::get('loginUser.user_id');
        $dataUser->user_id = $idUser;
        $dataUser->save();

        return redirect()->route('home-master')->with('success', 'Data user saved successfully!');
    }
    public function signin(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        // Kiểm tra user đã điền thông tin chưa
        $hasData = \App\Models\data_user::where('user_id', $user->user_id)->exists();

        if (!$hasData) {
            // Nếu chưa có dữ liệu -> chuyển đến form nhập thông tin
            return redirect()->route('form.datauser');
        }

        // Nếu đã có dữ liệu -> chuyển về trang chính
        return redirect()->route('home-master');
    }

    return back()->with('error', 'Email hoặc mật khẩu không đúng.');
}

}