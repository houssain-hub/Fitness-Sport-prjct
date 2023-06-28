<?php

namespace Database\Seeders;

use App\Models\exercice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class exerciceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exercices=new exercice;
        $exercices->exercise_name = "The dumbbell hex press";
        $exercices->categorie = "chest";
        $exercices->description = "The dumbbell hex press is a weightlifting exercise that primarily targets the muscles of the chest, shoulders, and triceps. This exercise is performed in a lying position in a flat bench with a dumbbell in each hand.";
        $exercices->image_url = "dmb.gif";
        $exercices->video_url = "dmb.gif";
        $exercices->save();

        $exercices=new exercice;
        $exercices->exercise_name = "The banch press";
        $exercices->categorie = "chest";
        $exercices->description = "The bench press is a weightlifting exercise that primarily focuses on developing and strengthening the muscles of the chest, shoulders, and triceps. It is typically performed in a lying position on a flat bench, hence its name: chest bench exercise.";
        $exercices->image_url = "banch.gif";
        $exercices->video_url = "banch.gif";
        $exercices->save();

        $exercices=new exercice;
        $exercices->exercise_name = "The incline dumbbell press";
        $exercices->categorie = "chest";
        $exercices->description = "The incline dumbbell press is a weightlifting exercise that primarily targets the muscles of the upper chest, shoulders, and triceps. This exercise is performed by lying on an incline bench with a dumbbell in each hand.";
        $exercices->image_url = "dumbbel.gif";
        $exercices->video_url = "dumbbel.gif";
        $exercices->save();
    }
}
