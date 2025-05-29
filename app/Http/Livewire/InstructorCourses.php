/**
 * Publie un cours
 */
public function publishCourse($courseId)
{
    $course = Course::findOrFail($courseId);
    
    // Vérifier que le cours appartient à l'instructeur
    if ($course->instructor_id !== Auth::user()->userable->id) {
        session()->flash('error', 'Vous n\'êtes pas autorisé à publier ce cours.');
        return;
    }

    $course->publish();
    
    session()->flash('success', 'Votre cours a été publié avec succès.');
    $this->emit('courseUpdated');
}

/**
 * Dépublie un cours
 */
public function unpublishCourse($courseId)
{
    $course = Course::findOrFail($courseId);
    
    // Vérifier que le cours appartient à l'instructeur
    if ($course->instructor_id !== Auth::user()->userable->id) {
        session()->flash('error', 'Vous n\'êtes pas autorisé à dépublier ce cours.');
        return;
    }

    $course->unpublish();
    
    session()->flash('success', 'Votre cours a été dépublié avec succès.');
    $this->emit('courseUpdated');
}