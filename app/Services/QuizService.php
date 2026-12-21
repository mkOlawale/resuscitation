<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QuizService
{
    public function startAttempt(Quiz $quiz, User $user): QuizAttempt
    {
        $attemptCount = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)->count();

        return QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'attempt_number' => $attemptCount + 1,
            'total_marks' => $quiz->totalMarks(),
            'started_at' => now(),
        ]);
    }

    public function submitAttempt(QuizAttempt $attempt, array $answers): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $answers) {
            $quiz = $attempt->quiz()->with('questions.options')->first();
            $totalScore = 0;
            $needsManual = false;

            foreach ($quiz->questions as $question) {
                $given = $answers[$question->id] ?? null;
                $answerRecord = [
                    'quiz_attempt_id' => $attempt->id,
                    'quiz_question_id' => $question->id,
                ];

                if ($question->type === 'multiple_choice' || $question->type === 'true_false') {
                    $selectedId = is_array($given) ? ($given[0] ?? null) : $given;
                    $answerRecord['selected_option_ids'] = $selectedId ? [(int) $selectedId] : [];
                    $correctIds = $question->options()->where('is_correct', true)->pluck('id')->toArray();
                    $isCorrect = $selectedId && in_array((int) $selectedId, $correctIds);
                    $answerRecord['is_correct'] = $isCorrect;
                    $answerRecord['marks_awarded'] = $isCorrect ? $question->marks : 0;
                    $totalScore += $answerRecord['marks_awarded'];

                } elseif ($question->type === 'multiple_select') {
                    $selectedIds = array_map('intval', (array) ($given ?? []));
                    sort($selectedIds);
                    $correctIds = $question->options()->where('is_correct', true)->pluck('id')->toArray();
                    sort($correctIds);
                    $isCorrect = $selectedIds === $correctIds;
                    $answerRecord['selected_option_ids'] = $selectedIds;
                    $answerRecord['is_correct'] = $isCorrect;
                    $answerRecord['marks_awarded'] = $isCorrect ? $question->marks : 0;
                    $totalScore += $answerRecord['marks_awarded'];

                } elseif ($question->type === 'short_answer') {
                    $answerRecord['text_answer'] = is_string($given) ? $given : '';
                    $answerRecord['needs_manual_grading'] = true;
                    $needsManual = true;
                    $answerRecord['marks_awarded'] = 0;
                }

                QuizAttemptAnswer::updateOrCreate(
                    ['quiz_attempt_id' => $attempt->id, 'quiz_question_id' => $question->id],
                    $answerRecord
                );
            }

            $totalMarks = $quiz->totalMarks();
            $percentage = $totalMarks > 0 ? round(($totalScore / $totalMarks) * 100, 2) : 0;
            $isPassed = $percentage >= $quiz->pass_percentage;

            $attempt->update([
                'score' => $totalScore,
                'total_marks' => $totalMarks,
                'percentage' => $percentage,
                'is_passed' => $isPassed,
                'is_graded' => !$needsManual,
                'submitted_at' => now(),
                'time_spent_seconds' => (int) $attempt->started_at->diffInSeconds(now()),
            ]);

            return $attempt->fresh();
        });
    }

    public function gradeManualAnswer(QuizAttemptAnswer $answer, int $marks): void
    {
        $answer->update([
            'marks_awarded' => $marks,
            'needs_manual_grading' => false,
            'is_correct' => $marks > 0,
        ]);

        $attempt = $answer->attempt()->with('answers')->first();
        $totalScore = $attempt->answers()->sum('marks_awarded');
        $anyManualRemaining = $attempt->answers()->where('needs_manual_grading', true)->exists();

        $percentage = $attempt->total_marks > 0
            ? round(($totalScore / $attempt->total_marks) * 100, 2)
            : 0;

        $attempt->update([
            'score' => $totalScore,
            'percentage' => $percentage,
            'is_passed' => $percentage >= $attempt->quiz->pass_percentage,
            'is_graded' => !$anyManualRemaining,
        ]);
    }

    public function canAttempt(Quiz $quiz, User $user): array
    {
        $attemptsUsed = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)->count();
        if ($quiz->max_attempts && $attemptsUsed >= $quiz->max_attempts) {
            return ['allowed' => false, 'reason' => 'Maximum attempts reached.'];
        }
        return ['allowed' => true, 'reason' => null];
    }
}