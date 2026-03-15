<?php

namespace App\Chatbot;

enum ActionType: string {
    case CallFunction = 'CallFunction';
    case RedirectUser = 'RedirectUser';
    case ShowContent = 'ShowContent';
}
