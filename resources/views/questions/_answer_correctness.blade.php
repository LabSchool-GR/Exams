<fieldset class="col-md-3">
    <legend class="dashboard-form-label dashboard-answer-correctness__legend float-none">
        {{ __('quizzes.is_correct') }}
    </legend>
    <div class="dashboard-switch-card dashboard-answer-correctness">
        @foreach([1 => __('quizzes_cards.answer_yes'), 0 => __('quizzes_cards.answer_no')] as $value => $label)
            <label>
                <input type="radio" data-answer-correct value="{{ $value }}"
                       @if($answerIndex !== null) name="answers[{{ $answerIndex }}][is_correct]" @endif
                       @checked($value === (int) $isCorrect)>
                <span>{{ $label }}</span>
            </label>
        @endforeach
    </div>
</fieldset>
