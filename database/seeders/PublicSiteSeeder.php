<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Faq;
use App\Models\LearningPath;
use App\Models\Lesson;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PublicSiteSeeder extends Seeder
{
    public function run(): void
    {
        // Additional categories
        $extraCategories = [
            ['name' => 'Emergency Medicine', 'slug' => 'emergency-medicine'],
            ['name' => 'Critical Care', 'slug' => 'critical-care'],
            ['name' => 'Resuscitation Science', 'slug' => 'resuscitation-science'],
        ];
        foreach ($extraCategories as $i => $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], [
                'name' => $cat['name'],
                'sort_order' => 10 + $i,
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?w=600&auto=format&fit=crop',
            ]);
        }

        // Update seeded categories with images + descriptions
        $categoryData = [
            'atls' => ['img' => 'https://images.unsplash.com/photo-1612277795421-9bc7706a4a34?w=600&auto=format&fit=crop', 'desc' => 'Systematic trauma assessment and management.'],
            'bls' => ['img' => 'https://images.unsplash.com/photo-1512678080530-7760d81faba6?w=600&auto=format&fit=crop', 'desc' => 'Foundational CPR and AED skills.'],
            'acls' => ['img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=600&auto=format&fit=crop', 'desc' => 'Advanced cardiac life support protocols.'],
            'itls' => ['img' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?w=600&auto=format&fit=crop', 'desc' => 'International trauma life support.'],
            'cpr' => ['img' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=600&auto=format&fit=crop', 'desc' => 'Cardiopulmonary resuscitation skills.'],
            'patient-safety' => ['img' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=600&auto=format&fit=crop', 'desc' => 'Quality and safety in clinical practice.'],
        ];
        foreach ($categoryData as $slug => $data) {
            Category::where('slug', $slug)->update(['image' => $data['img'], 'description' => $data['desc']]);
        }

        $instructor = User::where('email', 'instructor@ara.test')->first();

        // More sample courses
        $courses = [
            ['cat' => 'bls', 'title' => 'BLS Renewal Course', 'price' => 49, 'free' => false, 'img' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&auto=format&fit=crop', 'featured' => false],
            ['cat' => 'acls', 'title' => 'Advanced Cardiovascular Life Support (ACLS)', 'price' => 199, 'free' => false, 'img' => 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=800&auto=format&fit=crop', 'featured' => true],
            ['cat' => 'atls', 'title' => 'Advanced Trauma Life Support (ATLS)', 'price' => 249, 'free' => false, 'img' => 'https://images.unsplash.com/photo-1612277795421-9bc7706a4a34?w=800&auto=format&fit=crop', 'featured' => true],
            ['cat' => 'cpr', 'title' => 'CPR for Healthcare Providers', 'price' => 39, 'free' => false, 'img' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=800&auto=format&fit=crop', 'featured' => false],
            ['cat' => 'patient-safety', 'title' => 'Patient Safety Fundamentals', 'price' => 0, 'free' => true, 'img' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800&auto=format&fit=crop', 'featured' => true],
            ['cat' => 'itls', 'title' => 'International Trauma Life Support (ITLS)', 'price' => 179, 'free' => false, 'img' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?w=800&auto=format&fit=crop', 'featured' => false],
        ];

        foreach ($courses as $c) {
            $category = Category::where('slug', $c['cat'])->first();
            if (!$category) continue;

            $course = Course::firstOrCreate(['slug' => Str::slug($c['title'])], [
                'category_id' => $category->id,
                'instructor_id' => $instructor?->id,
                'title' => $c['title'],
                'short_description' => 'Professional '.$c['title'].' training for healthcare providers.',
                'description' => 'Comprehensive evidence-based '.$c['title'].' course.',
                'level' => 'intermediate',
                'duration_minutes' => 240,
                'price' => $c['price'],
                'is_free' => $c['free'],
                'is_published' => true,
                'is_featured' => $c['featured'],
                'thumbnail' => $c['img'],
            ]);

            if ($course->modules()->count() === 0) {
                $module = CourseModule::create([
                    'course_id' => $course->id,
                    'title' => 'Module 1: Introduction',
                    'sort_order' => 0,
                ]);
                Lesson::create([
                    'course_module_id' => $module->id,
                    'title' => 'Welcome & Overview',
                    'slug' => 'welcome-overview-'.$course->id,
                    'type' => 'theory',
                    'content' => '<h2>Welcome</h2><p>Start your learning journey here.</p>',
                    'duration_minutes' => 10,
                    'sort_order' => 0,
                    'is_free_preview' => true,
                ]);
            }
        }

        // Add thumbnails to original BLS course
        Course::where('slug', 'basic-life-support-bls')->update([
            'thumbnail' => 'https://images.unsplash.com/photo-1512678080530-7760d81faba6?w=800&auto=format&fit=crop',
        ]);

        // Testimonials
        $testimonials = [
            ['name' => 'Dr. Amara Nwosu', 'title' => 'Emergency Physician', 'institution' => 'Lagos University Teaching Hospital', 'quote' => 'The ACLS course transformed how our team approaches cardiac emergencies. Practical, rigorous, and evidence-based.', 'avatar' => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=200&auto=format&fit=crop'],
            ['name' => 'James Mwangi', 'title' => 'Critical Care Nurse', 'institution' => 'Kenyatta National Hospital', 'quote' => 'Clear structure, expert instructors, and hands-on scenarios. I recommend ARA to every colleague.', 'avatar' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=200&auto=format&fit=crop'],
            ['name' => 'Dr. Fatima Al-Amin', 'title' => 'Trauma Surgeon', 'institution' => 'Abuja Medical Center', 'quote' => 'The ATLS curriculum is world-class. Excellent pacing, rich content, and genuinely useful assessments.', 'avatar' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=200&auto=format&fit=crop'],
        ];
        foreach ($testimonials as $t) {
            Testimonial::firstOrCreate(['name' => $t['name']], array_merge($t, ['is_approved' => true]));
        }

        // FAQs
        $faqs = [
            ['question' => 'Are your courses accredited?', 'answer' => 'Our courses provide structured professional education. Completion certificates reflect the training completed and are not professional licences or clinical credentials unless explicitly stated.'],
            ['question' => 'How long do I have access to a course?', 'answer' => 'Access duration varies by course. Most courses grant lifetime access; some may have a specified access period shown on the course page.'],
            ['question' => 'Do I receive a certificate?', 'answer' => 'Yes. Upon completing all required lessons and assessments, you receive a downloadable certificate with a unique verification code.'],
            ['question' => 'What payment methods do you accept?', 'answer' => 'We accept payments via Paystack and Flutterwave, supporting cards, bank transfers, and mobile money depending on your region.'],
            ['question' => 'Can I get a refund?', 'answer' => 'Refunds are governed by our Refund Policy. Please review it before purchasing.'],
            ['question' => 'Can I learn on mobile?', 'answer' => 'Yes. The entire platform is fully responsive and optimised for phones and tablets.'],
        ];
        foreach ($faqs as $i => $f) {
            Faq::firstOrCreate(['question' => $f['question']], array_merge($f, ['sort_order' => $i, 'is_published' => true]));
        }

        // Learning paths
        $path = LearningPath::firstOrCreate(['slug' => 'resuscitation-foundations'], [
            'title' => 'Resuscitation Foundations',
            'description' => 'A structured sequence covering BLS, CPR, and ACLS essentials for healthcare providers.',
            'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&auto=format&fit=crop',
            'estimated_duration_hours' => 12,
            'is_published' => true,
        ]);
        $pathCourseIds = Course::whereIn('slug', ['basic-life-support-bls', 'cpr-for-healthcare-providers', 'advanced-cardiovascular-life-support-acls'])->pluck('id');
        foreach ($pathCourseIds as $i => $cid) {
            $path->courses()->syncWithoutDetaching([$cid => ['sort_order' => $i]]);
        }

        // Site settings
        $settings = [
            'site_tagline' => 'Professional Medical Education',
            'contact_email' => 'admin@ara.test',
            'contact_phone' => '+234 800 000 0000',
            'contact_address' => 'Lagos, Nigeria',
        ];
        foreach ($settings as $k => $v) {
            SiteSetting::firstOrCreate(['key' => $k], ['value' => $v]);
        }
    }
}