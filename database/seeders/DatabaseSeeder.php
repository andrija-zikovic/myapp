<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\JobRequest;
use App\Models\Message;
use App\Models\Offer;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = [
            ['name' => 'Vodoinstalater', 'slug' => 'vodoinstalater', 'description' => 'Popravci i instalacija vodovodnih sustava', 'icon' => '🚿'],
            ['name' => 'Električar', 'slug' => 'elektricar', 'description' => 'Električne instalacije i popravci', 'icon' => '⚡'],
            ['name' => 'Građevinar', 'slug' => 'gradevinar', 'description' => 'Građevinski radovi, renovacije i adaptacije', 'icon' => '🏗️'],
            ['name' => 'Stolar', 'slug' => 'stolar', 'description' => 'Izrada i popravak namještaja i drvenih konstrukcija', 'icon' => '🪚'],
            ['name' => 'Soboslikar', 'slug' => 'soboslikar', 'description' => 'Ličenje, bojanje i dekoracija interijera', 'icon' => '🎨'],
            ['name' => 'Keramičar', 'slug' => 'keramicar', 'description' => 'Postavljanje keramičkih pločica i kamena', 'icon' => '🧱'],
            ['name' => 'Klima i grijanje', 'slug' => 'klima-grijanje', 'description' => 'Ugradnja i servis klima uređaja i sustava grijanja', 'icon' => '❄️'],
            ['name' => 'Bravar', 'slug' => 'bravar', 'description' => 'Metalni radovi, brave i ograde', 'icon' => '🔐'],
            ['name' => 'Krovopokrivač', 'slug' => 'krovopokrivac', 'description' => 'Popravci i izrada krovova', 'icon' => '🏠'],
            ['name' => 'Čišćenje', 'slug' => 'ciscenje', 'description' => 'Profesionalno čišćenje prostora', 'icon' => '🧹'],
            ['name' => 'Vrtlar', 'slug' => 'vrtlar', 'description' => 'Uređenje vrtova i zelenih površina', 'icon' => '🌿'],
            ['name' => 'Ostalo', 'slug' => 'ostalo', 'description' => 'Ostale obrtničke usluge', 'icon' => '🔧'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Demo customers
        $customer1 = User::create([
            'name' => 'Ana Horvat',
            'email' => 'ana@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '091 123 4567',
            'city' => 'Zagreb',
        ]);

        $customer2 = User::create([
            'name' => 'Marko Jurić',
            'email' => 'marko@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '092 234 5678',
            'city' => 'Split',
        ]);

        $customer3 = User::create([
            'name' => 'Ivana Petrović',
            'email' => 'ivana@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '098 345 6789',
            'city' => 'Rijeka',
        ]);

        // Demo tradespeople
        $tp1 = User::create([
            'name' => 'Ivan Kovačević',
            'email' => 'ivan@example.com',
            'password' => Hash::make('password'),
            'role' => 'tradesperson',
            'phone' => '091 555 1234',
            'city' => 'Zagreb',
            'bio' => 'Profesionalni vodoinstalater s 15 godina iskustva. Specijalizirani za popravke curenja, ugradnju sanitarija i renovaciju kupaonica.',
        ]);

        $tp2 = User::create([
            'name' => 'Petar Babić',
            'email' => 'petar@example.com',
            'password' => Hash::make('password'),
            'role' => 'tradesperson',
            'phone' => '092 555 2345',
            'city' => 'Zagreb',
            'bio' => 'Ovlašteni električar za sve vrste električnih instalacija. Radim s privatnim i poslovnim klijentima.',
        ]);

        $tp3 = User::create([
            'name' => 'Josip Novak',
            'email' => 'josip@example.com',
            'password' => Hash::make('password'),
            'role' => 'tradesperson',
            'phone' => '095 555 3456',
            'city' => 'Split',
            'bio' => 'Građevinar s iskustvom u renovacijama stanova i kuća. Kompletne adaptacije od A do Z.',
        ]);

        $tp4 = User::create([
            'name' => 'Tomislav Matić',
            'email' => 'tomislav@example.com',
            'password' => Hash::make('password'),
            'role' => 'tradesperson',
            'phone' => '091 555 4567',
            'city' => 'Rijeka',
            'bio' => 'Stolar s vlastitom radionicom. Izrada namještaja po mjeri, popravci i restauracija.',
        ]);

        $tp5 = User::create([
            'name' => 'Ante Knežević',
            'email' => 'ante@example.com',
            'password' => Hash::make('password'),
            'role' => 'tradesperson',
            'phone' => '092 555 5678',
            'city' => 'Zagreb',
            'bio' => 'Keramičar i soboslikar. Precizno postavljanje pločica i profesionalno ličenje.',
        ]);

        // Services
        Service::create(['user_id' => $tp1->id, 'category_id' => 1, 'title' => 'Popravak curenja vode', 'description' => 'Brza dijagnostika i popravak svih vrsta curenja vode u stanu ili kući.', 'price_from' => 30, 'price_to' => 100, 'price_type' => 'fixed']);
        Service::create(['user_id' => $tp1->id, 'category_id' => 1, 'title' => 'Ugradnja sanitarija', 'description' => 'Profesionalna ugradnja WC školjki, umivaonika, tuševa i kada.', 'price_from' => 50, 'price_to' => 200, 'price_type' => 'fixed']);
        Service::create(['user_id' => $tp1->id, 'category_id' => 1, 'title' => 'Renovacija kupaonice', 'description' => 'Kompletna renovacija kupaonice uključujući vodovodne radove.', 'price_from' => 500, 'price_to' => 3000, 'price_type' => 'fixed']);

        Service::create(['user_id' => $tp2->id, 'category_id' => 2, 'title' => 'Električne instalacije', 'description' => 'Ugradnja i popravak električnih instalacija za stanove i kuće.', 'price_from' => 25, 'price_type' => 'hourly']);
        Service::create(['user_id' => $tp2->id, 'category_id' => 2, 'title' => 'Ugradnja rasvjete', 'description' => 'Postavljanje svih vrsta rasvjete: lusteri, LED trake, reflektori.', 'price_from' => 20, 'price_to' => 80, 'price_type' => 'fixed']);

        Service::create(['user_id' => $tp3->id, 'category_id' => 3, 'title' => 'Renovacija stana', 'description' => 'Kompletna adaptacija stana uključujući rušenje, zidanje, žbukanje.', 'price_type' => 'negotiable']);
        Service::create(['user_id' => $tp3->id, 'category_id' => 3, 'title' => 'Izgradnja pregradnih zidova', 'description' => 'Izrada knauf i gips-kartonskih pregradnih zidova.', 'price_from' => 25, 'price_to' => 40, 'price_type' => 'fixed']);

        Service::create(['user_id' => $tp4->id, 'category_id' => 4, 'title' => 'Namještaj po mjeri', 'description' => 'Izrada kvalitetnog namještaja po vašim dimenzijama i željama.', 'price_type' => 'negotiable']);
        Service::create(['user_id' => $tp4->id, 'category_id' => 4, 'title' => 'Popravak namještaja', 'description' => 'Popravak i restauracija starog i oštećenog namještaja.', 'price_from' => 20, 'price_to' => 150, 'price_type' => 'fixed']);

        Service::create(['user_id' => $tp5->id, 'category_id' => 6, 'title' => 'Postavljanje keramičkih pločica', 'description' => 'Profesionalno postavljanje pločica u kupaoni, kuhinji i ostalim prostorima.', 'price_from' => 15, 'price_to' => 30, 'price_type' => 'fixed']);
        Service::create(['user_id' => $tp5->id, 'category_id' => 5, 'title' => 'Ličenje stanova', 'description' => 'Kompletno ličenje stanova i kuća s pripremom podloge.', 'price_from' => 3, 'price_to' => 8, 'price_type' => 'fixed']);

        // Job Requests
        $job1 = JobRequest::create([
            'user_id' => $customer1->id, 'category_id' => 1,
            'title' => 'Curi voda ispod sudopera', 'description' => 'Primijetila sam da curi voda ispod kuhinjskog sudopera. Čini se da je problem u cijevi ili sifonu. Molim hitnu intervenciju.',
            'budget' => 80, 'city' => 'Zagreb', 'address' => 'Ilica 50', 'urgency' => 'high', 'status' => 'open',
        ]);

        $job2 = JobRequest::create([
            'user_id' => $customer2->id, 'category_id' => 2,
            'title' => 'Ugradnja novih utičnica u dnevnom boravku', 'description' => 'Trebam ugraditi 4 nove utičnice u dnevnom boravku jer nemam dovoljno za sve uređaje. Molim ponudu s materijalom.',
            'budget' => 200, 'city' => 'Split', 'address' => 'Vukovarska 25', 'urgency' => 'medium', 'status' => 'open',
        ]);

        $job3 = JobRequest::create([
            'user_id' => $customer1->id, 'category_id' => 5,
            'title' => 'Ličenje dvosobnog stana', 'description' => 'Trebam ličenje kompletnog dvosobnog stana (cca 55m2). Zidovi su u dobrom stanju, samo treba osvježiti boju. Preferiram bijelu boju.',
            'budget' => 500, 'city' => 'Zagreb', 'urgency' => 'low', 'status' => 'open',
        ]);

        $job4 = JobRequest::create([
            'user_id' => $customer3->id, 'category_id' => 4,
            'title' => 'Izrada ugradbenog ormara', 'description' => 'Trebam ugradbeni ormar za spavaću sobu dimenzija 250x60x240cm. Sa kliznim vratima i unutarnjom organizacijom.',
            'budget' => 1500, 'city' => 'Rijeka', 'urgency' => 'low', 'status' => 'in_progress',
        ]);

        $job5 = JobRequest::create([
            'user_id' => $customer2->id, 'category_id' => 6,
            'title' => 'Zamjena pločica u kupaonici', 'description' => 'Kupaonica cca 6m2, trebam skinuti stare pločice i postaviti nove. Imam već kupljene pločice.',
            'budget' => 800, 'city' => 'Split', 'urgency' => 'medium', 'status' => 'completed',
        ]);

        // Offers
        Offer::create(['job_request_id' => $job1->id, 'user_id' => $tp1->id, 'price' => 60, 'message' => 'Mogu doći danas popodne pogledati problem. Najčešće je riječ o istrošenom sifonu koji se brzo zamijeni.', 'estimated_days' => 1, 'status' => 'pending']);
        Offer::create(['job_request_id' => $job2->id, 'user_id' => $tp2->id, 'price' => 180, 'message' => 'Mogu ugraditi 4 utičnice s materijalom. Koristim Schneider Electric opremu. Mogu doći idući tjedan.', 'estimated_days' => 1, 'status' => 'pending']);
        Offer::create(['job_request_id' => $job3->id, 'user_id' => $tp5->id, 'price' => 450, 'message' => 'Za 55m2 mogu ponuditi kompletno ličenje za 450€, uključujući materijal. Radim čisto i pedantno.', 'estimated_days' => 3, 'status' => 'pending']);

        $offer4 = Offer::create(['job_request_id' => $job4->id, 'user_id' => $tp4->id, 'price' => 1400, 'message' => 'Mogu izraditi ugradbeni ormar prema vašim specifikacijama. Koristim kvalitetan iveričan i Blum okove.', 'estimated_days' => 14, 'status' => 'accepted']);

        $offer5 = Offer::create(['job_request_id' => $job5->id, 'user_id' => $tp5->id, 'price' => 700, 'message' => 'Mogu skinuti stare i postaviti nove pločice. Imam sav potreban alat i materijal za fugiranje.', 'estimated_days' => 3, 'status' => 'accepted']);

        // Reviews
        Review::create(['reviewer_id' => $customer2->id, 'tradesperson_id' => $tp5->id, 'job_request_id' => $job5->id, 'rating' => 5, 'comment' => 'Odličan posao! Ante je bio točan, profesionalan i vrlo pedantan. Kupaonica izgleda fantastično. Preporučujem!']);
        Review::create(['reviewer_id' => $customer3->id, 'tradesperson_id' => $tp4->id, 'job_request_id' => null, 'rating' => 5, 'comment' => 'Tomislav je napravio prekrasan ormar. Kvaliteta materijala i izrade je izvanredna.']);
        Review::create(['reviewer_id' => $customer1->id, 'tradesperson_id' => $tp1->id, 'job_request_id' => null, 'rating' => 4, 'comment' => 'Ivan je brzo riješio problem s curenjem vode. Cijena korektna. Jedini minus je što je kasnio 15 minuta.']);
        Review::create(['reviewer_id' => $customer2->id, 'tradesperson_id' => $tp2->id, 'job_request_id' => null, 'rating' => 5, 'comment' => 'Petar je stručan i pouzdan električar. Sve je napravio prema propisima i ostavio čisto za sobom.']);
        Review::create(['reviewer_id' => $customer1->id, 'tradesperson_id' => $tp3->id, 'job_request_id' => null, 'rating' => 4, 'comment' => 'Josip je napravio odličnu renovaciju. Jako sam zadovoljna rezultatom, komunikacija je bila izvrsna.']);
        Review::create(['reviewer_id' => $customer3->id, 'tradesperson_id' => $tp1->id, 'job_request_id' => null, 'rating' => 5, 'comment' => 'Brz, efikasan i pouzdan. Ivan je zamijenio sav vodoinstalaterski materijal u kupaonici.']);
        Review::create(['reviewer_id' => $customer1->id, 'tradesperson_id' => $tp5->id, 'job_request_id' => null, 'rating' => 4, 'comment' => 'Ante je napravio super posao s ličenjem. Čisto i uredno, boja jednoliko nanesena.']);

        // Demo conversations
        $conv1 = Conversation::create(['user_one_id' => min($customer1->id, $tp1->id), 'user_two_id' => max($customer1->id, $tp1->id), 'job_request_id' => $job1->id]);
        Message::create(['conversation_id' => $conv1->id, 'sender_id' => $customer1->id, 'body' => 'Dobar dan! Vidim da imate iskustva s popravkom curenja. Možete li doći pogledati sutra?', 'created_at' => now()->subHours(5)]);
        Message::create(['conversation_id' => $conv1->id, 'sender_id' => $tp1->id, 'body' => 'Dobar dan! Naravno, mogu doći sutra između 10 i 12h. Odgovara li vam to?', 'created_at' => now()->subHours(4)]);
        Message::create(['conversation_id' => $conv1->id, 'sender_id' => $customer1->id, 'body' => 'Savršeno! Adresa je Ilica 50, 3. kat. Vidimo se sutra!', 'created_at' => now()->subHours(3)]);
    }
}
