<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // $request->user()：今ログインしているユーザーの情報を自動的に取得し、 'user' という名前でテンプレート側に渡す。（画面上に「こんにちは、〇〇さん！」と名前を表示したりできる）
        return view('dashboard', [
            'user' => $request->user(),
        ]);
    }
}
