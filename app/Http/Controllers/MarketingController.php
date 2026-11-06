<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function landing(Request $request): View
    {
        return view('pages.landing', [
            'page' => 'landing',
            'title' => 'Контроль качества звонков контакт-центра — Ovozmind AI',
            'description' => 'Оценка звонков по стандартам вашей компании, аналитика причин обращений и отчёты по операторам. Распознавание русской и узбекской речи.',
            'submissionToken' => Crypt::encryptString(json_encode([
                'id' => (string) Str::uuid(),
                'session' => hash('sha256', $request->session()->token()),
                'issued_at' => now()->timestamp,
            ])),
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', ['page' => 'privacy', 'title' => 'Политика конфиденциальности — Ovozmind AI', 'description' => 'Как обрабатываются данные из формы заявки Ovozmind AI.']);
    }

    public function terms(): View
    {
        return view('pages.terms', ['page' => 'terms', 'title' => 'Условия использования — Ovozmind AI', 'description' => 'Условия использования информационного сайта Ovozmind AI.']);
    }
}
