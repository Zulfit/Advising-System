<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentCancelAppointment extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $lecturer, $student, $date, $time;
    /**
     * Create a new message instance.
     */
    public function __construct($lecturer, $student, $date, $time)
    {
        $this->student = $student;
        $this->lecturer = $lecturer;
        $this->date = $date;
        $this->time = $time;
    }

    public function build()
    {
        return $this->from($this->student->student_email, $this->student->student_name)
            ->subject('Cancelled Meeting with ' . $this->student->student_name)
            ->view('emails.student_cancel_appointment')
            ->with([
                'student' => $this->student,
                'lecturer' => $this->lecturer,
                'date' => $this->date,
                'time' => $this->time,
            ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
