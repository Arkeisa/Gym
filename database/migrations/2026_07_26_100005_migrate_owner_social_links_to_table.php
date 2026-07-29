<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $ownerProfiles = DB::table('owner_profiles')->whereNotNull('social_links')->get();

        foreach ($ownerProfiles as $profile) {
            $links = json_decode($profile->social_links, true);
            if (!is_array($links)) continue;

            $order = 0;
            foreach ($links as $platform => $url) {
                if (empty($url)) continue;
                DB::table('social_links')->insert([
                    'tenant_id' => $profile->tenant_id,
                    'platform' => $platform,
                    'url' => $url,
                    'sort_order' => $order++,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Schema::table('owner_profiles', function (Blueprint $table) {
            $table->dropColumn('social_links');
        });
    }

    public function down(): void
    {
        Schema::table('owner_profiles', function (Blueprint $table) {
            $table->json('social_links')->nullable()->after('contact_phone');
        });

        $ownerProfiles = DB::table('owner_profiles')->get();
        foreach ($ownerProfiles as $profile) {
            $links = DB::table('social_links')
                ->where('tenant_id', $profile->tenant_id)
                ->orderBy('sort_order')
                ->get();

            $socialLinks = [];
            foreach ($links as $link) {
                $socialLinks[$link->platform] = $link->url;
            }

            DB::table('owner_profiles')
                ->where('id', $profile->id)
                ->update(['social_links' => !empty($socialLinks) ? json_encode($socialLinks) : null]);
        }
    }
};
