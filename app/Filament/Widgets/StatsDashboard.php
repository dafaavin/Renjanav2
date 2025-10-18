<?php

namespace App\Filament\Widgets;

use App\Models\Ad;
use App\Models\Campaign;
use App\Models\Career;
use App\Models\Collaboration;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Shop;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsDashboard extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $countAd = Ad::count();
        $countCampaign = Campaign::count();
        $countCareers = Career::count();
        $countCollaborations = Collaboration::count();
        $countContacts = Contact::count();
        $countFaqs = Faq::count();
        $countProductCategories = ProductCategory::count();
        $countProduct = Product::count();
        $countShops = Shop::count();
        $countTestimonials = Testimonial::count();

        return [
            Stat::make('Jumlah Ads', $countAd),
            Stat::make('Jumlah Campaign', $countCampaign),
            Stat::make('Jumlah Careers', $countCareers),
            Stat::make('Jumlah Collaborations', $countCollaborations ),
            Stat::make('Jumlah Contacts', $countContacts),
            Stat::make('Jumlah Faqs', $countFaqs),
            Stat::make('Jumlah Product Categories', $countProductCategories),
            Stat::make('Jumlah Product', $countProduct),
            Stat::make('Jumlah Shops', $countShops),
            Stat::make('Jumlah Testimonials', $countTestimonials),
        ];
    }
}
