<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /** Printable sample voters with fixed IDs so the app can be tested straight away. */
    public const SAMPLE_VOTERS = [
        'VOTE-8X92K' => 'Ava Thompson',
        'VOTE-A7M3Q' => 'Liam Rodriguez',
        'VOTE-K4P9T' => 'Sofia Nguyen',
        'VOTE-R2W6H' => 'Noah Patel',
        'VOTE-Z5N8D' => 'Mia Johnson',
    ];

    private const COLORS = [[79, 70, 229], [14, 165, 233], [16, 185, 129], [245, 158, 11], [244, 63, 94], [139, 92, 246], [20, 184, 166], [236, 72, 153]];

    private int $colorIndex = 0;

    public function run(): void
    {
        mt_srand(2026); // deterministic sample results

        User::updateOrCreate(
            ['email' => 'admin@school.edu'],
            ['name' => 'School Admin', 'password' => 'password', 'is_admin' => true],
        );

        // ---- Voters -------------------------------------------------------
        $sampleVoters = collect(self::SAMPLE_VOTERS)
            ->map(fn ($name, $id) => Voter::updateOrCreate(['voting_id' => $id], ['full_name' => $name]))
            ->values();

        // A few extra students (with auto-generated IDs) who already voted, so tallies look realistic.
        $backgroundVoters = collect([
            'Ethan Brooks', 'Isabella Garcia', 'Lucas Kim', 'Chloe Williams', 'Mason Lee', 'Amelia Davis',
            'Elijah Martinez', 'Harper Wilson', 'James Anderson', 'Evelyn Taylor', 'Benjamin Moore', 'Abigail Thomas',
            'Henry Jackson', 'Emily White', 'Daniel Harris',
        ])->map(fn ($name) => Voter::firstOrCreate(['full_name' => $name]));

        // ---- Photos ---------------------------------------------------------
        Storage::disk('public')->deleteDirectory('candidates/seed');

        // ---- Active election ---------------------------------------------
        $active = Election::create([
            'title' => 'Student Council Elections 2026',
            'description' => 'Choose the students who will represent you on next year\'s Student Council. Voting closes Friday at 3 PM.',
            'status' => Election::STATUS_ACTIVE,
        ]);

        $this->seedBallot($active, [
            'President' => [
                ['Olivia', 'Bennett', '12-A', 'Unity Party'],
                ['Marcus', 'Chen', '12-C', 'Forward Together'],
                ['Priya', 'Sharma', '11-B', 'Student Voice'],
            ],
            'Vice President' => [
                ['Jordan', 'Ellis', '11-A', 'Unity Party'],
                ['Hannah', 'Okafor', '11-D', 'Forward Together'],
            ],
            'Secretary' => [
                ['Leo', 'Fischer', '10-B', 'Unity Party'],
                ['Grace', 'Morales', '10-A', 'Forward Together'],
                ['Samir', 'Haddad', '10-C', 'Student Voice'],
            ],
        ]);

        // Some background students have already voted in the active election (live tally demo).
        $this->castVotes($active, $backgroundVoters->take(9));

        // ---- Completed election ------------------------------------------
        $completed = Election::create([
            'title' => 'Student Council Elections 2025',
            'description' => 'Last year\'s student council election. Results are final.',
            'status' => Election::STATUS_COMPLETED,
        ]);
        $completed->forceFill(['created_at' => now()->subYear(), 'updated_at' => now()->subYear()])->saveQuietly();

        $this->seedBallot($completed, [
            'President' => [
                ['Daniel', 'Reyes', '12-B', 'Bright Future'],
                ['Emma', 'Lawson', '12-A', 'Unity Party'],
            ],
            'Vice President' => [
                ['Kai', 'Nakamura', '11-C', 'Bright Future'],
                ['Zoe', 'Carter', '11-A', 'Unity Party'],
            ],
            'Treasurer' => [
                ['Ryan', 'Murphy', '10-D', 'Bright Future'],
                ['Lily', 'Hassan', '10-B', 'Unity Party'],
                ['Owen', 'Price', '10-A', 'Independent'],
            ],
        ]);

        $this->castVotes($completed, $sampleVoters->take(3)->concat($backgroundVoters), now()->subYear()->addDays(2));
    }

    /** @param array<string, array<int, array{0:string,1:string,2:string,3:string}>> $ballot */
    private function seedBallot(Election $election, array $ballot): void
    {
        $order = 1;
        foreach ($ballot as $positionName => $candidates) {
            $position = $election->positions()->create(['name' => $positionName, 'sort_order' => $order++]);

            foreach ($candidates as [$first, $last, $homeroom, $party]) {
                $election->candidates()->create([
                    'position_id' => $position->id,
                    'first_name' => $first,
                    'last_name' => $last,
                    'homeroom' => $homeroom,
                    'party_name' => $party,
                    'photo_path' => $this->makePhoto($first, $last),
                ]);
            }
        }
    }

    /** Each voter picks one candidate per position, weighted so results are not uniform. */
    private function castVotes(Election $election, $voters, $at = null): void
    {
        $at ??= now();
        $election->load('positions.candidates');
        $rows = [];

        foreach ($voters as $voter) {
            foreach ($election->positions as $position) {
                $candidates = $position->candidates->values();
                $weights = $candidates->keys()->map(fn ($i) => max(1, 6 - $i * 2))->all();
                $pick = $this->weightedPick($weights);

                $rows[] = [
                    'election_id' => $election->id,
                    'position_id' => $position->id,
                    'candidate_id' => $candidates[$pick]->id,
                    'voter_id' => $voter->id,
                    'created_at' => $at,
                    'updated_at' => $at,
                ];
            }
        }

        Vote::insert($rows);
    }

    private function weightedPick(array $weights): int
    {
        $r = mt_rand(1, array_sum($weights));
        foreach ($weights as $i => $w) {
            if (($r -= $w) <= 0) {
                return $i;
            }
        }

        return 0;
    }

    /** Generate a simple portrait placeholder (coloured tile with initials) as a PNG. */
    private function makePhoto(string $first, string $last): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $size = 400;
        $img = imagecreatetruecolor($size, $size);
        [$r, $g, $b] = self::COLORS[$this->colorIndex++ % count(self::COLORS)];
        imagefill($img, 0, 0, imagecolorallocate($img, $r, $g, $b));

        // Soft highlight circle behind the initials.
        imagefilledellipse($img, 200, 200, 330, 330, imagecolorallocatealpha($img, 255, 255, 255, 105));

        $initials = Str::upper(Str::substr($first, 0, 1).Str::substr($last, 0, 1));
        $white = imagecolorallocate($img, 255, 255, 255);
        $font = collect([
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf',
            '/Library/Fonts/Arial Bold.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
        ])->first(fn ($f) => is_file($f));

        if ($font && function_exists('imagettftext')) {
            $box = imagettfbbox(110, 0, $font, $initials);
            $w = $box[2] - $box[0];
            $h = $box[1] - $box[7];
            imagettftext($img, 110, 0, (int) (($size - $w) / 2) - $box[0], (int) (($size + $h) / 2), $white, $font, $initials);
        } else {
            // Fallback: draw with the built-in bitmap font and scale it up.
            $tw = imagefontwidth(5) * strlen($initials);
            $th = imagefontheight(5);
            $tmp = imagecreatetruecolor($tw, $th);
            imagefill($tmp, 0, 0, imagecolorallocate($tmp, $r, $g, $b));
            imagestring($tmp, 5, 0, 0, $initials, imagecolorallocate($tmp, 255, 255, 255));
            imagecopyresized($img, $tmp, 200 - $tw * 4, 200 - $th * 4, 0, 0, $tw * 8, $th * 8, $tw, $th);
            imagedestroy($tmp);
        }

        ob_start();
        imagepng($img);
        $png = ob_get_clean();
        imagedestroy($img);

        $path = 'candidates/seed/'.Str::slug("$first-$last").'-'.Str::lower(Str::random(6)).'.png';
        Storage::disk('public')->put($path, $png);

        return $path;
    }
}
