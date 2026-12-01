@extends('layouts.app')
@section('title', 'Contact Alevelgate')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (212) 555-7305, WhatsApp, or send a note — New York, NY crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (212) 555-7305</p>
                <p><strong>Email:</strong> hello@alevelgatealevel.example</p>
                <p><strong>Address:</strong> 350 Fifth Ave, Suite 5400, New York, NY 10118</p>
                <p><strong>Hours:</strong> Mon-Fri 8:30am-4:30pm · UCAS desk until 6pm · Sat mock exams</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
