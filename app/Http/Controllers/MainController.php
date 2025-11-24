<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use Illuminate\Http\Request;

class MainController extends Controller {
    public function home () {
        return view('home');
    }

    public function about () {
        return view('about');
    }

    public function review () {
        $reviews = new ContactModel();
        return view('review', ['reviews' => $reviews->all()]);
    }

    public function review_check (Request $request) {
        $validated = $request->validate([
            'email' => 'required|email|max:255|min:4',
            'subject' => 'required|max:255|min:2',
            'message' => 'required|max:1000|min:2',
        ]);

        $review = new ContactModel();
        $review->email = $request->input('email');
        $review->subject = $request->input('subject');
        $review->message = $request->input('message');

        $review->save();

        return redirect()->route('review');
    }
}
