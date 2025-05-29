<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'learner_id',
        'course_id',
        'status',
        'progress',
        'last_completed_lesson_id',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    /**
     * Relation avec le cours
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Relation avec l'apprenant
     */
    public function learner(): BelongsTo
    {
        return $this->belongsTo(Learner::class);
    }

    /**
     * Relation avec la dernière leçon complétée
     */
    public function lastCompletedLesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'last_completed_lesson_id');
    }

    /**
     * Vérifier si l'inscription est terminée
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Vérifier si l'inscription est en cours
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Vérifier si l'inscription n'a pas encore commencé
     */
    public function isNotStarted(): bool
    {
        return $this->status === 'not_started';
    }

    /**
     * Mettre à jour la progression
     */
    public function updateProgress(int $completedLessons, int $totalLessons): void
    {
        if ($totalLessons === 0) {
            $this->progress = 0;
        } else {
            $this->progress = round(($completedLessons / $totalLessons) * 100);
        }

        // Mettre à jour le statut en fonction de la progression
        if ($this->progress === 0) {
            $this->status = 'not_started';
        } elseif ($this->progress === 100) {
            $this->status = 'completed';
            $this->completed_at = now();
        } else {
            $this->status = 'in_progress';
        }

        $this->save();
    }
}


