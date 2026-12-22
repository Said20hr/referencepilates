<?php

use App\Services\SupportAssistant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * FAQ managed from the admin. Filled with the questions the site already
 * showed (member help page + home page, including text edited inline on the
 * home page), so nothing changes for visitors until an admin edits it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('faqs')) {
            return;
        }

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('group', 60)->default('Général');
            $table->string('question');
            $table->text('answer');
            $table->string('link_label', 80)->nullable();
            $table->string('link_url')->nullable();
            $table->string('placement', 10)->default('member');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $now = now();
        $rows = [];
        $pos = 0;

        try {
            foreach (app(SupportAssistant::class)->defaultFaq() as $f) {
                $rows[] = $f + ['placement' => 'member', 'position' => $pos += 10, 'is_published' => true, 'created_at' => $now, 'updated_at' => $now];
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $edited = Schema::hasTable('site_contents')
            ? DB::table('site_contents')->where('key', 'like', 'home.faq.%')->pluck('value', 'key')->all()
            : [];
        $home = [
            1 => ['Le Pilates est-il adapté aux débutants ?', 'Absolument ! Le Pilates est accessible à tous les niveaux. Nos cours débutants sont conçus pour vous initier en douceur aux fondamentaux, avec des exercices progressifs adaptés à votre rythme.'],
            2 => ['À quoi dois-je m\'attendre lors de ma première séance ?', 'Vous découvrirez les principes de base : la respiration, l\'alignement et les mouvements fondamentaux. Nos instructeurs diplômés vous guideront pas à pas dès le départ.'],
            3 => ['Combien de séances par semaine sont recommandées ?', 'Pour des résultats optimaux, 2 à 3 séances par semaine. Même une séance hebdomadaire apporte des bénéfices notables sur la posture, la souplesse et le renforcement musculaire.'],
            4 => ['De quel équipement ai-je besoin ?', 'Un simple tapis de yoga suffit pour commencer. Certaines vidéos utilisent des accessoires (ballon, theraband, petits haltères), mais nous proposons toujours des alternatives sans matériel.'],
            5 => ['Puis-je annuler mon abonnement à tout moment ?', 'Oui, annulation en un seul clic depuis votre espace membre, sans justification. Aucun engagement, aucune pénalité.'],
        ];
        foreach ($home as $i => [$q, $a]) {
            $rows[] = [
                'group' => 'Général',
                'question' => trim(strip_tags($edited['home.faq.q'.$i] ?? $q)),
                'answer' => $edited['home.faq.a'.$i] ?? $a,
                'link_label' => null, 'link_url' => null,
                'placement' => 'home', 'position' => $i * 10, 'is_published' => true,
                'created_at' => $now, 'updated_at' => $now,
            ];
        }

        DB::table('faqs')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
