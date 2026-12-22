<?php

namespace Database\Seeders;

use App\Enums\ComicStatus;
use App\Enums\UserRole;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Comic;
use App\Models\Comment;
use App\Models\CommunityPost;
use App\Models\Follow;
use App\Models\Genre;
use App\Models\Like;
use App\Models\PostComment;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    /**
     * @var array<string, array{title: string, category: string, genres: array<int, string>, creator: int, synopsis: string, palette: array<int, string>, motif: string, status: ComicStatus}>
     */
    private array $comics = [
        [
            'title' => 'Langit Kota',
            'category' => 'Fantasi',
            'genres' => ['Fantasi', 'Misteri', 'Drama'],
            'creator' => 0,
            'synopsis' => 'Alya bisa melihat bayangan makhluk langit yang hidup di atas gedung-gedung Jakarta. Ketika satu bayangan jatuh ke dunia manusia, ia harus memilih antara menyembunyikan rahasianya atau menyelamatkan kota yang selama ini mengabaikannya.',
            'palette' => ['#4c1d95', '#db2777', '#22d3ee'],
            'motif' => 'city',
            'status' => ComicStatus::Ongoing,
        ],
        [
            'title' => 'Pedang Senja',
            'category' => 'Aksi',
            'genres' => ['Aksi', 'Petualangan', 'Sejarah'],
            'creator' => 1,
            'synopsis' => 'Di ujung kerajaan yang tenggelam dalam perang, seorang pandai besi muda menemukan pedang yang hanya bisa diangkat oleh orang yang hatinya belum pernah membunuh. Perjalanannya menuju medan perang mengubah takdir seluruh nusantara.',
            'palette' => ['#7c2d12', '#f59e0b', '#be123c'],
            'motif' => 'sword',
            'status' => ComicStatus::Ongoing,
        ],
        [
            'title' => 'Hantu Perpustakaan',
            'category' => 'Horor',
            'genres' => ['Horor', 'Misteri', 'Thriller'],
            'creator' => 2,
            'synopsis' => 'Setiap tengah malam, rak paling belakang perpustakaan kampus berbunyi sendiri. Mahasiswa baru yang penasaran menemukan buku catatan yang menuliskan kematian pembacanya tujuh hari kemudian.',
            'palette' => ['#1e1b4b', '#6d28d9', '#a3e635'],
            'motif' => 'library',
            'status' => ComicStatus::Completed,
        ],
        [
            'title' => 'Cinta di Ujung Waktu',
            'category' => 'Romantis',
            'genres' => ['Romansa', 'Sci-Fi', 'Drama'],
            'creator' => 0,
            'synopsis' => 'Sebuah jam tua di pasar loak membawa Dira bertemu Ardan, pemuda dari tahun 1998. Dua puluh tahun memisahkan mereka, tetapi setiap detik yang mereka habiskan bersama membuat garis waktu semakin rapuh.',
            'palette' => ['#831843', '#f472b6', '#818cf8'],
            'motif' => 'clock',
            'status' => ComicStatus::Ongoing,
        ],
        [
            'title' => 'Nusantara: Api Timur',
            'category' => 'Petualangan',
            'genres' => ['Petualangan', 'Fantasi', 'Aksi'],
            'creator' => 1,
            'synopsis' => 'Ratu tanpa kerajaan berlayar mencari tujuh api purba yang tersegel di kepulauan timur. Setiap api memberinya kekuatan, tetapi juga membangunkan sesuatu yang jauh lebih tua dari manusia.',
            'palette' => ['#3b0764', '#f97316', '#facc15'],
            'motif' => 'volcano',
            'status' => ComicStatus::Ongoing,
        ],
        [
            'title' => 'Sekolah Sihir Malam',
            'category' => 'Fantasi',
            'genres' => ['Fantasi', 'Komedi', 'Slice of Life'],
            'creator' => 2,
            'synopsis' => 'Akademi Bulan Sabit hanya menerima siswa yang bayangannya bisa berbicara. Nayla, satu-satunya siswa yang bayangannya justru pemalu, harus bertahan di sekolah sihir paling aneh di dunia.',
            'palette' => ['#312e81', '#c026d3', '#fbbf24'],
            'motif' => 'moon',
            'status' => ComicStatus::Ongoing,
        ],
    ];

    /**
     * @var array<int, string>
     */
    private array $dialogue = [
        'Kamu melihatnya juga, kan?',
        'Jangan bilang aku sendirian di sini.',
        'Kita tidak punya banyak waktu.',
        'Kota ini menyimpan terlalu banyak rahasia.',
        'Aku sudah janji akan kembali.',
        'Kalau bukan kita, lalu siapa?',
        'Kau yakin ini jalan yang benar?',
        'Lihat ke atas. Langit sedang terbuka.',
        'Suara itu... datang dari rak paling belakang.',
        'Aku tidak takut. Aku cuma belum siap.',
        'Satu langkah lagi, dan semuanya berubah.',
        'Kita akan menulis akhir cerita ini sendiri.',
    ];

    public function run(): void
    {
        Storage::disk('public')->makeDirectory('comics/covers');
        Storage::disk('public')->makeDirectory('comics/pages');

        $admin = User::updateOrCreate(
            ['email' => 'admin@komikkita.test'],
            [
                'name' => 'Admin KomikKita',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'bio' => 'Menjaga komunitas KomikKita tetap aman dan menyenangkan.',
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $creators = collect([
            ['name' => 'Rani Prameswari', 'username' => 'raniprames', 'email' => 'rani@komikkita.test', 'bio' => 'Ilustrator urban fantasy. Suka hujan, neon, dan cerita yang tidak selesai.'],
            ['name' => 'Bagas Adhitama', 'username' => 'bagasadh', 'email' => 'bagas@komikkita.test', 'bio' => 'Pembuat komik aksi dan sejarah nusantara. Menulis dengan tinta, menyelesaikan dengan kopi.'],
            ['name' => 'Sinta Larasati', 'username' => 'sintalaras', 'email' => 'sinta@komikkita.test', 'bio' => 'Komikus horor dan fantasi ringan. Percaya bahwa cerita terbaik dimulai dari rasa penasaran.'],
        ])->map(fn (array $creator): User => User::updateOrCreate(
            ['email' => $creator['email']],
            [
                'name' => $creator['name'],
                'username' => $creator['username'],
                'password' => Hash::make('password'),
                'role' => UserRole::Creator,
                'bio' => $creator['bio'],
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        ))->values();

        $readers = collect([
            ['name' => 'Alya Safira', 'username' => 'alyasafira'],
            ['name' => 'Dimas Prakoso', 'username' => 'dimasprak'],
            ['name' => 'Nadia Putri', 'username' => 'nadiaputri'],
            ['name' => 'Raka Wijaya', 'username' => 'rakawijaya'],
            ['name' => 'Maya Anggraini', 'username' => 'mayaanggraini'],
        ])->map(fn (array $reader): User => User::updateOrCreate(
            ['username' => $reader['username']],
            [
                'name' => $reader['name'],
                'email' => $reader['username'].'@komikkita.test',
                'password' => Hash::make('password'),
                'role' => UserRole::Reader,
                'bio' => 'Pembaca setia komik lokal.',
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        ))->values();

        User::factory()->count(4)->create();
        User::factory()->count(3)->creator()->create();

        $categories = collect(['Fantasi', 'Aksi', 'Horor', 'Romantis', 'Petualangan', 'Kehidupan'])
            ->unique()
            ->values()
            ->mapWithKeys(function (string $name, int $index): array {
                $colors = ['#8b5cf6', '#f43f5e', '#22d3ee', '#ec4899', '#f59e0b', '#10b981'];

                $category = Category::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'name' => $name,
                        'description' => 'Kumpulan komik '.Str::lower($name).' pilihan komunitas.',
                        'color' => $colors[$index % count($colors)],
                        'is_active' => true,
                    ],
                );

                return [$name => $category];
            });

        $genres = collect(['Fantasi', 'Romansa', 'Horor', 'Misteri', 'Aksi', 'Petualangan', 'Komedi', 'Drama', 'Slice of Life', 'Sci-Fi', 'Sejarah', 'Thriller'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Genre::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]),
            ]);

        $createdComics = collect();

        foreach ($this->comics as $index => $data) {
            $slug = Str::slug($data['title']);
            $creator = $creators[$data['creator']];
            $coverPath = "comics/covers/{$slug}.svg";

            Storage::disk('public')->put($coverPath, $this->coverSvg($data, $creator->name));

            $comic = Comic::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $creator->id,
                    'category_id' => $categories[$data['category']]->id,
                    'title' => $data['title'],
                    'synopsis' => $data['synopsis'],
                    'cover_path' => $coverPath,
                    'status' => $data['status'],
                    'is_published' => true,
                    'views_count' => fake()->numberBetween(2400, 28000),
                    'published_at' => now()->subDays(60 - ($index * 8)),
                ],
            );

            $comic->genres()->sync(
                collect($data['genres'])->map(fn (string $genre): int => $genres[$genre]->id)->all(),
            );

            foreach (range(1, 3) as $chapterNumber) {
                $chapter = Chapter::updateOrCreate(
                    ['comic_id' => $comic->id, 'number' => $chapterNumber],
                    [
                        'title' => $chapterNumber === 1 ? 'Awal yang Tenang' : ($chapterNumber === 2 ? 'Bayangan Bergerak' : 'Titik Balik'),
                        'is_published' => true,
                        'published_at' => now()->subDays(45 - ($index * 5) - ($chapterNumber * 3)),
                    ],
                );

                foreach (range(1, 4) as $pageNumber) {
                    $pagePath = "comics/pages/{$slug}-{$chapterNumber}-{$pageNumber}.svg";
                    Storage::disk('public')->put($pagePath, $this->pageSvg($data, $chapterNumber, $pageNumber));

                    $chapter->pages()->updateOrCreate(
                        ['page_number' => $pageNumber],
                        ['image_path' => $pagePath],
                    );
                }
            }

            $createdComics->push($comic);
        }

        foreach ($createdComics as $comic) {
            $chapter = $comic->chapters()->first();

            foreach ($readers->random(4) as $reader) {
                Like::firstOrCreate([
                    'user_id' => $reader->id,
                    'likeable_type' => 'comic',
                    'likeable_id' => $comic->id,
                ]);

                if (fake()->boolean(60)) {
                    Bookmark::firstOrCreate(['user_id' => $reader->id, 'comic_id' => $comic->id]);
                }

                ReadingHistory::updateOrCreate(
                    ['user_id' => $reader->id, 'comic_id' => $comic->id],
                    ['chapter_id' => $chapter?->id, 'last_page' => fake()->numberBetween(1, 4)],
                );
            }

            if ($chapter) {
                $rootComment = Comment::create([
                    'user_id' => $readers->random()->id,
                    'comic_id' => $comic->id,
                    'chapter_id' => $chapter->id,
                    'body' => fake()->randomElement([
                        'Gambar dan alurnya keren! Penasaran sama chapter berikutnya.',
                        'Panel terakhir bikin merinding. Lanjut terus ya!',
                        'Konsep ceritanya segar, jarang ketemu komik lokal seperti ini.',
                        'Warnanya cantik banget, nyaman dibaca di malam hari.',
                    ]),
                ]);

                Comment::create([
                    'user_id' => $comic->user_id,
                    'comic_id' => $comic->id,
                    'chapter_id' => $chapter->id,
                    'parent_id' => $rootComment->id,
                    'body' => 'Terima kasih sudah membaca! Chapter baru sedang digarap.',
                ]);

                Comment::create([
                    'user_id' => $readers->random()->id,
                    'comic_id' => $comic->id,
                    'chapter_id' => $chapter->id,
                    'body' => 'Aku ikut vote komik ini masuk rekomendasi minggu ini.',
                ]);
            }
        }

        $posts = collect([
            ['body' => 'Baru selesai baca Langit Kota sampai chapter terakhir. Ada yang punya rekomendasi komik urban fantasy lain?', 'user' => $readers[0], 'comic' => $createdComics[0]],
            ['body' => 'Sedang menyiapkan chapter baru Pedang Senja. Kali ini latarnya pindah ke pesisir timur. Doakan lancar!', 'user' => $creators[1], 'comic' => $createdComics[1]],
            ['body' => 'Membaca Hantu Perpustakaan sendirian di kos jam dua pagi adalah keputusan terburuk minggu ini. 10/10.', 'user' => $readers[1], 'comic' => $createdComics[2]],
            ['body' => 'Tips kecil untuk kreator baru: konsisten upload lebih penting daripada sempurna. Mulai saja dulu.', 'user' => $creators[0], 'comic' => null],
        ]);

        foreach ($posts as $index => $data) {
            $post = CommunityPost::create([
                'user_id' => $data['user']->id,
                'comic_id' => $data['comic']?->id,
                'body' => $data['body'],
                'image_path' => $data['comic']?->cover_path,
            ]);

            $post->forceFill(['created_at' => now()->subHours(6 + ($index * 9))])->save();

            foreach ($readers->random(3) as $reader) {
                Like::firstOrCreate([
                    'user_id' => $reader->id,
                    'likeable_type' => 'community_post',
                    'likeable_id' => $post->id,
                ]);
            }

            $postComment = PostComment::create([
                'community_post_id' => $post->id,
                'user_id' => $readers->random()->id,
                'body' => fake()->randomElement([
                    'Setuju banget!',
                    'Sudah kusimpan di library, nanti kubaca.',
                    'Semangat terus, ditunggu karyanya!',
                ]),
            ]);

            PostComment::create([
                'community_post_id' => $post->id,
                'user_id' => $post->user_id,
                'parent_id' => $postComment->id,
                'body' => 'Makasih dukungannya!',
            ]);
        }

        foreach ($readers as $reader) {
            foreach ($creators as $creator) {
                Follow::firstOrCreate(['follower_id' => $reader->id, 'following_id' => $creator->id]);
            }
        }

        $this->refreshCounters();
    }

    private function refreshCounters(): void
    {
        Comic::query()->each(function (Comic $comic): void {
            $comic->update([
                'likes_count' => $comic->likes()->count(),
                'bookmarks_count' => $comic->bookmarks()->count(),
                'comments_count' => $comic->comments()->count(),
            ]);
        });

        CommunityPost::query()->each(function (CommunityPost $post): void {
            $post->update([
                'likes_count' => $post->likes()->count(),
                'comments_count' => $post->comments()->count(),
            ]);
        });
    }

    /**
     * @param  array{title: string, palette: array<int, string>, motif: string}  $comic
     */
    private function coverSvg(array $comic, string $creator): string
    {
        [$dark, $accent, $glow] = $comic['palette'];
        $title = htmlspecialchars($comic['title'], ENT_QUOTES | ENT_XML1, 'UTF-8');
        $creatorName = htmlspecialchars($creator, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $lines = $this->wrapText($comic['title'], 14);
        $titleSvg = '';

        foreach ($lines as $i => $line) {
            $safeLine = htmlspecialchars($line, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $y = 700 + ($i * 56);
            $titleSvg .= "<text x=\"48\" y=\"{$y}\" font-family=\"Arial, sans-serif\" font-size=\"52\" font-weight=\"900\" fill=\"#ffffff\" letter-spacing=\"-1\">{$safeLine}</text>";
        }

        $motif = $this->coverMotif($comic['motif'], $dark, $accent, $glow);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="900" viewBox="0 0 600 900" role="img" aria-label="{$title}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$dark}"/>
      <stop offset="58%" stop-color="{$accent}"/>
      <stop offset="100%" stop-color="{$glow}"/>
    </linearGradient>
    <radialGradient id="halo" cx="50%" cy="32%" r="52%">
      <stop offset="0%" stop-color="{$glow}" stop-opacity="0.85"/>
      <stop offset="100%" stop-color="{$glow}" stop-opacity="0"/>
    </radialGradient>
    <pattern id="dots" width="18" height="18" patternUnits="userSpaceOnUse">
      <circle cx="2" cy="2" r="1.6" fill="#ffffff" opacity="0.22"/>
    </pattern>
    <linearGradient id="shade" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#08030f" stop-opacity="0"/>
      <stop offset="100%" stop-color="#08030f" stop-opacity="0.96"/>
    </linearGradient>
  </defs>
  <rect width="600" height="900" fill="url(#bg)"/>
  <rect width="600" height="900" fill="url(#halo)"/>
  {$motif}
  <rect width="600" height="900" fill="url(#dots)"/>
  <g opacity="0.18" stroke="#ffffff" stroke-width="2">
    <path d="M-80 120 L520 -60"/><path d="M-40 220 L560 30"/><path d="M0 320 L600 110"/>
    <path d="M-120 620 L480 420"/><path d="M-80 720 L520 500"/>
  </g>
  <rect y="560" width="600" height="340" fill="url(#shade)"/>
  <g transform="translate(48,600)">
    <rect width="128" height="30" rx="15" fill="#ffffff" opacity="0.16"/>
    <text x="16" y="21" font-family="Arial, sans-serif" font-size="13" font-weight="700" fill="#ffffff" letter-spacing="2">KOMIKKITA</text>
  </g>
  {$titleSvg}
  <text x="48" y="848" font-family="Arial, sans-serif" font-size="20" font-weight="600" fill="#ffffff" opacity="0.82">oleh {$creatorName}</text>
</svg>
SVG;
    }

    private function coverMotif(string $motif, string $dark, string $accent, string $glow): string
    {
        return match ($motif) {
            'city' => <<<SVG
<circle cx="450" cy="180" r="110" fill="{$glow}" opacity="0.35"/>
<g fill="{$dark}" opacity="0.9">
  <rect x="20" y="360" width="90" height="300"/><rect x="130" y="280" width="70" height="380"/>
  <rect x="220" y="330" width="110" height="330"/><rect x="350" y="250" width="80" height="410"/>
  <rect x="450" y="310" width="120" height="350"/>
</g>
<g fill="{$glow}" opacity="0.9">
  <rect x="38" y="390" width="12" height="18"/><rect x="70" y="430" width="12" height="18"/><rect x="145" y="320" width="12" height="18"/>
  <rect x="180" y="370" width="12" height="18"/><rect x="242" y="370" width="14" height="20"/><rect x="290" y="420" width="14" height="20"/>
  <rect x="368" y="290" width="12" height="18"/><rect x="400" y="350" width="12" height="18"/><rect x="472" y="350" width="14" height="20"/>
  <rect x="520" y="410" width="14" height="20"/>
</g>
<g fill="{$dark}"><path d="M270 420c-28 0-44 30-44 62v92h88v-92c0-32-16-62-44-62z"/><circle cx="270" cy="386" r="34"/></g>
<g stroke="{$glow}" stroke-width="3" opacity="0.75"><path d="M270 450v90"/><path d="M250 480l20 18 20-18"/></g>
SVG,
            'sword' => <<<SVG
<circle cx="300" cy="250" r="190" fill="{$glow}" opacity="0.55"/>
<path d="M0 560 L150 350 L250 470 L360 300 L600 560 Z" fill="{$dark}" opacity="0.9"/>
<path d="M0 600 L180 470 L300 560 L430 420 L600 600 Z" fill="{$dark}" opacity="0.6"/>
<g transform="translate(300,500) rotate(28)">
  <rect x="-9" y="-330" width="18" height="360" rx="9" fill="#f8fafc"/>
  <rect x="-70" y="20" width="140" height="16" rx="8" fill="{$glow}"/>
  <rect x="-10" y="34" width="20" height="110" rx="10" fill="#3f2417"/>
</g>
<g fill="{$dark}"><circle cx="190" cy="430" r="32"/><path d="M120 620c0-90 34-140 70-140s70 50 70 140z"/></g>
SVG,
            'library' => <<<SVG
<g fill="{$dark}" opacity="0.9">
  <rect x="30" y="140" width="150" height="520"/><rect x="210" y="90" width="160" height="570"/>
  <rect x="400" y="150" width="170" height="510"/>
</g>
<g fill="{$glow}" opacity="0.55">
  <rect x="48" y="170" width="114" height="14"/><rect x="48" y="220" width="114" height="14"/>
  <rect x="48" y="270" width="114" height="14"/><rect x="228" y="120" width="124" height="14"/>
  <rect x="228" y="170" width="124" height="14"/><rect x="228" y="220" width="124" height="14"/>
  <rect x="418" y="180" width="134" height="14"/><rect x="418" y="230" width="134" height="14"/>
</g>
<circle cx="300" cy="380" r="86" fill="#e9d5ff" opacity="0.22"/>
<g transform="translate(300,360)" fill="#f5f3ff">
  <circle cy="-58" r="46"/><path d="M-58 84c0-88 26-132 58-132s58 44 58 132z"/>
</g>
<g fill="#0f0a19"><circle cx="284" cy="-70" r="7"/><circle cx="316" cy="-70" r="7"/><path d="M286 -48q14 10 28 0" stroke="#0f0a19" stroke-width="4" fill="none"/></g>
<path d="M120 720 Q300 640 480 720" stroke="{$glow}" stroke-width="3" fill="none" opacity="0.5"/>
SVG,
            'clock' => <<<SVG
<circle cx="300" cy="290" r="210" fill="none" stroke="{$glow}" stroke-width="10" opacity="0.55"/>
<circle cx="300" cy="290" r="160" fill="none" stroke="#ffffff" stroke-width="3" opacity="0.4"/>
<g stroke="#ffffff" stroke-width="6" opacity="0.8">
  <path d="M300 90v34"/><path d="M300 456v34"/><path d="M100 290h34"/><path d="M466 290h34"/>
</g>
<g stroke="{$dark}" stroke-width="12" stroke-linecap="round">
  <path d="M300 290 L300 170"/><path d="M300 290 L390 340"/>
</g>
<circle cx="300" cy="290" r="18" fill="{$glow}"/>
<g fill="{$dark}">
  <circle cx="170" cy="500" r="34"/><path d="M110 700c0-100 28-160 60-160s60 60 60 160z"/>
  <circle cx="430" cy="500" r="34"/><path d="M370 700c0-100 28-160 60-160s60 60 60 160z"/>
</g>
<path d="M190 600 Q300 540 410 600" stroke="{$glow}" stroke-width="4" fill="none"/>
SVG,
            'volcano' => <<<SVG
<circle cx="300" cy="220" r="150" fill="{$glow}" opacity="0.55"/>
<path d="M0 620 L130 300 L250 620 Z" fill="{$dark}" opacity="0.95"/>
<path d="M180 620 L360 230 L580 620 Z" fill="{$dark}"/>
<path d="M360 230 L420 420 L390 470 L360 380 L330 460 L300 410 Z" fill="{$glow}" opacity="0.9"/>
<g fill="{$glow}" opacity="0.8"><circle cx="180" cy="210" r="8"/><circle cx="440" cy="170" r="6"/><circle cx="500" cy="250" r="9"/><circle cx="120" cy="260" r="5"/></g>
<g fill="{$dark}"><circle cx="300" cy="500" r="30"/><path d="M240 700c0-92 26-150 60-150s60 58 60 150z"/></g>
<path d="M300 530 L260 640 L300 610 L340 660 L330 550" fill="{$glow}" opacity="0.6"/>
SVG,
            default => <<<SVG
<circle cx="410" cy="190" r="120" fill="{$glow}" opacity="0.65"/>
<circle cx="370" cy="170" r="110" fill="{$dark}" opacity="0.85"/>
<g fill="#ffffff" opacity="0.85">
  <circle cx="120" cy="130" r="4"/><circle cx="200" cy="220" r="3"/><circle cx="90" cy="300" r="5"/>
  <circle cx="500" cy="120" r="4"/><circle cx="540" cy="320" r="3"/><circle cx="450" cy="400" r="5"/>
</g>
<path d="M100 620 L200 420 L300 620 Z" fill="{$dark}" opacity="0.9"/>
<path d="M240 620 L380 360 L540 620 Z" fill="{$dark}" opacity="0.75"/>
<g fill="{$dark}"><circle cx="300" cy="470" r="32"/><path d="M240 700c0-96 28-158 60-158s60 62 60 158z"/></g>
<path d="M300 530 L250 640 L300 610 L350 650" fill="{$glow}" opacity="0.6"/>
SVG,
        };
    }

    /**
     * @param  array{title: string, palette: array<int, string>, motif: string}  $comic
     */
    private function pageSvg(array $comic, int $chapter, int $page): string
    {
        [$dark, $accent, $glow] = $comic['palette'];
        $title = htmlspecialchars($comic['title'], ENT_QUOTES | ENT_XML1, 'UTF-8');
        $bubbleOne = htmlspecialchars($this->dialogue[(($chapter + $page) * 2) % count($this->dialogue)], ENT_QUOTES | ENT_XML1, 'UTF-8');
        $bubbleTwo = htmlspecialchars($this->dialogue[(($chapter + $page) * 3 + 1) % count($this->dialogue)], ENT_QUOTES | ENT_XML1, 'UTF-8');
        $pageLabel = str_pad((string) $page, 2, '0', STR_PAD_LEFT);
        $chapterLabel = str_pad((string) $chapter, 2, '0', STR_PAD_LEFT);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="900" height="1300" viewBox="0 0 900 1300" role="img" aria-label="{$title} halaman {$page}">
  <defs>
    <linearGradient id="sky" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$dark}"/><stop offset="62%" stop-color="{$accent}"/><stop offset="100%" stop-color="{$glow}"/>
    </linearGradient>
    <linearGradient id="dusk" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="{$accent}"/><stop offset="100%" stop-color="{$dark}"/>
    </linearGradient>
    <pattern id="grain" width="14" height="14" patternUnits="userSpaceOnUse">
      <circle cx="2" cy="2" r="1.2" fill="#ffffff" opacity="0.18"/>
    </pattern>
  </defs>
  <rect width="900" height="1300" fill="#f6f3ff"/>
  <g stroke="#160b2b" stroke-width="5" fill="none">
    <rect x="34" y="34" width="832" height="470" rx="8"/>
    <rect x="34" y="522" width="404" height="356" rx="8"/>
    <rect x="462" y="522" width="404" height="356" rx="8"/>
    <rect x="34" y="896" width="832" height="318" rx="8"/>
  </g>
  <g clip-path="none">
    <rect x="37" y="37" width="826" height="464" rx="6" fill="url(#sky)"/>
    <circle cx="690" cy="150" r="92" fill="{$glow}" opacity="0.55"/>
    <path d="M37 430 L210 240 L330 410 L470 210 L700 440 L863 320 L863 498 L37 498 Z" fill="{$dark}" opacity="0.82"/>
    <g fill="{$dark}">
      <circle cx="270" cy="370" r="34"/><path d="M212 498c0-82 24-130 58-130s58 48 58 130z"/>
    </g>
    <rect x="37" y="37" width="826" height="464" rx="6" fill="url(#grain)"/>
    <g transform="translate(90,80)">
      <rect width="330" height="104" rx="52" fill="#ffffff" stroke="#160b2b" stroke-width="4"/>
      <text x="34" y="46" font-family="Arial, sans-serif" font-size="22" font-weight="700" fill="#160b2b">{$bubbleOne}</text>
      <path d="M260 104 L300 138 L286 98" fill="#ffffff" stroke="#160b2b" stroke-width="4"/>
    </g>
    <rect x="40" y="40" width="820" height="458" rx="6" fill="none" stroke="#160b2b" stroke-width="5"/>
  </g>
  <g>
    <rect x="37" y="525" width="398" height="350" rx="6" fill="url(#dusk)"/>
    <circle cx="160" cy="650" r="66" fill="{$glow}" opacity="0.7"/>
    <path d="M37 820 L130 700 L220 800 L320 680 L435 832 L435 875 L37 875 Z" fill="{$dark}" opacity="0.9"/>
    <path d="M37 875 L435 875" stroke="#160b2b" stroke-width="5"/>
    <rect x="37" y="525" width="398" height="350" rx="6" fill="url(#grain)"/>
    <rect x="40" y="528" width="392" height="344" rx="6" fill="none" stroke="#160b2b" stroke-width="5"/>
    <g transform="translate(80,560)">
      <rect width="250" height="54" rx="27" fill="#ffffff" stroke="#160b2b" stroke-width="4"/>
      <text x="24" y="35" font-family="Arial, sans-serif" font-size="19" font-weight="700" fill="#160b2b">Kita harus bergerak.</text>
    </g>
  </g>
  <g>
    <rect x="465" y="525" width="398" height="350" rx="6" fill="url(#sky)"/>
    <g stroke="#ffffff" stroke-width="3" opacity="0.35">
      <path d="M465 760 L863 560"/><path d="M465 820 L863 620"/><path d="M465 880 L800 680"/>
    </g>
    <g fill="{$dark}"><circle cx="650" cy="680" r="42"/><path d="M580 875c0-100 30-160 70-160s70 60 70 160z"/></g>
    <rect x="465" y="525" width="398" height="350" rx="6" fill="url(#grain)"/>
    <rect x="468" y="528" width="392" height="344" rx="6" fill="none" stroke="#160b2b" stroke-width="5"/>
    <g transform="translate(500,745)">
      <rect width="300" height="86" rx="43" fill="#160b2b" stroke="#160b2b" stroke-width="4"/>
      <text x="26" y="38" font-family="Arial, sans-serif" font-size="19" font-weight="700" fill="#ffffff">{$bubbleTwo}</text>
    </g>
  </g>
  <g>
    <rect x="37" y="899" width="826" height="312" rx="6" fill="url(#sky)"/>
    <circle cx="450" cy="1055" r="150" fill="{$glow}" opacity="0.28"/>
    <path d="M37 1211 L180 1010 L320 1140 L470 980 L650 1160 L790 1040 L863 1100 L863 1211 Z" fill="{$dark}" opacity="0.88"/>
    <g fill="{$dark}"><circle cx="430" cy="1080" r="38"/><path d="M360 1211c0-94 30-154 70-154s70 60 70 154z"/></g>
    <rect x="37" y="899" width="826" height="312" rx="6" fill="url(#grain)"/>
    <rect x="40" y="902" width="820" height="306" rx="6" fill="none" stroke="#160b2b" stroke-width="5"/>
    <text x="60" y="1180" font-family="Arial, sans-serif" font-size="24" font-weight="800" fill="#ffffff" opacity="0.85">{$title}</text>
    <text x="700" y="1180" font-family="Arial, sans-serif" font-size="22" font-weight="700" fill="#ffffff" opacity="0.7">CH. {$chapterLabel} — {$pageLabel}</text>
  </g>
</svg>
SVG;
    }

    /**
     * @return array<int, string>
     */
    private function wrapText(string $text, int $maxLength): array
    {
        $words = explode(' ', $text);
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = $line === '' ? $word : "{$line} {$word}";

            if (Str::length($candidate) > $maxLength && $line !== '') {
                $lines[] = $line;
                $line = $word;

                continue;
            }

            $line = $candidate;
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return array_slice($lines, 0, 2);
    }
}
