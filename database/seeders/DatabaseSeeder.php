<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Category;
use App\Models\ProviderProfile;
use App\Models\Quotation;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@helpdesk.test'], [
            'name' => 'Help Desk Admin',
            'password' => 'password',
            'role' => 'admin',
            'location' => 'Sangamner',
        ]);

        $customer = User::firstOrCreate(['email' => 'customer@helpdesk.test'], [
            'name' => 'Rahul Customer',
            'password' => 'password',
            'role' => 'customer',
            'location' => 'Sangamner',
        ]);

        $provider = User::firstOrCreate(['email' => 'provider@helpdesk.test'], [
            'name' => 'Amit Sharma',
            'password' => 'password',
            'role' => 'provider',
            'location' => 'Sangamner',
        ]);
        ProviderProfile::updateOrCreate(['user_id' => $provider->id], [
            'bio' => 'Experienced local professional providing reliable home services.',
            'skills' => 'Plumbing, repairs, electrical work',
            'experience_years' => 8,
            'service_area' => 'Sangamner and nearby areas',
            'starting_price' => 499,
            'is_verified' => true,
            'verification_status' => 'approved',
            'is_available' => true,
        ]);

        $secondProvider = User::firstOrCreate(['email' => 'provider2@helpdesk.test'], [
            'name' => 'Neha Patil',
            'password' => 'password',
            'role' => 'provider',
            'location' => 'Sangamner',
        ]);
        ProviderProfile::updateOrCreate(['user_id' => $secondProvider->id], [
            'bio' => 'Local home maintenance specialist with a focus on safe electrical work.',
            'skills' => 'Electrical repairs, home maintenance',
            'experience_years' => 5,
            'service_area' => 'Sangamner and nearby areas',
            'starting_price' => 399,
            'is_verified' => true,
            'verification_status' => 'approved',
            'is_available' => true,
        ]);

        $categoryData = [
            ['Plumbing', 'Droplet', 'Pipe repairs and fittings'],
            ['Electrician', 'Zap', 'Electrical repairs and installations'],
            ['Home Cleaning', 'Sparkles', 'Deep and regular home cleaning'],
            ['Healthcare Assistance', 'HeartPulse', 'Medical and personal support'],
            ['Patient Care', 'Stethoscope', 'Compassionate patient assistance'],
            ['Caretaker', 'HandHeart', 'Trusted in-home care'],
            ['Transportation', 'Car', 'Local travel and parcel help'],
            ['Cooking Services', 'CookingPot', 'Daily and event cooking'],
            ['Home Shifting', 'Truck', 'Packing and relocation'],
            ['Repair and Maintenance', 'Wrench', 'All general repairs'],
            ['Daily Helpers', 'Users', 'Reliable everyday assistance'],
            ['Other Custom Services', 'Ellipsis', 'Post any custom requirement'],
        ];

        foreach ($categoryData as [$name, $icon, $description]) {
            $slug = Str::slug($name);
            $category = Category::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'icon' => $icon,
                'is_active' => true,
            ]);
            Service::firstOrCreate(['slug' => $slug.'-service'], [
                'category_id' => $category->id,
                'provider_id' => $provider->id,
                'title' => $name,
                'slug' => $slug.'-service',
                'description' => $description.'. Available across Sangamner with transparent pricing.',
                'starting_price' => match ($name) {
                    'Plumbing' => 499,
                    'Electrician' => 399,
                    'Home Cleaning' => 799,
                    'Patient Care', 'Caretaker' => 999,
                    default => 599,
                },
                'location' => 'Sangamner, Maharashtra',
                'is_active' => true,
            ]);
        }

        $plumbing = Category::where('slug', 'plumbing')->firstOrFail();
        $electrician = Category::where('slug', 'electrician')->firstOrFail();

        $openRequest = ServiceRequest::firstOrCreate(['request_number' => 'REQ-DEMO-PLUMBING'], [
            'customer_id' => $customer->id,
            'category_id' => $plumbing->id,
            'title' => 'Fix a leaking kitchen tap',
            'description' => 'The kitchen tap has been leaking since yesterday. Please inspect and repair it.',
            'location' => 'Sangamner, Maharashtra',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time' => '10:00',
            'budget_min' => 400,
            'budget_max' => 1000,
            'urgency' => 'normal',
            'contact_phone' => $customer->phone,
            'status' => 'quoted',
        ]);

        Quotation::firstOrCreate(
            ['service_request_id' => $openRequest->id, 'provider_id' => $provider->id],
            ['quoted_price' => 650, 'estimated_completion' => 'About 1 hour', 'details' => 'Includes tap inspection and standard replacement parts.', 'message' => 'I can visit this week.', 'status' => 'pending']
        );
        Quotation::firstOrCreate(
            ['service_request_id' => $openRequest->id, 'provider_id' => $secondProvider->id],
            ['quoted_price' => 750, 'estimated_completion' => '1–2 hours', 'details' => 'I will inspect the fitting and confirm before replacing parts.', 'message' => 'Available in Sangamner.', 'status' => 'pending']
        );

        $demoJobs = [
            [
                'request_number' => 'REQ-DEMO-CLEANING',
                'category_slug' => 'home-cleaning',
                'title' => 'Deep clean a two-bedroom home',
                'description' => 'Looking for a thorough cleaning of the kitchen, bathrooms, and living areas.',
                'preferred_date' => now()->addDays(2)->toDateString(),
                'preferred_time' => '09:00',
                'budget_min' => 900,
                'budget_max' => 1800,
            ],
            [
                'request_number' => 'REQ-DEMO-FAN-INSTALLATION',
                'category_slug' => 'electrician',
                'title' => 'Install two ceiling fans',
                'description' => 'Install two ceiling fans and check that the wiring is safe.',
                'preferred_date' => now()->addDays(3)->toDateString(),
                'preferred_time' => '11:00',
                'budget_min' => 600,
                'budget_max' => 1200,
            ],
            [
                'request_number' => 'REQ-DEMO-LOCAL-MOVE',
                'category_slug' => 'transportation',
                'title' => 'Move a wardrobe across Sangamner',
                'description' => 'Need help transporting one wardrobe safely to a nearby address.',
                'preferred_date' => now()->addDays(4)->toDateString(),
                'preferred_time' => '13:00',
                'budget_min' => 1000,
                'budget_max' => 2500,
            ],
        ];

        foreach ($demoJobs as $demoJob) {
            $category = Category::where('slug', $demoJob['category_slug'])->firstOrFail();
            ServiceRequest::firstOrCreate(
                ['request_number' => $demoJob['request_number']],
                [
                    'customer_id' => $customer->id,
                    'category_id' => $category->id,
                    'title' => $demoJob['title'],
                    'description' => $demoJob['description'],
                    'location' => 'Sangamner, Maharashtra',
                    'preferred_date' => $demoJob['preferred_date'],
                    'preferred_time' => $demoJob['preferred_time'],
                    'budget_min' => $demoJob['budget_min'],
                    'budget_max' => $demoJob['budget_max'],
                    'urgency' => 'normal',
                    'contact_phone' => $customer->phone,
                    'status' => 'open',
                ]
            );
        }

        $bookedRequest = ServiceRequest::firstOrCreate(['request_number' => 'REQ-DEMO-ELECTRIC'], [
            'customer_id' => $customer->id,
            'category_id' => $electrician->id,
            'title' => 'Repair two faulty switches',
            'description' => 'Two wall switches are not working. Please check the wiring and repair safely.',
            'location' => 'Sangamner, Maharashtra',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time' => '14:00',
            'budget_min' => 500,
            'budget_max' => 1500,
            'urgency' => 'normal',
            'contact_phone' => $customer->phone,
            'status' => 'assigned',
        ]);
        $acceptedQuote = Quotation::firstOrCreate(
            ['service_request_id' => $bookedRequest->id, 'provider_id' => $secondProvider->id],
            ['quoted_price' => 900, 'estimated_completion' => 'About 90 minutes', 'details' => 'Includes safety check and switch replacement if needed.', 'message' => 'I will bring standard replacement switches.', 'status' => 'accepted']
        );
        $acceptedQuote->update(['status' => 'accepted']);
        $booking = Booking::firstOrCreate(['service_request_id' => $bookedRequest->id], [
            'booking_number' => 'BK-DEMO-ELECTRIC',
            'customer_id' => $customer->id,
            'provider_id' => $secondProvider->id,
            'quotation_id' => $acceptedQuote->id,
            'status' => 'confirmed',
            'scheduled_at' => now()->addDays(3)->setTime(14, 0),
            'amount' => $acceptedQuote->quoted_price,
        ]);
        BookingStatusHistory::firstOrCreate(
            ['booking_id' => $booking->id, 'to_status' => 'confirmed'],
            ['from_status' => 'pending', 'changed_by' => $customer->id, 'note' => 'Demo booking created from accepted quotation.']
        );

        $plumbingBookedRequest = ServiceRequest::firstOrCreate(['request_number' => 'REQ-DEMO-PLUMBING-BOOKED'], [
            'customer_id' => $customer->id,
            'category_id' => $plumbing->id,
            'title' => 'Repair a bathroom pipe leak',
            'description' => 'A bathroom pipe is leaking and needs inspection and repair.',
            'location' => 'Sangamner, Maharashtra',
            'preferred_date' => now()->addDays(4)->toDateString(),
            'preferred_time' => '11:00',
            'budget_min' => 500,
            'budget_max' => 1200,
            'urgency' => 'normal',
            'contact_phone' => $customer->phone,
            'status' => 'assigned',
        ]);
        $plumbingQuote = Quotation::firstOrCreate(
            ['service_request_id' => $plumbingBookedRequest->id, 'provider_id' => $provider->id],
            ['quoted_price' => 850, 'estimated_completion' => 'About 1 hour', 'details' => 'Includes pipe inspection and a standard repair.', 'message' => 'I can visit this week.', 'status' => 'accepted']
        );
        $plumbingBooking = Booking::firstOrCreate(['service_request_id' => $plumbingBookedRequest->id], [
            'booking_number' => 'BK-DEMO-PLUMBING',
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'quotation_id' => $plumbingQuote->id,
            'status' => 'confirmed',
            'scheduled_at' => now()->addDays(4)->setTime(11, 0),
            'amount' => $plumbingQuote->quoted_price,
        ]);
        BookingStatusHistory::firstOrCreate(
            ['booking_id' => $plumbingBooking->id, 'to_status' => 'confirmed'],
            ['from_status' => 'pending', 'changed_by' => $customer->id, 'note' => 'Demo booking created from an accepted quotation.']
        );

        SupportTicket::firstOrCreate(['ticket_number' => 'TKT-DEMO-001'], [
            'user_id' => $customer->id,
            'subject' => 'How do I track my booking?',
            'category' => 'booking',
            'description' => 'I would like to know where to see updates for an upcoming service.',
            'priority' => 'normal',
            'status' => 'open',
        ]);
    }
}
