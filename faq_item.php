<?php

require_once 'page_item.php';

class FaqItem implements PageItem
{
    public $question;
    public $answer;

    public function __construct($question, $answer)
    {
        $this->question = $question;
        $this->answer = $answer;
    }

    public function displayHtml()
    {
        return '
        <div class="faq-item">
            <button class="button button_faq">
                <p class="faq-item__question-text">' . $this->question . '</p>
                <svg width="23" height="10" viewBox="0 0 23 10" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 1.00006L11.5 9.00006L22 1.00006" stroke="black" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <div class="faq-item__answer">
                <div class="faq-item__answer-inner">
                    <p class="faq-item__answer-text">' . $this->answer . '</p>
                </div>
            </div>
        </div>';
    }
    
}