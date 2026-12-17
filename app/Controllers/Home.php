<?php

namespace App\Controllers;

use App\Models\KarcisModel;

class Home extends BaseController
{
    public function index(): string
    {
        if (! session('isLoggedIn')) {
            return view('home/index', ['title' => 'Sistem Karcis Parkir']);
        }

        $model = new KarcisModel();
        $today = date('Y-m-d');

        return view('home/dashboard', [
            'title' => 'Ringkasan parkir',
            'activeCount' => $model->where('status', 'masuk')->countAllResults(),
            'todayCount' => $model->where('waktu_masuk >=', $today . ' 00:00:00')
                ->where('waktu_masuk <', date('Y-m-d', strtotime($today . ' +1 day')) . ' 00:00:00')
                ->countAllResults(),
            'todayRevenue' => $model->selectSum('biaya')
                ->where('status', 'keluar')
                ->where('waktu_keluar >=', $today . ' 00:00:00')
                ->where('waktu_keluar <', date('Y-m-d', strtotime($today . ' +1 day')) . ' 00:00:00')
                ->first()['biaya'] ?? 0,
        ]);
    }

    public function about(): string
    {
        return view('home/about', ['title' => 'Tentang aplikasi']);
    }
}
