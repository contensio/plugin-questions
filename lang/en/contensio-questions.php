<?php

return [

    'public' => [
        'ask_question'     => 'Ask a Question',
        'all_questions'    => 'All Questions',
        'no_questions'     => 'No questions found.',
        'questions'        => 'questions',
        'question'         => 'question',
        'answers'          => 'answers',
        'answer'           => 'answer',
        'votes'            => 'votes',
        'asked_by'         => 'asked by',
        'answered_by'      => 'answered by',
        'views'            => 'views',
        'post_answer'      => 'Post Your Answer',
        'post_question'    => 'Post Your Question',
        'accepted_answer'  => 'Accepted Answer',
        'question_closed'  => 'This question is closed.',
        'closed_no_answer' => 'This question is closed and no longer accepts answers.',
        'login_to_answer'  => 'Log in to post an answer.',
        'login_to_vote'    => 'Login required to vote.',
        'downvote_disabled'=> 'Downvoting is disabled.',
        'pinned'           => 'Pinned',
        'answered'         => 'Answered',
        'popular_tags'     => 'Popular Tags',
        'filter_by_tag'    => 'Filtered by tag:',
        'cancel'           => 'Cancel',
    ],

    'form' => [
        'title'            => 'Title',
        'title_hint'       => 'Summarize your question in one clear sentence.',
        'title_placeholder'=> 'e.g. How do I configure the mail driver in Laravel?',
        'details'          => 'Details',
        'details_hint'     => 'Add context, what you\'ve already tried, or any relevant details.',
        'tags'             => 'Tags',
        'tags_hint'        => 'Separate tags with commas. Up to 5 tags help others find your question.',
        'tags_placeholder' => 'e.g. laravel, php, email',
        'your_name'        => 'Your Name',
        'email'            => 'Email',
        'optional'         => 'optional',
        'answer_placeholder'=> 'Write your answer here...',
    ],

    'filters' => [
        'newest'     => 'Newest',
        'votes'      => 'Most Voted',
        'unanswered' => 'Unanswered',
        'active'     => 'Most Active',
    ],

    'settings' => [
        'page_title'           => 'Page Title',
        'page_slug'            => 'Page URL Slug',
        'page_slug_hint'       => 'Changing this will break existing links.',
        'per_page'             => 'Questions Per Page',
        'allow_guests'         => 'Allow guest posting',
        'allow_guests_hint'    => 'Unauthenticated users can submit questions and answers (requires name).',
        'require_auth_to_vote' => 'Require login to vote',
        'require_auth_to_vote_hint' => 'Only authenticated users can vote. Guests are blocked.',
        'allow_downvotes'      => 'Allow downvotes',
        'allow_downvotes_hint' => 'Users can cast negative votes on questions and answers.',
        'save'                 => 'Save Settings',
        'saved'                => 'Settings saved.',
    ],

];
