<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Soirée Jazz & Blues',
                'description' => "Une soirée envoûtante au cœur du jazz et du blues avec les meilleurs artistes de la scène locale.\n\nAu programme : trois groupes en live, un bar cocktails et une ambiance feutrée dans un cadre intimiste.\n\nLes places sont limitées — réservez tôt pour ne pas manquer cet événement exceptionnel.",
                'venue' => 'Le Café des Arts, Paris 11e',
                'date' => now()->addDays(14)->setTime(20, 30),
                'price_cents' => 2500,
                'total_seats' => 120,
                'available_seats' => 80,
                'image_url' => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?w=800&q=80',
            ],
            [
                'title' => 'Conférence Tech & IA 2026',
                'description' => "Rejoignez les leaders de l'intelligence artificielle et de la tech pour une journée de conférences, d'ateliers et de networking.\n\nIntervenants de renom, démos en live et discussions autour des enjeux de l'IA générative, de la robotique et de l'avenir du travail.\n\nInclus : accès à toutes les sessions, déjeuner et cocktail de clôture.",
                'venue' => 'Palais des Congrès, Paris 17e',
                'date' => now()->addDays(30)->setTime(9, 0),
                'price_cents' => 8900,
                'total_seats' => 500,
                'available_seats' => 243,
                'image_url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80',
            ],
            [
                'title' => 'Festival Électro — Open Air',
                'description' => "Le festival électro de l'été est de retour ! Une nuit en plein air avec 4 scènes, 12 DJs internationaux et une production son et lumière spectaculaire.\n\nPorschée : ouverture des portes à 18h, fin à 6h du matin.\n\nBillets early bird à prix réduit — offre limitée.",
                'venue' => 'Parc de la Villette, Paris 19e',
                'date' => now()->addDays(45)->setTime(18, 0),
                'price_cents' => 3500,
                'total_seats' => 2000,
                'available_seats' => 1150,
                'image_url' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&q=80',
            ],
            [
                'title' => 'Atelier Cuisine Gastronomique',
                'description' => "Apprenez les secrets de la cuisine gastronomique avec notre chef étoilé lors d'un atelier convivial de 3 heures.\n\nDégustation et repas inclus en fin de session. Tablier et ustensiles fournis.\n\nLimité à 12 participants pour une expérience personnalisée.",
                'venue' => 'École Ferrandi, Paris 6e',
                'date' => now()->addDays(7)->setTime(14, 0),
                'price_cents' => 12000,
                'total_seats' => 12,
                'available_seats' => 4,
                'image_url' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800&q=80',
            ],
        ];

        foreach ($events as $data) {
            $data['slug'] = Str::slug($data['title']);
            Event::create($data);
        }
    }
}
