<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Database\Seeders\PublicSiteSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PublicSiteSeeder::class);
       
    }
}