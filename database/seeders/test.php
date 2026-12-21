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


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admins
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@ara.test',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Academy Admin',
            'email' => 'admin2@ara.test',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Instructor
        $instructor = User::create([
            'name' => 'Dr. Sarah Okonkwo',
            'email' => 'instructor@ara.test',
            'password' => Hash::make('password'),
            'is_instructor' => true,
            'email_verified_at' => now(),
        ]);

        // Student
        User::create([
            'name' => 'John Student',
            'email' => 'student@ara.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Categories
        $categories = [
            ['name' => 'ATLS — Advanced Trauma Life Support', 'slug' => 'atls'],
            ['name' => 'BLS — Basic Life Support', 'slug' => 'bls'],
            ['name' => 'ACLS — Advanced Cardiovascular Life Support', 'slug' => 'acls'],
            ['name' => 'ITLS — International Trauma Life Support', 'slug' => 'itls'],
            ['name' => 'CPR — Cardiopulmonary Resuscitation', 'slug' => 'cpr'],
            ['name' => 'Patient Safety', 'slug' => 'patient-safety'],
        ];

        foreach ($categories as $i => $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'sort_order' => $i,
            ]);
        }

        // Sample Course
        $course = Course::create([
            'category_id' => 2, // BLS
            'instructor_id' => $instructor->id,
            'title' => 'Basic Life Support (BLS) Certification Course',
            'slug' => 'basic-life-support-bls',
            'short_description' => 'Master high-quality CPR, AED use, and airway management for adult, child, and infant patients.',
            'description' => 'This comprehensive BLS course prepares healthcare professionals to recognize cardiac arrest, perform high-quality CPR, and use an AED effectively.',
            'level' => 'beginner',
            'duration_minutes' => 180,
            'price' => 0,
            'is_free' => true,
            'is_published' => true,
            'is_featured' => true,
        ]);

        $module = CourseModule::create([
            'course_id' => $course->id,
            'title' => 'Module 1: Foundations of BLS',
            'sort_order' => 0,
        ]);

        Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Introduction to BLS',
            'slug' => 'introduction-to-bls',
            'type' => 'theory',
            'content' => '<h2>Welcome to BLS</h2><p>Basic Life Support is the foundation of emergency cardiovascular care.</p>',
            'duration_minutes' => 15,
            'sort_order' => 0,
            'is_free_preview' => true,
        ]);

        Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'High-Quality CPR Technique',
            'slug' => 'high-quality-cpr',
            'type' => 'video',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'video_provider' => 'youtube',
            'duration_minutes' => 25,
            'sort_order' => 1,
        ]);
    }
}