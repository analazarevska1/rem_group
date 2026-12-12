<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Mail\NewInquiry;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(InquiryRequest $request)
    {
        $inquiry = Inquiry::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'service'  => $request->service,
            'property' => $request->property,
            'message'  => $request->message,
            'locale'   => app()->getLocale(),
        ]);

        try {
            Mail::to('info@rem.mk')->send(new NewInquiry($inquiry));
        } catch (\Throwable) {
            // Mail failure must not break the submission
        }

        return redirect()
            ->route('contact', ['locale' => app()->getLocale()])
            ->with('success', true);
    }

    public function properties()
    {
        $properties = $this->propertyList();
        return view('pages.properties', compact('properties'));
    }

    public function invest()
    {
        return $this->placeholder('invest');
    }

    private function placeholder(string $page)
    {
        return view('pages.placeholder', ['page' => $page]);
    }

    private function propertyList(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'centar-two-bed',
                'type' => 'rent',
                'city' => 'Skopje',
                'bedrooms' => 2,
                'size' => 72,
                'price' => 450,
                'title_en' => 'Two-bedroom apartment, Centar',
                'title_mk' => 'Двособен стан, Центар',
                'desc_en' => 'Quiet street off Makedonia Square, fully furnished, managed by REM.',
                'desc_mk' => 'Тивка улица до плоштад Македонија, целосно опремен, под управување на REM.',
                'image' => null,
            ],
            [
                'id' => 2,
                'slug' => 'karpos-studio',
                'type' => 'short',
                'city' => 'Skopje',
                'bedrooms' => 0,
                'size' => 38,
                'price' => 55,
                'title_en' => 'Studio apartment, Karpoš',
                'title_mk' => 'Гарсоњера, Карпош',
                'desc_en' => 'Compact, well-designed studio a short walk from the city centre.',
                'desc_mk' => 'Компактна, добро дизајнирана гарсоњера на кратко растојание од центарот.',
                'image' => null,
            ],
            [
                'id' => 3,
                'slug' => 'aerodrom-three-bed',
                'type' => 'buy',
                'city' => 'Skopje',
                'bedrooms' => 3,
                'size' => 98,
                'price' => 125000,
                'title_en' => 'Three-bedroom apartment for sale, Aerodrom',
                'title_mk' => 'Трособен стан на продажба, Аеродром',
                'desc_en' => 'Recently renovated, new kitchen, two bathrooms. Ready to move in.',
                'desc_mk' => 'Неодамна реновиран, нова кујна, две бањи. Подготвен за вселување.',
                'image' => null,
            ],
            [
                'id' => 4,
                'slug' => 'vodno-two-bed-short',
                'type' => 'short',
                'city' => 'Skopje',
                'bedrooms' => 2,
                'size' => 65,
                'price' => 80,
                'title_en' => 'Two-bedroom apartment near Vodno',
                'title_mk' => 'Двособен стан близу Водно',
                'desc_en' => 'Mountain views, terrace, managed by REM. Available for short stays.',
                'desc_mk' => 'Поглед на планината, тераса, под управување на REM. Достапно за краток престој.',
                'image' => null,
            ],
            [
                'id' => 5,
                'slug' => 'centar-commercial',
                'type' => 'rent',
                'city' => 'Skopje',
                'bedrooms' => 0,
                'size' => 54,
                'price' => 600,
                'title_en' => 'Commercial space, Centar',
                'title_mk' => 'Деловен простор, Центар',
                'desc_en' => 'Ground-floor retail or office space on a main pedestrian street.',
                'desc_mk' => 'Деловен простор во приземје на главна пешачка улица.',
                'image' => null,
            ],
            [
                'id' => 6,
                'slug' => 'kisela-voda-plot',
                'type' => 'buy',
                'city' => 'Skopje',
                'bedrooms' => 0,
                'size' => 420,
                'price' => 68000,
                'title_en' => 'Building plot, Kisela Voda',
                'title_mk' => 'Градежен плац, Кисела Вода',
                'desc_en' => 'Urban building plot with approved plans for a four-storey residential building.',
                'desc_mk' => 'Градежен плац со одобрени планови за четирикатна станбена зграда.',
                'image' => null,
            ],
        ];
    }
}
